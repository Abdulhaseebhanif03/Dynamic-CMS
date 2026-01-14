<?php

namespace App\Http\Controllers;

use App\Services\DepartmentSyncService;
use App\Services\DepartmentVariableService;
use App\Services\ThemeService;
use App\Services\ProgramService;
use Illuminate\Support\Facades\Storage;

class DepartmentController extends BasePageController
{
    protected DepartmentSyncService $syncService;
    protected DepartmentVariableService $variableService;
    protected ThemeService $themeService;
    protected ProgramService $programService;

    public function __construct(
        DepartmentSyncService $syncService,
        DepartmentVariableService $variableService,
        ThemeService $themeService,
        ProgramService $programService
    ) {
        $this->syncService = $syncService;
        $this->variableService = $variableService;
        $this->themeService = $themeService;
        $this->programService = $programService;
    }

    /**
     * Legacy department page
     */
    public function index()
    {
        $globals = $this->loadGlobals();
        $pageContent = json_decode(Storage::get('content/pages/department.json'), true) ?? [];

        // Apply variable replacements
        $pageContent = $this->variableService->replaceInArray($pageContent);

        // Fetch programs from API and map to expected format (like dynamic department pages)
        $schoolSlug = 'Business-Management'; // Default school for legacy page
        $apiPrograms = $this->programService->getFeaturedPrograms($schoolSlug);
        $featuredPrograms = $this->mapProgramsToViewFormat($apiPrograms);

        // Update featured programs in page content with API data
        if (!empty($featuredPrograms) && isset($pageContent['featured_programs']['data'])) {
            $pageContent['featured_programs']['data']['programs'] = $featuredPrograms;
        }

        // Build header/footer
        $header = $this->buildHeader($globals);
        $footer = $this->buildFooter($globals);
        $globalContact = $globals['text']['contact'] ?? [];

        // Unwrap section data and add __visible meta key for @sectionVisible directive
        $viewData = [];
        foreach ($pageContent as $key => $value) {
            if (is_array($value) && isset($value['visible'])) {
                $viewData[$key] = $value['data'] ?? $value;
                $viewData[$key]['__visible'] = $value['visible'];
            } else {
                $viewData[$key] = $value;
            }
        }

        return view('pages.department', array_merge($globals, $viewData, [
            'theme' => $globals['theme'] ?? [],
            'header' => $header,
            'footer' => $footer,
            'globalContact' => $globalContact,
            'featuredPrograms' => $featuredPrograms,
        ]));
    }

    /**
     * List all departments
     */
    public function list()
    {
        $departments = $this->syncService->getVisibleDepartments();

        $departments = array_map(function ($dept) {
            return $this->variableService->replaceInDepartment($dept);
        }, $departments);

        $theme = $this->themeService->getActiveTheme();
        $globals = $this->loadGlobals();

        $headerFooterData = [
            'header' => $globals['navigation']['header'] ?? [],
            'footer' => $globals['navigation']['footer'] ?? [],
        ];

        return view('pages.departments.list', array_merge($globals, [
            'departments' => $departments,
            'theme' => $theme,
            'page_title' => 'Our Departments',
            'page_meta' => [
                'title' => 'Our Departments',
                'description' => 'Explore our diverse range of academic departments and programs'
            ]
        ], $headerFooterData));
    }

    /**
     * Display dynamic department page by endpoint
     * Uses individual department JSON file (e.g., Business-Management.json)
     */
    public function show(string $endpoint)
    {
        $department = $this->syncService->getDepartmentByEndpoint($endpoint);

        if (!$department) {
            abort(404, 'Department not found');
        }

        $department = $this->variableService->replaceInDepartment($department);
        $theme = $this->themeService->getActiveTheme();
        $globals = $this->loadGlobals();

        // Load individual department JSON file
        $pageContent = $this->loadDepartmentPageContent($endpoint);

        // Fetch programs from API and map to expected format
        $apiPrograms = $this->programService->getFeaturedPrograms($endpoint);
        $featuredPrograms = $this->mapProgramsToViewFormat($apiPrograms);

        // Update featured programs in page content if from API
        if (!empty($featuredPrograms) && isset($pageContent['featured_programs']['data'])) {
            $pageContent['featured_programs']['data']['programs'] = $featuredPrograms;
        }

        // Apply variable replacements to page content
        $pageContent = $this->variableService->replaceInArray($pageContent);

        // Prepare header/footer
        $header = $this->buildHeader($globals);
        $footer = $this->buildFooter($globals);
        $globalContact = $globals['text']['contact'] ?? [];

        // Unwrap section data and add __visible meta key for @sectionVisible directive
        $viewData = [];
        foreach ($pageContent as $key => $value) {
            if (is_array($value) && isset($value['visible'])) {
                $viewData[$key] = $value['data'] ?? $value;
                $viewData[$key]['__visible'] = $value['visible'];
            } else {
                $viewData[$key] = $value;
            }
        }

        return view('pages.departments.show', array_merge($globals, $viewData, [
            'department' => $department,
            'featuredPrograms' => $featuredPrograms,
            'theme' => $theme,
            'header' => $header,
            'footer' => $footer,
            'globalContact' => $globalContact,
            'page_title' => $pageContent['page_title'] ?? $department['school_name'],
            'page_meta' => $pageContent['page_meta'] ?? [
                'title' => $department['h1'] ?? $department['school_name'],
                'description' => $department['h1_description'] ?? ''
            ]
        ]));
    }

    /**
     * Load individual department page content JSON
     */
    protected function loadDepartmentPageContent(string $endpoint): array
    {
        $path = "content/departments/{$endpoint}.json";

        if (!Storage::exists($path)) {
            // Fallback to global sections if individual file doesn't exist
            return $this->buildDefaultPageContent($endpoint);
        }

        return json_decode(Storage::get($path), true) ?? [];
    }

