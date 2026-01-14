<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ApiClientService;
use App\Services\DepartmentSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiRegistryController extends Controller
{
    protected string $registryPath;
    protected DepartmentSyncService $syncService;

    public function __construct(DepartmentSyncService $syncService)
    {
        $this->registryPath = storage_path('app/content/api-registry/api-registries.json');
        $this->syncService = $syncService;
    }

    /**
     * Display all registered APIs
     */
    public function index()
    {
        $data = $this->loadRegistry();
        $apis = $data['apis'] ?? [];

        return view('admin.api-registry.index', [
            'apis' => $apis,
            'page_title' => 'API Registry Management'
        ]);
    }

    /**
     * Show form to create new API
     */
    public function create()
    {
        return view('admin.api-registry.create', [
            'page_title' => 'Register New API'
        ]);
    }

    /**
     * Store new API configuration
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'api_type' => 'required|in:rest,graphql,soap',
            'base_url' => 'required|url',
            'auth_type' => 'required|in:none,api_key,bearer,basic,oauth',
            'api_key' => 'nullable|string',
            'api_key_header' => 'nullable|string',
            'bearer_token' => 'nullable|string',
            'username' => 'nullable|string',
            'password' => 'nullable|string',
            'oauth_token_url' => 'nullable|url',
            'oauth_client_id' => 'nullable|string',
            'oauth_client_secret' => 'nullable|string',
            'department_endpoint' => 'required|string',
            'custom_headers' => 'nullable|json',
            'timeout' => 'nullable|integer|min:5|max:120',
            'retry_attempts' => 'nullable|integer|min:1|max:5',
            'is_active' => 'nullable|boolean'
        ]);

        // Generate unique slug
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        $data = $this->loadRegistry();
        while ($this->apiExists($data, $slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Build API config
        $apiConfig = [
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? '',
            'api_type' => $validated['api_type'],
            'base_url' => rtrim($validated['base_url'], '/'),
            'auth_type' => $validated['auth_type'],
            'department_endpoint' => $validated['department_endpoint'],
            'custom_headers' => !empty($validated['custom_headers'])
                ? json_decode($validated['custom_headers'], true)
                : [],
            'timeout' => $validated['timeout'] ?? 30,
            'retry_attempts' => $validated['retry_attempts'] ?? 3,
            'is_active' => $validated['is_active'] ?? true,
            'created_at' => now()->toIso8601String(),
            'last_synced_at' => null,
            'sync_status' => 'pending',
            'sync_error' => null
        ];

        // Add auth credentials based on type
        if ($validated['auth_type'] === 'api_key') {
            $apiConfig['api_key'] = $validated['api_key'];
            $apiConfig['api_key_header'] = $validated['api_key_header'] ?? 'X-API-Key';
        } elseif ($validated['auth_type'] === 'bearer') {
            $apiConfig['bearer_token'] = $validated['bearer_token'];
        } elseif ($validated['auth_type'] === 'basic') {
            $apiConfig['username'] = $validated['username'];
            $apiConfig['password'] = $validated['password'];
        } elseif ($validated['auth_type'] === 'oauth') {
            $apiConfig['oauth_token_url'] = $validated['oauth_token_url'];
            $apiConfig['oauth_client_id'] = $validated['oauth_client_id'];
            $apiConfig['oauth_client_secret'] = $validated['oauth_client_secret'];
        }

        // Add to registry
        $data['apis'][] = $apiConfig;
        $this->saveRegistry($data);

        return redirect()
            ->route('admin.api-registry.index')
            ->with('success', 'API registered successfully! You can now sync departments from this API.');
    }

    /**
     * Show form to edit API
     */
    public function edit(string $slug)
    {
        $data = $this->loadRegistry();
        $api = $this->findApiBySlug($data, $slug);

        if (!$api) {
            abort(404, 'API not found');
        }

        return view('admin.api-registry.edit', [
            'api' => $api,
            'page_title' => 'Edit API: ' . $api['name']
        ]);
    }

    /**
     * Update API configuration
     */
    public function update(Request $request, string $slug)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'api_type' => 'required|in:rest,graphql,soap',
            'base_url' => 'required|url',
            'auth_type' => 'required|in:none,api_key,bearer,basic,oauth',
            'api_key' => 'nullable|string',
            'api_key_header' => 'nullable|string',
            'bearer_token' => 'nullable|string',
            'username' => 'nullable|string',
            'password' => 'nullable|string',
            'oauth_token_url' => 'nullable|url',
            'oauth_client_id' => 'nullable|string',
            'oauth_client_secret' => 'nullable|string',
            'department_endpoint' => 'required|string',
            'custom_headers' => 'nullable|json',
            'timeout' => 'nullable|integer|min:5|max:120',
            'retry_attempts' => 'nullable|integer|min:1|max:5',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $this->loadRegistry();
        $apiIndex = $this->findApiIndexBySlug($data, $slug);

        if ($apiIndex === null) {
            abort(404, 'API not found');
        }

        // Update config
        $api = &$data['apis'][$apiIndex];
        $api['name'] = $validated['name'];
        $api['description'] = $validated['description'] ?? '';
        $api['api_type'] = $validated['api_type'];
        $api['base_url'] = rtrim($validated['base_url'], '/');
        $api['auth_type'] = $validated['auth_type'];
        $api['department_endpoint'] = $validated['department_endpoint'];
        $api['custom_headers'] = !empty($validated['custom_headers'])
            ? json_decode($validated['custom_headers'], true)
            : [];
        $api['timeout'] = $validated['timeout'] ?? 30;
        $api['retry_attempts'] = $validated['retry_attempts'] ?? 3;
        $api['is_active'] = $validated['is_active'] ?? true;
        $api['updated_at'] = now()->toIso8601String();

        // Update auth credentials
        if ($validated['auth_type'] === 'api_key') {
            $api['api_key'] = $validated['api_key'];
            $api['api_key_header'] = $validated['api_key_header'] ?? 'X-API-Key';
        } elseif ($validated['auth_type'] === 'bearer') {
            $api['bearer_token'] = $validated['bearer_token'];
        } elseif ($validated['auth_type'] === 'basic') {
            $api['username'] = $validated['username'];
            $api['password'] = $validated['password'];
        } elseif ($validated['auth_type'] === 'oauth') {
            $api['oauth_token_url'] = $validated['oauth_token_url'];
            $api['oauth_client_id'] = $validated['oauth_client_id'];
            $api['oauth_client_secret'] = $validated['oauth_client_secret'];
        }

        $this->saveRegistry($data);

        return redirect()
            ->route('admin.api-registry.index')
            ->with('success', 'API configuration updated successfully!');
    }

    /**
     * Delete API
     */
    public function destroy(string $slug)
    {
        $data = $this->loadRegistry();
        $apiIndex = $this->findApiIndexBySlug($data, $slug);

        if ($apiIndex === null) {
            abort(404, 'API not found');
        }

        array_splice($data['apis'], $apiIndex, 1);
        $this->saveRegistry($data);

        return redirect()
            ->route('admin.api-registry.index')
            ->with('success', 'API deleted successfully!');
    }

    /**
     * Test API connection
     */
    public function test(string $slug)
    {
        $data = $this->loadRegistry();
        $api = $this->findApiBySlug($data, $slug);

        if (!$api) {
            return response()->json([
                'success' => false,
                'message' => 'API not found'
            ], 404);
        }

        try {
            $client = app(ApiClientService::class);

            // Configure authentication
            if ($api['auth_type'] !== 'none') {
                $client->withAuth($api);
            }

            // Test the endpoint
            $url = $api['base_url'] . $api['department_endpoint'];
            $response = $client
                ->setTimeout($api['timeout'])
                ->withRetry(1) // Only 1 attempt for test
                ->get($url, $api['custom_headers'] ?? []);

            return response()->json([
                'success' => $response['success'],
                'message' => $response['success']
                    ? 'Connection successful! API is responding.'
                    : 'Connection failed: ' . ($response['error'] ?? 'Unknown error'),
                'status_code' => $response['status'] ?? null,
                'response_time' => $response['response_time'] ?? null,
                'data_preview' => $response['success']
                    ? array_slice($response['data'], 0, 2)
                    : null
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync departments from specific API
     */
    public function sync(string $slug)
    {
        try {
            $result = $this->syncService->syncFromApi($slug);

            if ($result['success']) {
                return redirect()
                    ->route('admin.api-registry.index')
                    ->with('success', "Synced {$result['synced']} departments successfully!");
            } else {
                return redirect()
                    ->route('admin.api-registry.index')
                    ->with('error', 'Sync failed: ' . $result['error']);
            }
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.api-registry.index')
                ->with('error', 'Sync error: ' . $e->getMessage());
        }
    }

    /**
     * Load registry data
     */
    protected function loadRegistry(): array
    {
        if (!file_exists($this->registryPath)) {
            return ['apis' => []];
        }

        return json_decode(file_get_contents($this->registryPath), true) ?? ['apis' => []];
    }

    /**
     * Save registry data
     */
    protected function saveRegistry(array $data): void
    {
        $dir = dirname($this->registryPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $this->registryPath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Check if API slug exists
     */
    protected function apiExists(array $data, string $slug): bool
    {
        foreach ($data['apis'] ?? [] as $api) {
            if ($api['slug'] === $slug) {
                return true;
            }
        }
        return false;
    }

    /**
     * Find API by slug
     */
    protected function findApiBySlug(array $data, string $slug): ?array
    {
        foreach ($data['apis'] ?? [] as $api) {
            if ($api['slug'] === $slug) {
                return $api;
            }
        }
        return null;
    }

    /**
     * Find API index by slug
     */
    protected function findApiIndexBySlug(array $data, string $slug): ?int
    {
        foreach ($data['apis'] ?? [] as $index => $api) {
            if ($api['slug'] === $slug) {
                return $index;
            }
        }
        return null;
    }
}
