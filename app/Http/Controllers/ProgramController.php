<?php

namespace App\Http\Controllers;

use App\Services\DepartmentSyncService;
use App\Services\ProgramService;
use App\Services\ProgramSectionService;
use App\Services\ThemeService;
use Illuminate\Support\Facades\Storage;

class ProgramController extends BasePageController
{
    protected DepartmentSyncService $departmentService;
    protected ProgramService $programService;
    protected ProgramSectionService $programSectionService;
    protected ThemeService $themeService;

    public function __construct(
        DepartmentSyncService $departmentService,
        ProgramService $programService,
        ProgramSectionService $programSectionService,
        ThemeService $themeService
    ) {
        $this->departmentService = $departmentService;
        $this->programService = $programService;
        $this->programSectionService = $programSectionService;
        $this->themeService = $themeService;
    }

    /**
     * Show all programs for a school (academics page)
     * URL: /Business-Management/academics
     */
    public function academics(string $schoolSlug)
    {
        // Get department data
        $department = $this->departmentService->getDepartmentByEndpoint($schoolSlug);

        if (!$department) {
            abort(404, 'Department not found');
        }

        // Get programs grouped by type from API
        $programsByType = $this->programService->getProgramsByType($schoolSlug);

        // Load page content from JSON
        $pageContent = $this->loadAcademicsContent($schoolSlug);

        // Get sections in order
        $sections = $this->buildSections($pageContent, $department);

        // Get theme and globals
        $theme = $this->themeService->getActiveTheme();
        $globals = $this->loadGlobals();

        // Build header/footer
        $header = $this->buildHeader($globals);
        $footer = $this->buildFooter($globals);

        // Replace placeholders in page settings
        $pageTitle = str_replace(
            ['{department_name}', '{department_slug}'],
            [$department['school_name'], $schoolSlug],
            $pageContent['page_settings']['title'] ?? 'Academics'
        );
        $pageDescription = str_replace(
            ['{department_name}', '{department_slug}'],
            [$department['school_name'], $schoolSlug],
            $pageContent['page_settings']['description'] ?? ''
        );

        return view('pages.programs.academics-dynamic', array_merge($globals, [
            'department' => $department,
            'programsByType' => $programsByType,
            'sections' => $sections,
            'sectionsOrder' => $pageContent['sections_order'] ?? [],
            'page_title' => $department['school_name'] . ' - ' . $pageTitle,
            'page_meta' => [
                'title' => $department['school_name'] . ' - ' . $pageTitle,
                'description' => $pageDescription,
            ],
            'theme' => $theme,
            'header' => $header,
            'footer' => $footer,
            'globalContact' => $globals['text']['contact'] ?? [],
            'globals' => $globals,
        ]));
    }

    /**
     * Load academics page content from JSON
     */
    protected function loadAcademicsContent(string $schoolSlug): array
    {
        // First check for department-specific file
        $departmentFile = "content/department-{$schoolSlug}-academics.json";
        if (Storage::exists($departmentFile)) {
            return json_decode(Storage::get($departmentFile), true) ?? [];
        }

        // Fall back to default academics template
        $defaultFile = "content/department-academics.json";
        if (Storage::exists($defaultFile)) {
            return json_decode(Storage::get($defaultFile), true) ?? [];
        }

        return [];
    }

    /**
     * Build sections with replaced placeholders
     */
    protected function buildSections(array $pageContent, array $department): array
    {
        $sections = [];
        $sectionsOrder = $pageContent['sections_order'] ?? [];

        foreach ($sectionsOrder as $sectionKey) {
            if (!isset($pageContent[$sectionKey])) {
                continue;
            }

            $section = $pageContent[$sectionKey];

            // Skip invisible sections
            if (($section['visible'] ?? true) === false) {
                continue;
            }

            $sectionData = $section['data'] ?? $section;

            // Replace placeholders in section data
            $sectionData = $this->replacePlaceholders($sectionData, $department);

            $sections[$sectionKey] = [
                'type' => $this->getSectionType($sectionKey),
                'visible' => $section['visible'] ?? true,
                'data' => $sectionData,
            ];
        }

        return $sections;
    }

    /**
     * Get section type from key (e.g., hero_standard -> hero-standard)
     */
    protected function getSectionType(string $key): string
    {
        // Remove unique suffix if present (e.g., hero_standard_abc123 -> hero_standard)
        $parts = explode('_', $key);

        // Check if last part is a unique ID (8 chars alphanumeric)
        if (count($parts) > 2 && strlen(end($parts)) === 8) {
            array_pop($parts);
        }

        return str_replace('_', '-', implode('_', $parts));
    }

