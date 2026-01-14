<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Arr;

class ProgramSectionService
{
    /**
     * Load sections for a program
     */
    public function loadSections($departmentSlug, $programSlug, $majorSlug)
    {
        $filePath = "content/program-sections/{$departmentSlug}/{$programSlug}/{$majorSlug}.json";

        if (Storage::exists($filePath)) {
            $data = json_decode(Storage::get($filePath), true);
            return $data['sections'] ?? [];
        }

        // Return default template
        return $this->getDefaultSections();
    }

    /**
     * Get default sections from template
     */
    public function getDefaultSections()
    {
        $templatePath = 'content/program-sections/default-template.json';

        if (Storage::exists($templatePath)) {
            $data = json_decode(Storage::get($templatePath), true);
            return $data['sections'] ?? [];
        }

        // Fallback default sections
        return $this->getFallbackSections();
    }

    /**
     * Render all visible sections
     */
    public function renderSections($sections, $programData, $context = [])
    {
        $renderedSections = [];

        // Sort sections by order
        usort($sections, function($a, $b) {
            return ($a['order'] ?? 0) - ($b['order'] ?? 0);
        });

        // Find the first visible tab section to mark it as active
        $tabTypes = ['program-overview', 'program-curriculum', 'program-tuition', 'program-admissions'];
        $firstTabId = null;
        foreach ($sections as $section) {
            if (($section['visible'] ?? true) && in_array($section['type'], $tabTypes)) {
                $firstTabId = $section['id'];
                break;
            }
        }

        foreach ($sections as $section) {
            // Skip hidden sections
            if (($section['visible'] ?? true) === false) {
                continue;
            }

            // Add first tab ID to context for tab sections
            $sectionContext = $context;
            $sectionContext['firstTabId'] = $firstTabId;

            $renderedSections[] = [
                'id' => $section['id'],
                'type' => $section['type'],
                'name' => $section['name'],
                'html' => $this->renderSection($section, $programData, $sectionContext),
            ];
        }

        return $renderedSections;
    }

    /**
     * Render a single section
     */
    public function renderSection($section, $programData, $context = [])
    {
        $viewName = $this->getViewName($section['type']);

        if (!View::exists($viewName)) {
            return "<!-- Section view not found: {$viewName} -->";
        }

        // Check if this is a page builder template
        $isPageBuilderTemplate = str_starts_with($viewName, 'partials.page-builder.');

        if ($isPageBuilderTemplate) {
            // Page builder templates expect $section or $data to be the content directly
            $sectionContent = $section['content'] ?? [];

            // Map API data to content
            $sectionContent = $this->mapApiData($sectionContent, $programData);

            $data = array_merge([
                'section' => $sectionContent,  // Pass content directly as section
                'data' => $sectionContent,     // Also as data for compatibility
                'program' => $programData,
                'settings' => $section['settings'] ?? [],
                'content' => $sectionContent,
            ], $context);

            // Add specific data for certain section types
            $data = $this->addSpecialSectionData($section['type'], $data, $programData, $context);
        } else {
            // Program sections use the original structure
            $data = array_merge([
                'section' => $section,
                'program' => $programData,
                'settings' => $section['settings'] ?? [],
                'content' => $section['content'] ?? [],
            ], $context);

            // Map API data to content placeholders
            $data['content'] = $this->mapApiData($data['content'], $programData);
        }

        return View::make($viewName, $data)->render();
    }

    /**
     * Add special data for certain section types that need external data
     */
    protected function addSpecialSectionData($sectionType, $data, $programData, $context)
    {
        // For sections that might not have data, hide the empty message
        $sectionsWithOptionalData = ['featured-programs', 'department-listing', 'programs-listing'];
        if (in_array($sectionType, $sectionsWithOptionalData)) {
            $data['hideEmptyMessage'] = true;
        }

        switch ($sectionType) {
            case 'featured-programs':
                // Featured programs section needs $featuredPrograms array
                // For program pages, we can show related programs from the same department
                if (isset($context['department'])) {
                    $data['featuredPrograms'] = $this->getRelatedPrograms($context['department']['endpoint'] ?? '', $programData);
                }
                break;

            case 'department-listing':
                // Department listing would need departments data
                $data['departments'] = $context['departments'] ?? [];
                break;

            case 'programs-listing':
                // Programs listing would need programs data
                $data['programs'] = $context['programs'] ?? [];
                break;
        }

        return $data;
    }