    /**
     * Build default page content from global sections config
     */
    protected function buildDefaultPageContent(string $endpoint): array
    {
        $sectionsConfig = $this->loadDepartmentSections();
        $sections = $sectionsConfig['sections'] ?? [];

        $pageContent = [
            'page_title' => 'Department',
            'page_meta' => ['title' => 'Department', 'description' => '']
        ];

        foreach ($sections as $section) {
            $pageContent[$section['id']] = [
                'visible' => $section['visible'] ?? true,
                'data' => $section['data'] ?? []
            ];
        }

        return $pageContent;
    }

    /**
     * Load global department sections configuration
     */
    protected function loadDepartmentSections(): array
    {
        $path = 'content/departments/department-sections.json';

        if (!Storage::exists($path)) {
            return ['sections' => []];
        }

        return json_decode(Storage::get($path), true) ?? ['sections' => []];
    }

    /**
     * Map API programs to view-expected format
     */
    protected function mapProgramsToViewFormat(array $apiPrograms): array
    {
        return array_map(function ($program) {
            return [
                'degree' => $program['programName'] ?? 'Program',
                'title' => $program['majorName'] ?? '',
                'tuition' => '$' . number_format((float)($program['courseFees'] ?? 0)),
                'mode' => $program['courseDuration'] ?? '',
                'url' => $program['slug'] ?? '#',
                'accredited' => true,
            ];
        }, $apiPrograms);
    }

    /**
     * Build sections array from config with mapped department data
     */
    protected function buildSectionsFromConfig(array $config, array $department): array
    {
        $sections = [];
        $configSections = $config['sections'] ?? [];

        // Sort by order
        usort($configSections, fn($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));

        foreach ($configSections as $sectionConfig) {
            if (!($sectionConfig['visible'] ?? true)) {
                continue;
            }

            $section = [
                'id' => $sectionConfig['id'],
                'type' => $sectionConfig['type'],
                'data' => $sectionConfig['data'] ?? [],
                'styles' => $sectionConfig['styles'] ?? []
            ];

            // Apply mappings from department data
            if (!empty($sectionConfig['mapping'])) {
                $section['data'] = $this->applyMappings(
                    $section['data'],
                    $sectionConfig['mapping'],
                    $department
                );
            }

            // Replace template variables
            $section['data'] = $this->replaceTemplateVariables($section['data'], $department);

            $sections[] = $section;
        }

        return $sections;
    }

    /**
     * Apply data mappings from department fields
     */
    protected function applyMappings(array $data, array $mapping, array $department): array
    {
        foreach ($mapping as $targetKey => $sourceKey) {
            if (is_string($sourceKey)) {
                // Simple mapping: title => h1
                if (isset($department[$sourceKey])) {
                    $data[$targetKey] = $department[$sourceKey];
                }
            } elseif (is_array($sourceKey)) {
                // Complex mapping for features: features => [{title: h4, description: h4_description}, ...]
                if ($targetKey === 'features') {
                    $features = [];
                    foreach ($sourceKey as $featureMapping) {
                        $feature = [];
                        foreach ($featureMapping as $fKey => $fSource) {
                            if (isset($department[$fSource])) {
                                $feature[$fKey] = $department[$fSource];
                            } else {
                                $feature[$fKey] = $featureMapping[$fKey] ?? '';
                            }
                        }
                        if (!empty($feature['title'])) {
                            $features[] = $feature;
                        }
                    }
                    $data[$targetKey] = $features;
                }
            }
        }

        return $data;
    }

    /**
     * Replace template variables in data
     */
    protected function replaceTemplateVariables($data, array $department)
    {
        $variables = [
            '{department_name}' => $department['school_name'] ?? '',
            '{department_slug}' => $department['endpoint'] ?? '',
            '{department_h1}' => $department['h1'] ?? '',
            '{department_h1_description}' => $department['h1_description'] ?? '',
            '{department_h2}' => $department['h2'] ?? '',
            '{department_h2_description}' => $department['h2_description'] ?? '',
            '{department_h3}' => $department['h3'] ?? '',
            '{department_h3_description}' => $department['h3_description'] ?? '',
        ];

        return $this->replaceVariablesRecursive($data, $variables);
    }

    /**
     * Recursively replace variables in nested arrays/strings
     */
    protected function replaceVariablesRecursive($data, array $variables)
    {
        if (is_string($data)) {
            foreach ($variables as $placeholder => $value) {
                $data = str_replace($placeholder, $value, $data);
            }
            return $data;
        }

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->replaceVariablesRecursive($value, $variables);
            }
            return $data;
        }

        return $data;
    }

    /**
     * Build header data from globals
     */
    protected function buildHeader(array $globals): array
    {
        $header = $globals['navigation']['header'] ?? [];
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

        $globalHeaderText = $globals['text']['header'] ?? [];
        if (!empty($globalHeaderText['cta_button'])) {
            $header['cta_button'] = $globalHeaderText['cta_button'];
        }

        return $header;
    }

    /**
     * Build footer data from globals
     */
    protected function buildFooter(array $globals): array
    {
        $footer = [];
        $globalContact = $globals['text']['contact'] ?? [];

        if (!empty($globals['navigation']['footer'])) {
            foreach (['navigate', 'courses', 'bottom'] as $key) {
                if (!empty($globals['navigation']['footer'][$key])) {
                    $footer[$key] = $globals['navigation']['footer'][$key];
                }
            }
        }

        $globalFooterText = $globals['text']['footer'] ?? [];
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