    /**
     * Replace placeholders in section data
     */
    protected function replacePlaceholders($data, array $department)
    {
        if (is_string($data)) {
            return str_replace(
                ['{department_name}', '{department_slug}'],
                [$department['school_name'] ?? '', $department['endpoint'] ?? ''],
                $data
            );
        }

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->replacePlaceholders($value, $department);
            }
        }

        return $data;
    }

    /**
     * Show specific program/major details
     * URL: /Business-Management/Associate-Degree/Logistics-management
     */
    public function show(string $schoolSlug, string $programSlug, string $majorSlug)
    {
        // Get department data
        $department = $this->departmentService->getDepartmentByEndpoint($schoolSlug);

        if (!$department) {
            abort(404, 'Department not found');
        }

        // Get course details from API
        $courseDetails = $this->programService->getCourseDetails($schoolSlug, $programSlug, $majorSlug);

        if (!$courseDetails) {
            abort(404, 'Program not found');
        }

        // Get theme and globals
        $theme = $this->themeService->getActiveTheme();
        $globals = $this->loadGlobals();

        // Replace API variables with actual values
        $brandName = $globals['text']['brand']['name'] ?? 'EduCVE';
        $courseDetails = $this->replaceApiVariables($courseDetails, $brandName);

        // Normalize API keys to lowercase for section templates
        $programData = $this->normalizeApiData($courseDetails);

        // Build header/footer
        $header = $this->buildHeader($globals);
        $footer = $this->buildFooter($globals);

        // Get registration URL from global settings
        $registrationUrl = $globals['text']['header']['cta_button']['url'] ?? '/students-registrations';

        // Load sections from JSON (or use default template)
        $sections = $this->programSectionService->loadSections($schoolSlug, $programSlug, $majorSlug);

        // Context for section rendering
        $context = [
            'department' => $department,
            'registrationUrl' => $registrationUrl,
            'brandName' => $brandName,
            'globals' => $globals,
            'globalContact' => $globals['text']['contact'] ?? [],
        ];

        // Render sections
        $renderedSections = $this->programSectionService->renderSections($sections, $programData, $context);

        // Group sections for layout (main content vs sidebar)
        $mainSections = [];
        $sidebarSections = [];
        $heroSection = null;
        $tabSection = null;

        foreach ($renderedSections as $rendered) {
            if ($rendered['type'] === 'program-hero') {
                $heroSection = $rendered;
            } elseif ($rendered['type'] === 'program-tabs') {
                $tabSection = $rendered;
            } elseif ($rendered['type'] === 'program-sidebar') {
                $sidebarSections[] = $rendered;
            } else {
                $mainSections[] = $rendered;
            }
        }

        // Check if sidebar was explicitly hidden (exists in sections but visibility is false)
        $sidebarHidden = false;
        foreach ($sections as $section) {
            if ($section['type'] === 'program-sidebar' && ($section['visible'] ?? true) === false) {
                $sidebarHidden = true;
                break;
            }
        }

        return view('pages.programs.details-dynamic', array_merge($globals, [
            'department' => $department,
            'program' => $programData,
            'sections' => $sections,
            'renderedSections' => $renderedSections,
            'heroSection' => $heroSection,
            'tabSection' => $tabSection,
            'mainSections' => $mainSections,
            'sidebarSections' => $sidebarSections,
            'sidebarHidden' => $sidebarHidden,
            'page_title' => $programData['majorName'] ?? 'Program Details',
            'page_meta' => [
                'title' => ($programData['majorName'] ?? 'Program') . ' - ' . $department['school_name'],
                'description' => $programData['h2Description'] ?? '',
            ],
            'theme' => $theme,
            'header' => $header,
            'footer' => $footer,
            'globalContact' => $globals['text']['contact'] ?? [],
            'registrationUrl' => $registrationUrl,
            'brandName' => $brandName,
        ]));
    }

    /**
     * Normalize API data keys to camelCase for consistent access in templates
     */
    protected function normalizeApiData(array $data): array
    {
        $normalized = [];

        foreach ($data as $key => $value) {
            // Convert key to camelCase (first letter lowercase)
            $normalizedKey = lcfirst($key);

            // Recursively normalize nested arrays
            if (is_array($value)) {
                $normalized[$normalizedKey] = $this->normalizeApiData($value);
            } else {
                $normalized[$normalizedKey] = $value;
            }
        }

        return $normalized;
    }

    /**
     * Replace API variables like [Var_BrandName] with actual values
     */
    protected function replaceApiVariables($data, string $brandName)
    {
        if (is_string($data)) {
            return str_replace(
                ['[Var_BrandName]', '[VAR_BRANDNAME]', '[var_brandname]'],
                [$brandName, $brandName, $brandName],
                $data
            );
        }

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->replaceApiVariables($value, $brandName);
            }
        }

        return $data;
    }

    /**
     * Build header data
     */
    protected function buildHeader($globals): array
    {
        $header = $globals['navigation']['header'] ?? [];
        $globalHeaderText = $globals['text']['header'] ?? [];
        $globalContact = $globals['text']['contact'] ?? [];

        if (!empty($globalContact)) {
            $header['contact'] = [
                'phone' => [
                    'label' => $globalContact['labels']['phone'] ?? 'Call',
                    'value' => $globalContact['phone']['secondary'] ?? '',
                    'icon' => $globalContact['icons']['phone'] ?? '',
                ],
                'email' => [
                    'label' => $globalContact['labels']['email'] ?? 'Email',
                    'value' => $globalContact['email']['support'] ?? '',
                    'icon' => $globalContact['icons']['email'] ?? '',
                ],
            ];
        }

        if (!empty($globalHeaderText['cta_button'])) {
            $header['cta_button'] = $globalHeaderText['cta_button'];
        }

        return $header;
    }

    /**
     * Build footer data
     */
    protected function buildFooter($globals): array
    {
        $footer = [];
        $globalFooterNav = $globals['navigation']['footer'] ?? [];
        $globalFooterText = $globals['text']['footer'] ?? [];
        $globalContact = $globals['text']['contact'] ?? [];

        foreach (['navigate', 'courses', 'bottom'] as $key) {
            if (!empty($globalFooterNav[$key])) {
                $footer[$key] = $globalFooterNav[$key];
            }
        }

        if (!empty($globalContact)) {
            $footer['about'] = [
                'text' => $globalFooterText['about']['text'] ?? '',
                'phone' => $globalContact['phone']['primary'] ?? '',
                'phone_link' => $globalContact['phone']['primary_link'] ?? '',
                'email' => $globalContact['email']['primary'] ?? '',
                'address' => $globalContact['address']['primary_html'] ?? '',
                'socials' => $globalContact['socials'] ?? [],
            ];
        }

        return $footer;
    }
}