    /**
     * Get related programs for featured programs section
     */
    protected function getRelatedPrograms($departmentSlug, $currentProgram)
    {
        // This would ideally fetch from ProgramService, but for now return empty
        // The section will show "No programs available" message which is acceptable
        // If you want to populate this, inject ProgramService in the constructor
        return [];
    }

    /**
     * Get view name for section type
     */
    protected function getViewName($sectionType)
    {
        // Program-specific sections
        $programSectionMap = [
            'program-hero' => 'partials.program-sections.hero',
            'program-tabs' => 'partials.program-sections.tabs',
            'program-overview' => 'partials.program-sections.overview',
            'program-curriculum' => 'partials.program-sections.curriculum',
            'program-tuition' => 'partials.program-sections.tuition',
            'program-admissions' => 'partials.program-sections.admissions',
            'program-sidebar' => 'partials.program-sections.sidebar',
            'custom-content' => 'partials.program-sections.custom-content',
            'cta-banner' => 'partials.program-sections.cta-banner',
            'faq-section' => 'partials.program-sections.faq',
        ];

        // Check program sections first
        if (isset($programSectionMap[$sectionType])) {
            return $programSectionMap[$sectionType];
        }

        // Try page builder sections (convert type to view path: about-v1 -> partials.page-builder.about-v1)
        $pageBuilderView = 'partials.page-builder.' . $sectionType;
        if (View::exists($pageBuilderView)) {
            return $pageBuilderView;
        }

        // Fallback to generic
        return 'partials.program-sections.generic';
    }

    /**
     * Map API data to content placeholders
     */
    protected function mapApiData($content, $programData)
    {
        if (empty($content) || empty($programData)) {
            return $content;
        }

        // Recursively process content
        return $this->processContentArray($content, $programData);
    }

    /**
     * Process content array recursively to map API fields
     */
    protected function processContentArray($content, $programData)
    {
        foreach ($content as $key => $value) {
            if (is_array($value)) {
                if (isset($value['api_field'])) {
                    // Map API field to value
                    $apiValue = Arr::get($programData, $value['api_field']);

                    if ($apiValue !== null) {
                        // Apply format if specified
                        if (isset($value['format']) && $value['format'] === 'currency') {
                            $apiValue = '$' . number_format($apiValue);
                        }

                        // Apply suffix if specified
                        if (isset($value['suffix'])) {
                            $apiValue .= $value['suffix'];
                        }

                        // Apply truncation if specified
                        if (isset($value['truncate'])) {
                            $apiValue = \Str::limit($apiValue, $value['truncate']);
                        }

                        $content[$key]['value'] = $apiValue;
                    }
                } else {
                    $content[$key] = $this->processContentArray($value, $programData);
                }
            }
        }

        return $content;
    }

    /**
     * Get fallback sections if no template exists
     */
    protected function getFallbackSections()
    {
        return [
            [
                'id' => 'hero',
                'type' => 'program-hero',
                'name' => 'Hero Section',
                'visible' => true,
                'order' => 1,
                'settings' => [
                    'show_breadcrumb' => true,
                    'show_stats' => true,
                ],
                'content' => []
            ],
            [
                'id' => 'overview',
                'type' => 'program-overview',
                'name' => 'Program Overview',
                'visible' => true,
                'order' => 2,
                'settings' => [],
                'content' => []
            ],
            [
                'id' => 'curriculum',
                'type' => 'program-curriculum',
                'name' => 'Curriculum',
                'visible' => true,
                'order' => 3,
                'settings' => [],
                'content' => []
            ],
            [
                'id' => 'tuition',
                'type' => 'program-tuition',
                'name' => 'Tuition & Fees',
                'visible' => true,
                'order' => 4,
                'settings' => [],
                'content' => []
            ],
            [
                'id' => 'admissions',
                'type' => 'program-admissions',
                'name' => 'Admissions',
                'visible' => true,
                'order' => 5,
                'settings' => [],
                'content' => []
            ],
            [
                'id' => 'sidebar',
                'type' => 'program-sidebar',
                'name' => 'Sidebar',
                'visible' => true,
                'order' => 6,
                'settings' => [],
                'content' => []
            ],
        ];
    }

    /**
     * Get value from API data using dot notation
     */
    public function getApiValue($programData, $fieldPath, $default = null)
    {
        return Arr::get($programData, $fieldPath, $default);
    }
}
