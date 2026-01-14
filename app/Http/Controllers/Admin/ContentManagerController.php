<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentManagerController extends Controller
{
    /**
     * Display the content manager interface
     */
    public function index()
    {
        // Load all page content from storage
        $pages = $this->loadAllPageContent();

        // Load department sections
        $departmentSections = $this->loadDepartmentSections();

        // Load global colors for color picker
        $globalColors = $this->loadGlobalColors();

        return view('admin.content-manager', [
            'pages' => $pages,
            'departmentSections' => $departmentSections,
            'globalColors' => $globalColors
        ]);
    }

    /**
     * Get section content for editing
     */
    public function getSectionContent(Request $request)
    {
        try {
            $validated = $request->validate([
                'page' => 'required|string',
                'section' => 'required|string'
            ]);

            $page = $validated['page'];
            $section = $validated['section'];

            // Normalize path
            $filePath = "content/{$page}.json";
            $filePath = str_replace('\\', '/', $filePath);

            if (!Storage::exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page content file not found'
                ], 404);
            }

            $content = json_decode(Storage::get($filePath), true);

            if (!isset($content[$section])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Section not found'
                ], 404);
            }

            $sectionContent = $content[$section];

            // Normalize section structure
            if (!isset($sectionContent['data'])) {
                $sectionContent = [
                    'visible' => $sectionContent['visible'] ?? true,
                    'data' => $sectionContent
                ];
                unset($sectionContent['data']['visible']);
            }

            return response()->json([
                'success' => true,
                'section' => $section,
                'content' => $sectionContent,
                'schema' => $this->getSectionSchema($section, $sectionContent['data'])
            ]);

        } catch (\Exception $e) {
            \Log::error("Content Manager getSectionContent error", [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update section content
     */
    public function updateSectionContent(Request $request)
    {
        try {
            $validated = $request->validate([
                'page' => 'required|string',
                'section' => 'required|string',
                'content' => 'required|array'
            ]);

            $page = $validated['page'];
            $section = $validated['section'];
            $newContent = $validated['content'];

            // Normalize path
            $filePath = "content/{$page}.json";
            $filePath = str_replace('\\', '/', $filePath);

            if (!Storage::exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page content file not found'
                ], 404);
            }

            $content = json_decode(Storage::get($filePath), true);

            if (!isset($content[$section])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Section not found'
                ], 404);
            }

            // Get current data for structure preservation
            $currentData = $content[$section]['data'] ?? $content[$section];

            // Preserve visible state if not provided
            $currentVisible = $content[$section]['visible'] ?? true;

            // Get new data
            $newData = $newContent['data'] ?? $newContent;

            // Merge new data with current data to preserve nested structures
            // that might have been corrupted by the frontend
            $mergedData = $this->mergePreservingStructure($currentData, $newData);

            // Update section with merged content
            $content[$section] = [
                'visible' => $newContent['visible'] ?? $currentVisible,
                'data' => $mergedData
            ];

            // Remove visible from data if it was moved to root
            if (isset($content[$section]['data']['visible'])) {
                unset($content[$section]['data']['visible']);
            }

            // Save updated content
            Storage::put($filePath, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

            return response()->json([
                'success' => true,
                'message' => 'Section content updated successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error("Content Manager updateSectionContent error", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Merge new data with current data, preserving nested object structures
     * This prevents corruption where objects become strings like "[object Object]"
     */
    protected function mergePreservingStructure(array $current, array $new): array
    {
        $result = $current;

        foreach ($new as $key => $newValue) {
            // Skip if new value looks like corrupted object string
            if (is_string($newValue) && (
                $newValue === '[object Object]' ||
                strpos($newValue, '[object Object]') !== false
            )) {
                // Keep current value instead
                continue;
            }

            // If current is array/object and new is string, preserve structure for known object fields
            if (isset($current[$key]) && is_array($current[$key]) && is_string($newValue)) {
                // Check if this is a known nested object field that shouldn't become a string
                $keyLower = strtolower($key);
                $isKnownObjectField = in_array($keyLower, ['animations', 'spacing', 'shapes', 'heading', 'signature', 'review', 'button', 'cta', 'contact', 'social', 'side', 'images', 'icons', 'logos', 'auth', 'categories', 'apply_button', 'video', 'primary_cta', 'secondary_cta']);

                // Also check if current has nested objects (not just values)
                $hasNestedObjects = false;
                foreach ($current[$key] as $v) {
                    if (is_array($v)) {
                        $hasNestedObjects = true;
                        break;
                    }
                }

                // If it's a known object field or has nested objects, keep current structure
                if ($isKnownObjectField || $hasNestedObjects) {
                    continue;
                }
            }

            // If both are arrays, recursively merge
            if (isset($current[$key]) && is_array($current[$key]) && is_array($newValue)) {
                // For indexed arrays (like repeaters), replace entirely
                if (isset($newValue[0]) || isset($current[$key][0])) {
                    $result[$key] = $newValue;
                } else {
                    // For associative arrays, recursively merge
                    $result[$key] = $this->mergePreservingStructure($current[$key], $newValue);
                }
            } else {
                // Otherwise, use the new value
                $result[$key] = $newValue;
            }
        }

        return $result;
    }

    /**
     * Get global colors for color picker
     */
    public function getGlobalColors()
    {
        $colors = $this->loadGlobalColors();
        return response()->json([
            'success' => true,
            'colors' => $colors
        ]);
    }

    /**
     * Load global colors from JSON
     */
    protected function loadGlobalColors(): array
    {
        $filePath = 'content/global-json/global-colors.json';

        if (!Storage::exists($filePath)) {
            return [
                'base' => [
                    'primary' => '#b30909',
                    'secondary' => '#2c3e50',
                    'accent' => '#3498db',
                    'white' => '#ffffff',
                    'black' => '#000000'
                ]
            ];
        }

        return json_decode(Storage::get($filePath), true) ?? [];
    }

    /**
     * Generate schema for section fields
     */
    protected function getSectionSchema(string $sectionKey, array $data): array
    {
        $schema = [];

        foreach ($data as $key => $value) {
            $schema[$key] = $this->detectFieldType($key, $value);
        }

        return $schema;
    }

    /**
     * Detect field type based on key and value
     */
    protected function detectFieldType(string $key, $value): array
    {
        $keyLower = strtolower($key);

        // Check for image fields
        if (
            strpos($keyLower, 'image') !== false ||
            strpos($keyLower, 'img') !== false ||
            strpos($keyLower, 'thumb') !== false ||
            strpos($keyLower, 'avatar') !== false ||
            strpos($keyLower, 'logo') !== false ||
            strpos($keyLower, 'bg') !== false ||
            strpos($keyLower, 'background') !== false ||
            (is_string($value) && preg_match('/\.(jpg|jpeg|png|gif|svg|webp)$/i', $value))
        ) {
            return ['type' => 'image', 'value' => $value];
        }

        // Check for URL fields
        if (
            strpos($keyLower, 'url') !== false ||
            strpos($keyLower, 'link') !== false ||
            strpos($keyLower, 'href') !== false ||
            (is_string($value) && (strpos($value, 'http') === 0 || strpos($value, '/') === 0))
        ) {
            return ['type' => 'url', 'value' => $value];
        }

        // Check for color fields
        if (
            strpos($keyLower, 'color') !== false ||
            strpos($keyLower, '_bg') !== false ||
            (is_string($value) && preg_match('/^#[0-9A-Fa-f]{3,8}$/', $value))
        ) {
            return ['type' => 'color', 'value' => $value];
        }

        // Check for icon fields
        if (
            strpos($keyLower, 'icon') !== false ||
            (is_string($value) && (strpos($value, 'fa-') !== false || strpos($value, 'fas ') !== false || strpos($value, 'fab ') !== false))
        ) {
            return ['type' => 'icon', 'value' => $value];
        }

        // Check for boolean fields
        if (is_bool($value) || $keyLower === 'visible' || strpos($keyLower, 'show_') !== false || strpos($keyLower, 'is_') !== false) {
            return ['type' => 'boolean', 'value' => (bool)$value];
        }

        // Check for array fields
        if (is_array($value)) {
            // Check if it's an image gallery (array of objects with src/image keys)
            if (!empty($value) && isset($value[0]) && is_array($value[0])) {
                $firstItem = $value[0];
                // Detect image gallery if items have src, image, or look like image paths
                if (isset($firstItem['src']) || isset($firstItem['image']) ||
                    (strpos($keyLower, 'images') !== false) || (strpos($keyLower, 'gallery') !== false) ||
                    (strpos($keyLower, 'logos') !== false && isset($firstItem['image']))) {
                    return ['type' => 'image_gallery', 'value' => $value];
                }
                // Otherwise it's a regular repeater
                return ['type' => 'repeater', 'value' => $value, 'itemSchema' => $this->getSectionSchema($key, $value[0])];
            }
            // Check if it's an associative array (nested object)
            if (!empty($value) && !isset($value[0])) {
                return ['type' => 'group', 'value' => $value, 'fields' => $this->getSectionSchema($key, $value)];
            }
            return ['type' => 'array', 'value' => $value];
        }

        // Check for textarea (long text)
        if (is_string($value) && (strlen($value) > 100 || strpos($keyLower, 'description') !== false || strpos($keyLower, 'text') !== false || strpos($keyLower, 'content') !== false)) {
            return ['type' => 'textarea', 'value' => $value];
        }

        // Check for number fields
        if (is_numeric($value) || strpos($keyLower, 'count') !== false || strpos($keyLower, 'number') !== false || strpos($keyLower, 'rating') !== false) {
            return ['type' => 'number', 'value' => $value];
        }

        // Default to text
        return ['type' => 'text', 'value' => $value];
    }

    /**
     * Update section visibility
     */
    public function updateSectionVisibility(Request $request)
    {
        try {
            $validated = $request->validate([
                'page' => 'required|string',
                'section' => 'required|string',
                'visible' => 'required|boolean'
            ]);

            $page = $validated['page'];
            $section = $validated['section'];
            $visible = $validated['visible'];

            // Check if this is department sections update
            if ($page === 'departments/department-sections') {
                return $this->updateDepartmentSectionVisibility($section, $visible);
            }

            // Load page content - normalize path separators
            $filePath = "content/{$page}.json";

            // Normalize path to use forward slashes for Storage
            $filePath = str_replace('\\', '/', $filePath);

            \Log::info("Content Manager: Attempting update", [
                'page' => $page,
                'filePath' => $filePath,
                'section' => $section,
                'visible' => $visible
            ]);

            if (!Storage::exists($filePath)) {
                \Log::error("Content Manager: File not found", [
                    'page' => $page,
                    'filePath' => $filePath,
                    'section' => $section,
                    'storage_path' => Storage::path($filePath)
                ]);

                return response()->json([
                    'success' => false,
                    'message' => "Page content file not found: {$filePath}"
                ], 404);
            }

            $content = json_decode(Storage::get($filePath), true);

            if ($content === null) {
                \Log::error("Content Manager: Invalid JSON", [
                    'filePath' => $filePath
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid JSON in content file'
                ], 500);
            }

            // Update section visibility - add visible property directly to the section
            if (isset($content[$section])) {
                // If section data is already wrapped with visible property
                if (isset($content[$section]['visible'])) {
                    $content[$section]['visible'] = $visible;
                } else {
                    // Add visible property while preserving all section data
                    $sectionData = $content[$section];
                    $content[$section] = [
                        'visible' => $visible,
                        'data' => $sectionData
                    ];
                }
            } else {
                \Log::error("Content Manager: Section not found", [
                    'filePath' => $filePath,
                    'section' => $section,
                    'available_sections' => array_keys($content)
                ]);

                return response()->json([
                    'success' => false,
                    'message' => "Section '{$section}' not found in page"
                ], 404);
            }

            // Save updated content
            Storage::put($filePath, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            return response()->json([
                'success' => true,
                'message' => 'Section visibility updated successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error("Content Manager: Exception", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Load all page content from storage
     */
    private function loadAllPageContent()
    {
        $pages = [];
        $contentPath = 'content';

        // Get all JSON files from content directory (root level)
        $files = Storage::files($contentPath);

        // Also get files from subdirectories
        $directories = Storage::directories($contentPath);

        foreach ($directories as $dir) {
            // Skip global-json and backup directories
            if (strpos($dir, 'global-') !== false || strpos($dir, 'backup') !== false) {
                continue;
            }

            $subFiles = Storage::files($dir);
            $files = array_merge($files, $subFiles);
        }

        foreach ($files as $file) {
            // Skip global JSON files
            if (strpos($file, 'global-') !== false) {
                continue;
            }

            // Skip department config files (we want individual department pages, not configs)
            $basename = basename($file);
            if ($basename === 'department-sections.json' || $basename === 'departments.json') {
                continue;
            }

            // Normalize path separators to forward slashes for consistent handling
            $normalizedFile = str_replace('\\', '/', $file);

            // Get filename and directory name for better identification
            $pathParts = explode('/', $normalizedFile);
            $filename = basename($file, '.json');

            // If file is in subdirectory, prefix with directory name
            if (count($pathParts) > 2) {
                $directory = $pathParts[count($pathParts) - 2];
                $pageKey = $directory . '/' . $filename;
            } else {
                $pageKey = $filename;
            }

            $content = json_decode(Storage::get($file), true);

            if ($content) {
                // Get all sections (all top-level keys except some meta keys)
                $excludeKeys = ['page_title', 'page_meta', 'page_description', 'page_settings', 'sections_order'];
                $sections = [];

                foreach ($content as $key => $value) {
                    if (!in_array($key, $excludeKeys) && is_array($value)) {
                        // Add visible property if not exists
                        if (!isset($value['visible'])) {
                            $sections[$key] = [
                                'visible' => true,
                                'data' => $value
                            ];
                        } else {
                            $sections[$key] = $value;
                        }
                    }
                }

                if (!empty($sections)) {
                    $pages[$pageKey] = [
                        'title' => $content['page_title'] ?? ucfirst(str_replace(['-', '_', '/'], ' ', $pageKey)),
                        'sections' => $sections
                    ];
                }
            }
        }

        return $pages;
    }

    /**
     * Get section images from content
     */
    private function getSectionImages($section)
    {
        $images = [];

        // If section has 'data' key (wrapped format), use that
        $sectionData = isset($section['data']) ? $section['data'] : $section;

        // Recursively find all image paths in section
        array_walk_recursive($sectionData, function($value, $key) use (&$images) {
            if (is_string($value) && (
                strpos($value, '.jpg') !== false ||
                strpos($value, '.jpeg') !== false ||
                strpos($value, '.png') !== false ||
                strpos($value, '.svg') !== false ||
                strpos($value, '.gif') !== false ||
                strpos($value, '.webp') !== false ||
                strpos($value, 'assets/img') !== false ||
                (strpos($key, 'image') !== false && strpos($value, 'http') === false) ||
                (strpos($key, 'icon') !== false && strpos($value, 'http') === false) ||
                (strpos($key, 'avatar') !== false && strpos($value, 'http') === false) ||
                (strpos($key, 'logo') !== false && strpos($value, 'http') === false)
            )) {
                // Avoid duplicates
                if (!in_array($value, $images)) {
                    $images[] = $value;
                }
            }
        });

        return array_slice($images, 0, 12); // Limit to 12 images
    }

    /**
     * Update department section visibility
     */
    protected function updateDepartmentSectionVisibility(string $sectionId, bool $visible)
    {
        $filePath = 'content/departments/department-sections.json';

        if (!Storage::exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'Department sections file not found'
            ], 404);
        }

        $content = json_decode(Storage::get($filePath), true);
        $sections = $content['sections'] ?? [];
        $updated = false;

        foreach ($sections as &$section) {
            if ($section['id'] === $sectionId) {
                $section['visible'] = $visible;
                $updated = true;
                break;
            }
        }

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Section not found'
            ], 404);
        }

        $content['sections'] = $sections;
        $content['meta']['last_updated'] = now()->toIso8601String();

        Storage::put($filePath, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return response()->json([
            'success' => true,
            'message' => 'Department section visibility updated successfully'
        ]);
    }

    /**
     * Load department sections
     */
    protected function loadDepartmentSections(): array
    {
        $filePath = 'content/departments/department-sections.json';

        if (!Storage::exists($filePath)) {
            return [];
        }

        $content = json_decode(Storage::get($filePath), true);
        return $content['sections'] ?? [];
    }

    /**
     * Get available section templates
     */
    public function getSectionTemplates()
    {
        $templates = $this->loadSectionTemplates();
        return response()->json([
            'success' => true,
            'templates' => $templates
        ]);
    }

    /**
     * Add new section to a page
     */
    public function addSection(Request $request)
    {
        try {
            $validated = $request->validate([
                'page' => 'required|string',
                'template' => 'required|string',
                'section_key' => 'required|string|regex:/^[a-z0-9_]+$/',
                'position' => 'nullable|string' // 'before:key' or 'after:key' or null for end
            ]);

            $page = $validated['page'];
            $templateKey = $validated['template'];
            $sectionKey = $validated['section_key'];
            $position = $validated['position'] ?? null;

            // Normalize path
            $filePath = "content/{$page}.json";
            $filePath = str_replace('\\', '/', $filePath);

            if (!Storage::exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page content file not found'
                ], 404);
            }

            $content = json_decode(Storage::get($filePath), true);

            // Check if section key already exists
            if (isset($content[$sectionKey])) {
                return response()->json([
                    'success' => false,
                    'message' => "Section key '{$sectionKey}' already exists. Please choose a different key."
                ], 400);
            }

            // Get template default data
            $templates = $this->loadSectionTemplates();
            $template = null;
            foreach ($templates as $t) {
                if ($t['key'] === $templateKey) {
                    $template = $t;
                    break;
                }
            }

            if (!$template) {
                return response()->json([
                    'success' => false,
                    'message' => 'Template not found'
                ], 404);
            }

            // Create new section with template data
            $newSection = [
                'visible' => true,
                'data' => $template['default_data']
            ];

            // Add section at specified position or at end
            if ($position && preg_match('/^(before|after):(.+)$/', $position, $matches)) {
                $posType = $matches[1];
                $posKey = $matches[2];
                $newContent = [];
                $added = false;

                foreach ($content as $key => $value) {
                    if ($posType === 'before' && $key === $posKey) {
                        $newContent[$sectionKey] = $newSection;
                        $added = true;
                    }
                    $newContent[$key] = $value;
                    if ($posType === 'after' && $key === $posKey) {
                        $newContent[$sectionKey] = $newSection;
                        $added = true;
                    }
                }

                if (!$added) {
                    $newContent[$sectionKey] = $newSection;
                }

                $content = $newContent;
            } else {
                $content[$sectionKey] = $newSection;
            }

            // Update sections_order if it exists
            if (isset($content['sections_order']) && is_array($content['sections_order'])) {
                if ($position && preg_match('/^(before|after):(.+)$/', $position, $matches)) {
                    $posType = $matches[1];
                    $posKey = $matches[2];
                    $orderIndex = array_search($posKey, $content['sections_order']);

                    if ($orderIndex !== false) {
                        if ($posType === 'before') {
                            array_splice($content['sections_order'], $orderIndex, 0, [$sectionKey]);
                        } else {
                            array_splice($content['sections_order'], $orderIndex + 1, 0, [$sectionKey]);
                        }
                    } else {
                        $content['sections_order'][] = $sectionKey;
                    }
                } else {
                    $content['sections_order'][] = $sectionKey;
                }
            }

            // Save updated content
            Storage::put($filePath, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

            return response()->json([
                'success' => true,
                'message' => 'Section added successfully',
                'section_key' => $sectionKey
            ]);

        } catch (\Exception $e) {
            \Log::error("Content Manager addSection error", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a section from a page
     */
    public function deleteSection(Request $request)
    {
        try {
            $validated = $request->validate([
                'page' => 'required|string',
                'section' => 'required|string'
            ]);

            $page = $validated['page'];
            $section = $validated['section'];

            // Normalize path
            $filePath = "content/{$page}.json";
            $filePath = str_replace('\\', '/', $filePath);

            if (!Storage::exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page content file not found'
                ], 404);
            }

            $content = json_decode(Storage::get($filePath), true);

            if (!isset($content[$section])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Section not found'
                ], 404);
            }

            unset($content[$section]);

            // Also remove from sections_order if it exists
            if (isset($content['sections_order']) && is_array($content['sections_order'])) {
                $content['sections_order'] = array_values(array_filter(
                    $content['sections_order'],
                    fn($key) => $key !== $section
                ));
            }

            // Save updated content
            Storage::put($filePath, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

            return response()->json([
                'success' => true,
                'message' => 'Section deleted successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error("Content Manager deleteSection error", [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reorder sections in a page
     */
    public function reorderSections(Request $request)
    {
        try {
            $validated = $request->validate([
                'page' => 'required|string',
                'order' => 'required|array'
            ]);

            $page = $validated['page'];
            $order = $validated['order'];

            // Normalize path
            $filePath = "content/{$page}.json";
            $filePath = str_replace('\\', '/', $filePath);

            if (!Storage::exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page content file not found'
                ], 404);
            }

            $content = json_decode(Storage::get($filePath), true);

            // Rebuild content in new order
            $newContent = [];

            // Preserve meta keys at the top
            $metaKeys = ['page_title', 'page_meta', 'page_description', 'page_settings', 'sections_order'];
            foreach ($metaKeys as $metaKey) {
                if (isset($content[$metaKey])) {
                    $newContent[$metaKey] = $content[$metaKey];
                }
            }

            // First add sections in specified order
            foreach ($order as $sectionKey) {
                if (isset($content[$sectionKey])) {
                    $newContent[$sectionKey] = $content[$sectionKey];
                }
            }

            // Add any remaining sections not in order array (meta fields, etc.)
            foreach ($content as $key => $value) {
                if (!isset($newContent[$key])) {
                    $newContent[$key] = $value;
                }
            }

            // Update sections_order if it exists
            if (isset($newContent['sections_order'])) {
                $newContent['sections_order'] = $order;
            }

            // Save updated content
            Storage::put($filePath, json_encode($newContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

            return response()->json([
                'success' => true,
                'message' => 'Sections reordered successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error("Content Manager reorderSections error", [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Load section templates with default data
     */
    protected function loadSectionTemplates(): array
    {
        return [
            // Hero Sections
            [
                'key' => 'hero_v1',
                'name' => 'Hero V1',
                'category' => 'Hero',
                'description' => 'Full-width hero with background image, title, subtitle and CTA buttons',
                'icon' => 'fas fa-image',
                'preview' => 'assets/img/home_1/hero_bg_1.jpg',
                'blade' => 'partials.page-builder.hero-v1',
                'default_data' => [
                    'background' => 'assets/img/home_1/hero_bg_1.jpg',
                    'subtitle' => 'Welcome to our platform',
                    'title' => 'Your Amazing <span>Title</span> Here',
                    'description' => 'Add your compelling description here to engage visitors.',
                    'primary_btn' => ['text' => 'Get Started', 'link' => '#'],
                    'secondary_btn' => ['text' => 'Learn More', 'link' => '#']
                ]
            ],
            [
                'key' => 'hero_v2',
                'name' => 'Hero V2',
                'category' => 'Hero',
                'description' => 'Centered hero with gradient or background',
                'icon' => 'fas fa-columns',
                'blade' => 'partials.page-builder.hero-v2',
                'default_data' => [
                    'subtitle' => 'Welcome',
                    'title' => 'Your <span>Amazing</span> Title Here',
                    'description' => 'Your description text goes here.',
                    'background' => '', // Empty for gradient fallback
                    'primary_btn' => ['text' => 'Get Started', 'link' => '#'],
                    'secondary_btn' => ['text' => 'Learn More', 'link' => '#']
                ]
            ],
            [
                'key' => 'hero_standard',
                'name' => 'Hero Standard',
                'category' => 'Hero',
                'description' => 'Simple centered hero with overlay',
                'icon' => 'fas fa-heading',
                'blade' => 'partials.page-builder.hero-standard',
                'default_data' => [
                    'background' => 'assets/img/others/page_heading_bg.jpg',
                    'title' => 'Page Title',
                    'breadcrumbs' => [
                        ['text' => 'Home', 'link' => '/'],
                        ['text' => 'Current Page', 'link' => '']
                    ]
                ]
            ],

            // About Sections
            [
                'key' => 'about_v1',
                'name' => 'About V1',
                'category' => 'About',
                'description' => 'About section with images, video button and feature list',
                'icon' => 'fas fa-info-circle',
                'blade' => 'partials.page-builder.about-v1',
                'default_data' => [
                    'est' => 'Est 1990',
                    'subtitle' => 'About Us',
                    'title' => 'Learn More About <span>Our Story</span>',
                    'description' => 'We are dedicated to providing the best services to our clients.',
                    'images' => ['assets/img/home_1/about_img_1.jpg', 'assets/img/home_1/about_img_2.jpg'],
                    'video_url' => 'https://www.youtube.com/watch?v=example',
                    'circle_text_image' => 'assets/img/home_1/about_circle_text.svg',
                    'programs' => [
                        ['title' => 'Undergraduate Programs', 'text' => 'Explore our diverse undergraduate offerings'],
                        ['title' => 'Graduate Programs', 'text' => 'Advanced study for career advancement'],
                        ['title' => 'Research Programs', 'text' => 'Cutting-edge research opportunities']
                    ],
                    'button' => ['label' => 'Learn More', 'url' => '#about']
                ]
            ],
            [
                'key' => 'about_v2',
                'name' => 'About V2',
                'category' => 'About',
                'description' => 'About section with dual images',
                'icon' => 'fas fa-id-card',
                'blade' => 'partials.page-builder.about-v2',
                'default_data' => [
                    'subtitle' => 'Who We Are',
                    'title' => 'About Our Organization',
                    'description' => 'A brief description about your organization and mission.',
                    'image_1' => 'assets/img/home_2/about_1.jpg',
                    'image_2' => 'assets/img/home_2/about_2.jpg',
                    'experience_years' => '25',
                    'experience_text' => 'Years Experience'
                ]
            ],
            [
                'key' => 'about_standard',
                'name' => 'About Standard',
                'category' => 'About',
                'description' => 'Simple about section',
                'icon' => 'fas fa-building',
                'blade' => 'partials.page-builder.about-standard',
                'default_data' => [
                    'title' => 'About Us',
                    'content' => 'Your about content goes here. You can add multiple paragraphs.',
                    'image' => 'assets/img/home_2/about_1.jpg'
                ]
            ],

            // Stats & Numbers
            [
                'key' => 'stats_counter',
                'name' => 'Stats Counter',
                'category' => 'Stats',
                'description' => 'Animated number counters with icons',
                'icon' => 'fas fa-chart-bar',
                'blade' => 'partials.page-builder.stats-counter',
                'default_data' => [
                    'subtitle' => 'Our Achievements',
                    'title' => 'Success in Numbers',
                    'description' => 'Real results that speak for themselves',
                    'stats' => [
                        ['icon' => 'fas fa-users', 'number' => 5000, 'suffix' => '+', 'title' => 'Students'],
                        ['icon' => 'fas fa-graduation-cap', 'number' => 150, 'suffix' => '+', 'title' => 'Courses'],
                        ['icon' => 'fas fa-trophy', 'number' => 50, 'suffix' => '+', 'title' => 'Awards'],
                        ['icon' => 'fas fa-globe', 'number' => 100, 'suffix' => '+', 'title' => 'Countries']
                    ],
                    'columns' => 4,
                    'style' => 'with-icons',
                    'background_style' => 'gradient'
                ]
            ],

            // Features
            [
                'key' => 'features_grid',
                'name' => 'Features Grid',
                'category' => 'Features',
                'description' => 'Grid layout of feature cards',
                'icon' => 'fas fa-th-large',
                'blade' => 'partials.page-builder.features-grid',
                'default_data' => [
                    'subtitle' => 'Our Features',
                    'title' => 'Why Choose Us',
                    'features' => [
                        ['icon' => 'fas fa-star', 'title' => 'Quality', 'description' => 'High quality services'],
                        ['icon' => 'fas fa-clock', 'title' => 'Fast', 'description' => 'Quick turnaround time'],
                        ['icon' => 'fas fa-shield-alt', 'title' => 'Secure', 'description' => 'Your data is safe'],
                        ['icon' => 'fas fa-headset', 'title' => 'Support', 'description' => '24/7 customer support']
                    ]
                ]
            ],
            [
                'key' => 'features_grid_v1',
                'name' => 'Features Grid V1',
                'category' => 'Features',
                'description' => 'Feature cards with icons and hover effects',
                'icon' => 'fas fa-boxes',
                'blade' => 'partials.page-builder.features-grid-v1',
                'default_data' => [
                    'subtitle' => 'Features',
                    'title' => 'What We Offer',
                    'items' => [
                        ['icon' => 'fas fa-laptop', 'title' => 'Online Learning', 'description' => 'Learn from anywhere'],
                        ['icon' => 'fas fa-certificate', 'title' => 'Certification', 'description' => 'Get certified'],
                        ['icon' => 'fas fa-users', 'title' => 'Expert Teachers', 'description' => 'Learn from the best']
                    ]
                ]
            ],

            // CTA (Call to Action)
            [
                'key' => 'cta_v1',
                'name' => 'CTA V1',
                'category' => 'CTA',
                'description' => 'Call to action with background',
                'icon' => 'fas fa-bullhorn',
                'blade' => 'partials.page-builder.cta-v1',
                'default_data' => [
                    'background' => 'assets/img/home_1/video_bg.jpg',
                    'title' => 'Ready to Get Started?',
                    'description' => 'Join thousands of satisfied customers today.',
                    'btn_text' => 'Get Started Now',
                    'btn_link' => '#'
                ]
            ],
            [
                'key' => 'cta_standard',
                'name' => 'CTA Standard',
                'category' => 'CTA',
                'description' => 'Call to action with primary and secondary buttons',
                'icon' => 'fas fa-hand-pointer',
                'blade' => 'partials.page-builder.cta-standard',
                'default_data' => [
                    'title' => 'Ready to Start Your Journey?',
                    'description' => 'Contact us today and take the first step.',
                    'background' => 'assets/img/home_1/video_bg.jpg',
                    'btn_text' => 'Apply Now',
                    'btn_link' => '/apply',
                    'btn_secondary_text' => 'Contact Us',
                    'btn_secondary_link' => '/contact'
                ]
            ],
            [
                'key' => 'newsletter_cta',
                'name' => 'Newsletter CTA',
                'category' => 'CTA',
                'description' => 'Newsletter subscription section',
                'icon' => 'fas fa-envelope',
                'blade' => 'partials.page-builder.newsletter-cta',
                'default_data' => [
                    'title' => 'Subscribe to Our Newsletter',
                    'description' => 'Get the latest updates delivered to your inbox',
                    'btn_text' => 'Subscribe',
                    'placeholder' => 'Enter your email'
                ]
            ],

            // Testimonials
            [
                'key' => 'testimonial_v1',
                'name' => 'Testimonial V1',
                'category' => 'Testimonials',
                'description' => 'Testimonial cards slider',
                'icon' => 'fas fa-quote-right',
                'blade' => 'partials.page-builder.testimonial-v1',
                'default_data' => [
                    'subtitle' => 'Testimonials',
                    'title' => 'What Our Clients Say',
                    'testimonials' => [
                        [
                            'name' => 'John Doe',
                            'role' => 'CEO, Company',
                            'image' => 'assets/img/home_2/avatar_1.png',
                            'text' => 'Excellent service and great results. Highly recommended!',
                            'rating' => 5
                        ],
                        [
                            'name' => 'Jane Smith',
                            'role' => 'Director, Organization',
                            'image' => 'assets/img/home_2/avatar_2.png',
                            'text' => 'Professional team and outstanding quality.',
                            'rating' => 5
                        ]
                    ]
                ]
            ],
            [
                'key' => 'testimonial_v2',
                'name' => 'Testimonial V2',
                'category' => 'Testimonials',
                'description' => 'Testimonial with large quote',
                'icon' => 'fas fa-comment-dots',
                'blade' => 'partials.page-builder.testimonial-v2',
                'default_data' => [
                    'subtitle' => 'What People Say',
                    'title' => 'Client Testimonials',
                    'items' => [
                        [
                            'name' => 'Client Name',
                            'position' => 'Position',
                            'avatar' => 'assets/img/home_2/avatar_1.png',
                            'quote' => 'Your testimonial text here.'
                        ]
                    ]
                ]
            ],

            // Team
            [
                'key' => 'team_grid',
                'name' => 'Team Grid',
                'category' => 'Team',
                'description' => 'Team members grid with social links',
                'icon' => 'fas fa-users',
                'blade' => 'partials.page-builder.team-grid',
                'default_data' => [
                    'subtitle' => 'Our Team',
                    'title' => 'Meet The Experts',
                    'members' => [
                        [
                            'name' => 'John Doe',
                            'role' => 'CEO',
                            'image' => 'assets/img/home_2/team_member_1.jpg',
                            'social' => [
                                ['icon' => 'fab fa-facebook-f', 'link' => '#'],
                                ['icon' => 'fab fa-twitter', 'link' => '#'],
                                ['icon' => 'fab fa-linkedin-in', 'link' => '#']
                            ]
                        ],
                        [
                            'name' => 'Jane Smith',
                            'role' => 'Director',
                            'image' => 'assets/img/home_2/team_member_2.jpg',
                            'social' => [
                                ['icon' => 'fab fa-facebook-f', 'link' => '#'],
                                ['icon' => 'fab fa-twitter', 'link' => '#']
                            ]
                        ],
                        [
                            'name' => 'Mike Johnson',
                            'role' => 'Manager',
                            'image' => 'assets/img/home_2/team_member_3.jpg',
                            'social' => [
                                ['icon' => 'fab fa-linkedin-in', 'link' => '#']
                            ]
                        ]
                    ]
                ]
            ],

            // FAQ
            [
                'key' => 'faq_accordion',
                'name' => 'FAQ Accordion',
                'category' => 'FAQ',
                'description' => 'Expandable FAQ section',
                'icon' => 'fas fa-question-circle',
                'blade' => 'partials.page-builder.faq-accordion',
                'default_data' => [
                    'subtitle' => 'FAQ',
                    'title' => 'Frequently Asked Questions',
                    'items' => [
                        ['question' => 'Question 1?', 'answer' => 'Answer 1 goes here.'],
                        ['question' => 'Question 2?', 'answer' => 'Answer 2 goes here.'],
                        ['question' => 'Question 3?', 'answer' => 'Answer 3 goes here.']
                    ]
                ]
            ],

            // Contact
            [
                'key' => 'contact_form',
                'name' => 'Contact Form',
                'category' => 'Contact',
                'description' => 'Contact form with info',
                'icon' => 'fas fa-envelope-open-text',
                'blade' => 'partials.page-builder.contact-form',
                'default_data' => [
                    'subtitle' => 'Contact Us',
                    'title' => 'Get In Touch',
                    'description' => 'Feel free to reach out to us.',
                    'email' => 'info@example.com',
                    'phone' => '+1 234 567 890',
                    'address' => '123 Street, City, Country'
                ]
            ],

            // Gallery
            [
                'key' => 'gallery_grid',
                'name' => 'Gallery Grid',
                'category' => 'Gallery',
                'description' => 'Image gallery with lightbox',
                'icon' => 'fas fa-images',
                'blade' => 'partials.page-builder.gallery-grid',
                'default_data' => [
                    'subtitle' => 'Gallery',
                    'title' => 'Our Photo Gallery',
                    'images' => [
                        ['src' => 'assets/img/home_1/campur_life_1.jpg', 'title' => 'Campus Life 1'],
                        ['src' => 'assets/img/home_1/campur_life_2.jpg', 'title' => 'Campus Life 2'],
                        ['src' => 'assets/img/home_1/campur_life_3.jpg', 'title' => 'Campus Life 3'],
                        ['src' => 'assets/img/home_1/campur_life_4.jpg', 'title' => 'Campus Life 4']
                    ]
                ]
            ],

            // Video
            [
                'key' => 'video_v1',
                'name' => 'Video Section',
                'category' => 'Video',
                'description' => 'Video with play button overlay',
                'icon' => 'fas fa-play-circle',
                'blade' => 'partials.page-builder.video-v1',
                'default_data' => [
                    'background' => 'assets/img/home_1/video_bg.jpg',
                    'video_url' => 'https://www.youtube.com/watch?v=example',
                    'title' => 'Watch Our Story',
                    'subtitle' => 'See what makes us different'
                ]
            ],

            // Blog
            [
                'key' => 'blog_v1',
                'name' => 'Blog Section',
                'category' => 'Blog',
                'description' => 'Latest blog posts grid',
                'icon' => 'fas fa-newspaper',
                'blade' => 'partials.page-builder.blog-v1',
                'default_data' => [
                    'subtitle' => 'Latest News',
                    'title' => 'From Our Blog',
                    'posts' => [
                        [
                            'title' => 'Blog Post Title',
                            'excerpt' => 'Short excerpt of the blog post...',
                            'image' => 'assets/img/home_2/post_1.jpg',
                            'date' => '2024-01-15',
                            'link' => '#'
                        ],
                        [
                            'title' => 'Another Blog Post',
                            'excerpt' => 'Another excerpt of the blog post...',
                            'image' => 'assets/img/home_2/post_2.jpg',
                            'date' => '2024-01-10',
                            'link' => '#'
                        ],
                        [
                            'title' => 'Third Blog Post',
                            'excerpt' => 'Third excerpt of the blog post...',
                            'image' => 'assets/img/home_2/post_3.jpg',
                            'date' => '2024-01-05',
                            'link' => '#'
                        ]
                    ],
                    'btn_text' => 'View All Posts',
                    'btn_link' => '/blog'
                ]
            ],

            // Other Elements
            [
                'key' => 'text_block',
                'name' => 'Text Block',
                'category' => 'Content',
                'description' => 'Simple text content block',
                'icon' => 'fas fa-align-left',
                'blade' => 'partials.page-builder.text-block',
                'default_data' => [
                    'title' => 'Section Title',
                    'content' => 'Your content goes here. You can add paragraphs, lists, and more.'
                ]
            ],
            [
                'key' => 'image_text',
                'name' => 'Image + Text',
                'category' => 'Content',
                'description' => 'Image with text side by side',
                'icon' => 'fas fa-file-image',
                'blade' => 'partials.page-builder.image-text',
                'default_data' => [
                    'image' => 'assets/img/home_2/about_1.jpg',
                    'image_position' => 'left',
                    'title' => 'Section Title',
                    'content' => 'Your content goes here.',
                    'btn_text' => 'Learn More',
                    'btn_link' => '#'
                ]
            ],
            [
                'key' => 'spacer',
                'name' => 'Spacer',
                'category' => 'Layout',
                'description' => 'Vertical spacing element',
                'icon' => 'fas fa-arrows-alt-v',
                'blade' => 'partials.page-builder.spacer',
                'default_data' => [
                    'height' => 80,
                    'height_mobile' => 40
                ]
            ],
            [
                'key' => 'divider',
                'name' => 'Divider',
                'category' => 'Layout',
                'description' => 'Horizontal line divider',
                'icon' => 'fas fa-minus',
                'blade' => 'partials.page-builder.divider',
                'default_data' => [
                    'style' => 'solid',
                    'width' => '100%',
                    'color' => '#e5e7eb'
                ]
            ],
            [
                'key' => 'brand_logos',
                'name' => 'Brand Logos',
                'category' => 'Partners',
                'description' => 'Partner/client logos carousel',
                'icon' => 'fas fa-handshake',
                'blade' => 'partials.page-builder.brand-logos',
                'default_data' => [
                    'title' => 'Our Partners',
                    'logos' => [
                        ['image' => 'assets/img/home_2/brand_1.svg', 'name' => 'Partner 1', 'link' => '#'],
                        ['image' => 'assets/img/home_2/brand_2.svg', 'name' => 'Partner 2', 'link' => '#'],
                        ['image' => 'assets/img/home_2/brand_3.svg', 'name' => 'Partner 3', 'link' => '#'],
                        ['image' => 'assets/img/home_2/brand_4.svg', 'name' => 'Partner 4', 'link' => '#'],
                        ['image' => 'assets/img/home_2/brand_5.svg', 'name' => 'Partner 5', 'link' => '#'],
                        ['image' => 'assets/img/home_2/brand_6.svg', 'name' => 'Partner 6', 'link' => '#']
                    ]
                ]
            ],
            [
                'key' => 'pricing_table',
                'name' => 'Pricing Table',
                'category' => 'Pricing',
                'description' => 'Pricing plans comparison',
                'icon' => 'fas fa-dollar-sign',
                'blade' => 'partials.page-builder.pricing-table',
                'default_data' => [
                    'subtitle' => 'Pricing',
                    'title' => 'Choose Your Plan',
                    'plans' => [
                        [
                            'name' => 'Basic',
                            'price' => '29',
                            'period' => 'month',
                            'features' => ['Feature 1', 'Feature 2', 'Feature 3'],
                            'btn_text' => 'Get Started',
                            'btn_link' => '#',
                            'featured' => false
                        ],
                        [
                            'name' => 'Pro',
                            'price' => '59',
                            'period' => 'month',
                            'features' => ['All Basic features', 'Feature 4', 'Feature 5'],
                            'btn_text' => 'Get Started',
                            'btn_link' => '#',
                            'featured' => true
                        ]
                    ]
                ]
            ],
            [
                'key' => 'timeline',
                'name' => 'Timeline',
                'category' => 'Content',
                'description' => 'Vertical timeline for history/process',
                'icon' => 'fas fa-stream',
                'blade' => 'partials.page-builder.timeline',
                'default_data' => [
                    'subtitle' => 'Our Journey',
                    'title' => 'Our History',
                    'items' => [
                        ['year' => '2020', 'title' => 'Founded', 'description' => 'Company was founded'],
                        ['year' => '2021', 'title' => 'Growth', 'description' => 'Expanded operations'],
                        ['year' => '2022', 'title' => 'Success', 'description' => 'Achieved milestones']
                    ]
                ]
            ],
            [
                'key' => 'featured_programs',
                'name' => 'Featured Programs',
                'category' => 'Programs',
                'description' => 'Programs carousel for departments',
                'icon' => 'fas fa-graduation-cap',
                'blade' => 'partials.page-builder.featured-programs',
                'default_data' => [
                    'heading' => [
                        'subtitle' => 'Featured Programs',
                        'title' => 'Our Programs'
                    ],
                    'programs' => [
                        [
                            'title' => 'Program Name',
                            'degree' => 'Bachelor',
                            'tuition' => '$10,000/year',
                            'mode' => 'Full-time',
                            'accredited' => true,
                            'url' => '#'
                        ]
                    ],
                    'cta' => [
                        'text' => 'View All Programs',
                        'url' => '#'
                    ]
                ]
            ],
            [
                'key' => 'department_listing',
                'name' => 'Department Listing',
                'category' => 'Departments',
                'description' => 'List of departments with cards',
                'icon' => 'fas fa-building',
                'blade' => 'partials.page-builder.department-listing',
                'default_data' => [
                    'subtitle' => 'Our Departments',
                    'title' => 'Explore Departments',
                    'departments' => []
                ]
            ],
            [
                'key' => 'programs_listing',
                'name' => 'Programs Listing',
                'category' => 'Programs',
                'description' => 'Dynamic program listing with tabs and pagination (pulls data from API)',
                'icon' => 'fas fa-list-alt',
                'blade' => 'partials.page-builder.programs-listing',
                'default_data' => [
                    'title' => 'Our Programs',
                    'subtitle' => 'DEGREE PROGRAMS',
                    'description' => 'Choose from a variety of programs tailored to your career goals',
                    'show_tabs' => true,
                    'show_pagination' => true,
                    'items_per_page' => 6,
                    'card_style' => 'modern',
                    'show_price' => true,
                    'show_duration' => true,
                    'empty_message' => 'No programs available at this time. Please check back later.'
                ]
            ]
        ];
    }
}
