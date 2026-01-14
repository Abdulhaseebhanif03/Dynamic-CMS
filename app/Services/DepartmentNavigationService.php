<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class DepartmentNavigationService
{
    protected DepartmentSyncService $syncService;

    public function __construct(DepartmentSyncService $syncService)
    {
        $this->syncService = $syncService;
    }

    /**
     * Get departments formatted for navigation menu
     */
    public function getDepartmentMenuItems(): array
    {
        return Cache::remember('department_menu_items', 3600, function () {
            $departments = $this->syncService->getVisibleDepartments();

            return array_map(function ($dept) {
                return [
                    'label' => $dept['school_name'],
                    'url' => '/' . $dept['endpoint'],
                    'type' => 'department',
                    'endpoint' => $dept['endpoint'],
                    'order' => $dept['menu_order'] ?? 0
                ];
            }, $departments);
        });
    }

    /**
     * Inject departments into navigation structure
     */
    public function injectIntoNavigation(array $navigation): array
    {
        $departmentItems = $this->getDepartmentMenuItems();

        // Add departments section to header menu if it doesn't exist
        if (isset($navigation['header']['menu_items'])) {
            // Find or create "Departments" parent menu item
            $departmentsParent = null;
            $departmentsParentIndex = null;

            foreach ($navigation['header']['menu_items'] as $index => $item) {
                if (($item['label'] ?? '') === 'Departments' || ($item['type'] ?? '') === 'departments_parent') {
                    $departmentsParent = $item;
                    $departmentsParentIndex = $index;
                    break;
                }
            }

            // If no departments parent exists, create one
            if ($departmentsParent === null) {
                $departmentsParent = [
                    'label' => 'Departments',
                    'url' => '#',
                    'type' => 'departments_parent',
                    'children' => []
                ];
                // Insert after "About" or at position 2
                $insertPosition = $this->findMenuPosition($navigation['header']['menu_items'], 'About', 2);
                array_splice($navigation['header']['menu_items'], $insertPosition, 0, [$departmentsParent]);
                $departmentsParentIndex = $insertPosition;
            }

            // Add department items as children
            $navigation['header']['menu_items'][$departmentsParentIndex]['children'] = $departmentItems;
        }

        return $navigation;
    }

    /**
     * Get departments for page manager
     */
    public function getDepartmentsForPageManager(): array
    {
        $departments = $this->syncService->getAllDepartments();

        return array_map(function ($dept) {
            return [
                'type' => 'department',
                'name' => $dept['school_name'],
                'slug' => $dept['endpoint'],
                'url' => '/' . $dept['endpoint'],
                'is_visible' => $dept['is_visible'] ?? true,
                'is_dynamic' => true,
                'source' => 'api',
                'api_slug' => $dept['api_slug'] ?? 'unknown',
                'synced_at' => $dept['synced_at'] ?? null
            ];
        }, $departments);
    }

    /**
     * Clear navigation cache
     */
    public function clearCache(): void
    {
        Cache::forget('department_menu_items');
    }

    /**
     * Find position to insert menu item
     */
    protected function findMenuPosition(array $menuItems, string $afterLabel, int $defaultPosition): int
    {
        foreach ($menuItems as $index => $item) {
            if (($item['label'] ?? '') === $afterLabel) {
                return $index + 1;
            }
        }
        return $defaultPosition;
    }
}
