<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DepartmentSyncService
{
    protected ApiClientService $apiClient;
    protected string $departmentsPath;
    protected string $apiRegistryPath;

    public function __construct(ApiClientService $apiClient)
    {
        $this->apiClient = $apiClient;
        $this->departmentsPath = storage_path('app/content/departments/departments.json');
        $this->apiRegistryPath = storage_path('app/content/api-registry/api-registries.json');
    }

    /**
     * Sync all active APIs
     */
    public function syncAll(): array
    {
        $apis = $this->getActiveApis();
        $results = [
            'success' => 0,
            'failed' => 0,
            'total_departments' => 0,
            'errors' => []
        ];

        foreach ($apis as $api) {
            try {
                $result = $this->syncFromApi($api['slug']);

                if ($result['success']) {
                    $results['success']++;
                    $results['total_departments'] += $result['count'];
                } else {
                    $results['failed']++;
                    $results['errors'][] = [
                        'api' => $api['name'],
                        'error' => $result['error']
                    ];
                }
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = [
                    'api' => $api['name'],
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    /**
     * Sync departments from specific API
     */
    public function syncFromApi(string $apiSlug): array
    {
        $api = $this->getApiBySlug($apiSlug);

        if (!$api) {
            return [
                'success' => false,
                'error' => 'API not found'
            ];
        }

        if (!$api['is_active']) {
            return [
                'success' => false,
                'error' => 'API is inactive'
            ];
        }

        try {
            // Setup API client with authentication
            if (!empty($api['auth_type']) && $api['auth_type'] !== 'none') {
                $this->apiClient->withAuth($api);
            }

            // Add custom headers if any
            if (!empty($api['custom_headers'])) {
                $this->apiClient->withHeaders($api['custom_headers']);
            }

            // Set timeout
            $this->apiClient->setTimeout($api['timeout'] ?? 30);
            $this->apiClient->withRetry($api['retry_attempts'] ?? 3);

            // Make API request
            $fullUrl = rtrim($api['base_url'], '/') . '/' . ltrim($api['department_endpoint'], '/');
            $response = $this->apiClient->get($fullUrl, [
                'accept' => '*/*'
            ]);

            if (!$response['success']) {
                $this->updateApiStatus($apiSlug, 'failed', $response['error']);
                return [
                    'success' => false,
                    'error' => $response['error']
                ];
            }

            // Parse and save departments
            $departments = $this->parseDepartments($response['data'], $apiSlug);
            $count = $this->saveDepartments($departments, $apiSlug);

            // Update API status
            $this->updateApiStatus($apiSlug, 'success', null);

            // Clear caches
            Cache::forget('departments');
            Cache::forget('department_routes');
            Cache::forget('navigation_with_departments');

            return [
                'success' => true,
                'count' => $count,
                'message' => "Synced {$count} departments successfully"
            ];

        } catch (\Exception $e) {
            Log::error("Department sync failed for API {$apiSlug}: {$e->getMessage()}");
            $this->updateApiStatus($apiSlug, 'failed', $e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Parse departments from API response
     */
    protected function parseDepartments(array $responseData, string $apiSlug): array
    {
        // Handle different response structures
        $departmentsArray = $responseData['Data'] ?? $responseData['data'] ?? $responseData;

        if (!is_array($departmentsArray)) {
            throw new \Exception('Invalid API response structure');
        }

        $parsed = [];

        foreach ($departmentsArray as $dept) {
            $parsed[] = [
                'api_slug' => $apiSlug,
                'school_id' => $dept['SchoolId'] ?? null,
                'school_name' => $dept['SchoolName'] ?? 'Unknown',
                'endpoint' => $dept['EndPoint'] ?? $this->slugify($dept['SchoolName'] ?? 'unknown'),
                'h1' => $dept['H1'] ?? '',
                'h1_description' => $dept['H1Description'] ?? '',
                'h2' => $dept['H2'] ?? '',
                'h2_description' => $dept['H2Description'] ?? '',
                'h3' => $dept['H3'] ?? '',
                'h3_description' => $dept['H3Description'] ?? '',
                'h4' => $dept['H4'] ?? '',
                'h4_description' => $dept['H4Description'] ?? '',
                'h5' => $dept['H5'] ?? '',
                'h5_description' => $dept['H5Description'] ?? '',
                'h6' => $dept['H6'] ?? '',
                'h6_description' => $dept['H6Description'] ?? '',
                'is_visible' => true,
                'menu_order' => 0,
                'raw_data' => $dept,
                'synced_at' => now()->toIso8601String()
            ];
        }

        return $parsed;
    }

    /**
     * Save departments to JSON
     */
    protected function saveDepartments(array $departments, string $apiSlug): int
    {
        $existingData = $this->getDepartmentsData();

        // Remove old departments from this API
        $existingData['departments'] = array_filter(
            $existingData['departments'],
            fn($dept) => ($dept['api_slug'] ?? '') !== $apiSlug
        );

        // Add new departments
        $existingData['departments'] = array_merge(
            array_values($existingData['departments']),
            $departments
        );

        // Update last synced time
        $existingData['last_synced'] = now()->toIso8601String();

        // Save to file
        file_put_contents(
            $this->departmentsPath,
            json_encode($existingData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        return count($departments);
    }

    /**
     * Get all departments
     */
    public function getAllDepartments(): array
    {
        return Cache::remember('departments', 3600, function () {
            $data = $this->getDepartmentsData();
            return $data['departments'] ?? [];
        });
    }

    /**
     * Get department by endpoint
     */
    public function getDepartmentByEndpoint(string $endpoint): ?array
    {
        $departments = $this->getAllDepartments();

        foreach ($departments as $dept) {
            if ($dept['endpoint'] === $endpoint && $dept['is_visible']) {
                return $dept;
            }
        }

        return null;
    }

    /**
     * Get visible departments for menu
     */
    public function getVisibleDepartments(): array
    {
        $departments = $this->getAllDepartments();

        return array_filter($departments, fn($dept) => $dept['is_visible'] ?? true);
    }

    /**
     * Update department visibility
     */
    public function updateVisibility(string $endpoint, bool $visible): bool
    {
        $data = $this->getDepartmentsData();

        foreach ($data['departments'] as &$dept) {
            if ($dept['endpoint'] === $endpoint) {
                $dept['is_visible'] = $visible;
                file_put_contents(
                    $this->departmentsPath,
                    json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                );
                Cache::forget('departments');
                return true;
            }
        }

        return false;
    }

    /**
     * Update menu order
     */
    public function updateMenuOrder(array $order): bool
    {
        $data = $this->getDepartmentsData();

        foreach ($order as $index => $endpoint) {
            foreach ($data['departments'] as &$dept) {
                if ($dept['endpoint'] === $endpoint) {
                    $dept['menu_order'] = $index;
                }
            }
        }

        file_put_contents(
            $this->departmentsPath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        Cache::forget('departments');
        return true;
    }

    /**
     * Get departments data from JSON
     */
    protected function getDepartmentsData(): array
    {
        if (!file_exists($this->departmentsPath)) {
            return [
                'departments' => [],
                'last_synced' => null,
                'variables' => [
                    '[Var_BrandName]' => 'EduCVE',
                    '[Var_BrandShortName]' => 'EduCVE'
                ]
            ];
        }

        return json_decode(file_get_contents($this->departmentsPath), true) ?? [];
    }

    /**
     * Get active APIs
     */
    protected function getActiveApis(): array
    {
        if (!file_exists($this->apiRegistryPath)) {
            return [];
        }

        $data = json_decode(file_get_contents($this->apiRegistryPath), true);
        $apis = $data['apis'] ?? [];

        return array_filter($apis, fn($api) => $api['is_active'] ?? false);
    }

    /**
     * Get API by slug
     */
    protected function getApiBySlug(string $slug): ?array
    {
        if (!file_exists($this->apiRegistryPath)) {
            return null;
        }

        $data = json_decode(file_get_contents($this->apiRegistryPath), true);
        $apis = $data['apis'] ?? [];

        foreach ($apis as $api) {
            if ($api['slug'] === $slug) {
                return $api;
            }
        }

        return null;
    }

    /**
     * Update API sync status
     */
    protected function updateApiStatus(string $slug, string $status, ?string $error): void
    {
        if (!file_exists($this->apiRegistryPath)) {
            return;
        }

        $data = json_decode(file_get_contents($this->apiRegistryPath), true);

        foreach ($data['apis'] as &$api) {
            if ($api['slug'] === $slug) {
                $api['sync_status'] = $status;
                $api['last_synced_at'] = now()->toIso8601String();
                $api['sync_error'] = $error;
                break;
            }
        }

        file_put_contents(
            $this->apiRegistryPath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    /**
     * Create slug from text
     */
    protected function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'n-a' : $text;
    }
}
