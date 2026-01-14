<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DepartmentTemplateController extends Controller
{
    protected $templatesPath = 'content/department-templates';

    /**
     * Show department template editor for a specific API
     */
    public function edit($apiSlug)
    {
        $template = $this->getTemplateForApi($apiSlug);
        $api = $this->getApiInfo($apiSlug);

        if (!$api) {
            return redirect()->route('admin.page-builder.index')
                ->with('error', 'API not found.');
        }

        // Get section library for the editor
        $sectionLibrary = $this->getSectionLibrary();

        return view('admin.department-template.edit', [
            'template' => $template,
            'api' => $api,
            'sectionLibrary' => $sectionLibrary
        ]);
    }

    /**
     * Update department template
     */
    public function update(Request $request, $apiSlug)
    {
        $template = $this->getTemplateForApi($apiSlug);

        $validated = $request->validate([
            'sections' => 'nullable|array',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $template['sections'] = $validated['sections'] ?? [];
        $template['meta'] = [
            'title' => $validated['meta_title'] ?? '',
            'description' => $validated['meta_description'] ?? ''
        ];
        $template['updated_at'] = now()->toIso8601String();

        // Save template
        Storage::put(
            $this->templatesPath . '/' . $apiSlug . '.json',
            json_encode($template, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        return response()->json([
            'success' => true,
            'message' => 'Department template updated successfully'
        ]);
    }

    /**
     * Add section to template
     */
    public function addSection(Request $request, $apiSlug)
    {
        $template = $this->getTemplateForApi($apiSlug);

        $validated = $request->validate([
            'type' => 'required|string',
            'data' => 'nullable|array',
        ]);

        $sectionLibrary = $this->getSectionLibrary();
        $sectionDefinition = $this->findSectionInLibrary($validated['type'], $sectionLibrary);

        $newSection = [
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'type' => $validated['type'],
            'visible' => true,
            'data' => $validated['data'] ?? ($sectionDefinition['default_data'] ?? []),
            'styles' => [
                'background_color' => null,
                'text_color' => null,
                'padding_top' => '60',
                'padding_bottom' => '60'
            ]
        ];

        $template['sections'][] = $newSection;
        $template['updated_at'] = now()->toIso8601String();

        Storage::put(
            $this->templatesPath . '/' . $apiSlug . '.json',
            json_encode($template, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        return response()->json([
            'success' => true,
            'section' => $newSection
        ]);
    }

    /**
     * Update specific section in template
     */
    public function updateSection(Request $request, $apiSlug, $sectionId)
    {
        $template = $this->getTemplateForApi($apiSlug);

        $validated = $request->validate([
            'data' => 'nullable|array',
            'styles' => 'nullable|array',
            'visible' => 'nullable|boolean',
        ]);

        $sectionIndex = $this->findSectionIndex($template['sections'], $sectionId);

        if ($sectionIndex === false) {
            return response()->json([
                'success' => false,
                'message' => 'Section not found'
            ], 404);
        }

        if (isset($validated['data'])) {
            $template['sections'][$sectionIndex]['data'] = $validated['data'];
        }
        if (isset($validated['styles'])) {
            $template['sections'][$sectionIndex]['styles'] = $validated['styles'];
        }
        if (isset($validated['visible'])) {
            $template['sections'][$sectionIndex]['visible'] = $validated['visible'];
        }

        $template['updated_at'] = now()->toIso8601String();

        Storage::put(
            $this->templatesPath . '/' . $apiSlug . '.json',
            json_encode($template, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        return response()->json([
            'success' => true,
            'section' => $template['sections'][$sectionIndex]
        ]);
    }

    /**
     * Delete section from template
     */
    public function deleteSection($apiSlug, $sectionId)
    {
        $template = $this->getTemplateForApi($apiSlug);

        $sectionIndex = $this->findSectionIndex($template['sections'], $sectionId);

        if ($sectionIndex === false) {
            return response()->json([
                'success' => false,
                'message' => 'Section not found'
            ], 404);
        }

        array_splice($template['sections'], $sectionIndex, 1);
        $template['updated_at'] = now()->toIso8601String();

        Storage::put(
            $this->templatesPath . '/' . $apiSlug . '.json',
            json_encode($template, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        return response()->json(['success' => true]);
    }

    /**
     * Reorder sections in template
     */
    public function reorderSections(Request $request, $apiSlug)
    {
        $template = $this->getTemplateForApi($apiSlug);

        $validated = $request->validate([
            'section_ids' => 'required|array',
        ]);

        $reorderedSections = [];
        foreach ($validated['section_ids'] as $sectionId) {
            $index = $this->findSectionIndex($template['sections'], $sectionId);
            if ($index !== false) {
                $reorderedSections[] = $template['sections'][$index];
            }
        }

        $template['sections'] = $reorderedSections;
        $template['updated_at'] = now()->toIso8601String();

        Storage::put(
            $this->templatesPath . '/' . $apiSlug . '.json',
            json_encode($template, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        return response()->json(['success' => true]);
    }

    /**
     * Get template for specific API
     */
    protected function getTemplateForApi($apiSlug)
    {
        $templatePath = $this->templatesPath . '/' . $apiSlug . '.json';

        if (Storage::exists($templatePath)) {
            return json_decode(Storage::get($templatePath), true);
        }

        // Return default template structure
        return [
            'api_slug' => $apiSlug,
            'meta' => [
                'title' => '{department_name} - Department',
                'description' => 'Learn more about our {department_name} department'
            ],
            'sections' => [],
            'created_at' => now()->toIso8601String(),
            'updated_at' => now()->toIso8601String()
        ];
    }

    /**
     * Get API info from registry
     */
    protected function getApiInfo($apiSlug)
    {
        $registriesPath = storage_path('app/content/api-registry/api-registries.json');

        if (!file_exists($registriesPath)) {
            return null;
        }

        $data = json_decode(file_get_contents($registriesPath), true) ?? [];
        $apis = $data['apis'] ?? [];

        foreach ($apis as $api) {
            if ($api['slug'] === $apiSlug) {
                // Get department count from DepartmentSyncService
                try {
                    $departmentService = app(\App\Services\DepartmentSyncService::class);
                    $departments = $departmentService->getVisibleDepartments();
                    $api['department_count'] = count($departments);
                } catch (\Exception $e) {
                    $api['department_count'] = 0;
                }

                return $api;
            }
        }

        return null;
    }

    /**
     * Find section index by ID
     */
    protected function findSectionIndex($sections, $sectionId)
    {
        foreach ($sections as $index => $section) {
            if ($section['id'] === $sectionId) {
                return $index;
            }
        }
        return false;
    }

    /**
     * Find section definition in library
     */
    protected function findSectionInLibrary($type, $library)
    {
        foreach ($library as $category) {
            if (isset($category['sections'][$type])) {
                return $category['sections'][$type];
            }
        }
        return null;
    }

    /**
     * Get section library (copied from PageBuilderController)
     */
    protected function getSectionLibrary()
    {
        // Import from PageBuilderController or create instance
        $pageBuilderController = new \App\Http\Controllers\Admin\PageBuilderController();
        return $pageBuilderController->getSectionLibrary();
    }
}
