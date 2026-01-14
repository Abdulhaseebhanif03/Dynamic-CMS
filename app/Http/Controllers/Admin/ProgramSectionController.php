<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProgramService;
use App\Services\DepartmentSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProgramSectionController extends Controller
{
    protected $programService;
    protected $departmentSyncService;

    public function __construct(ProgramService $programService, DepartmentSyncService $departmentSyncService)
    {
        $this->programService = $programService;
        $this->departmentSyncService = $departmentSyncService;
    }

    /**
     * Show program section editor
     */
    public function index(Request $request)
    {
        // Get all departments
        $departments = $this->departmentSyncService->getAllDepartments();

        // Get selected department
        $selectedDepartment = $request->get('department');
        $selectedProgram = $request->get('program');
        $selectedMajor = $request->get('major');

        // Get programs for selected department
        $programs = [];
        $programData = null;
        $sectionTemplate = null;

        if ($selectedDepartment) {
            $programsByType = $this->programService->getProgramsByType($selectedDepartment);
            $programs = $this->flattenPrograms($programsByType);

            // If program is selected, get the data
            if ($selectedProgram && $selectedMajor) {
                $programData = $this->programService->getCourseDetails($selectedDepartment, $selectedProgram, $selectedMajor);

                // Load section template for this program
                $sectionTemplate = $this->loadProgramSections($selectedDepartment, $selectedProgram, $selectedMajor);
            }
        }

        // Get default template for reference
        $defaultTemplate = $this->loadDefaultTemplate();

        // Get available section types
        $sectionTypes = $this->getAvailableSectionTypes();

        return view('admin.program-sections.index', compact(
            'departments',
            'programs',
            'selectedDepartment',
            'selectedProgram',
            'selectedMajor',
            'programData',
            'sectionTemplate',
            'defaultTemplate',
            'sectionTypes'
        ));
    }

    /**
     * Get programs for a department (AJAX)
     */
    public function getPrograms(Request $request)
    {
        $departmentSlug = $request->get('department');

        if (!$departmentSlug) {
            return response()->json(['programs' => []]);
        }

        $programsByType = $this->programService->getProgramsByType($departmentSlug);
        $programs = $this->flattenPrograms($programsByType);

        return response()->json(['programs' => $programs]);
    }

    /**
     * Get program data (AJAX)
     */
    public function getProgramData(Request $request)
    {
        $departmentSlug = $request->get('department');
        $programSlug = $request->get('program');
        $majorSlug = $request->get('major');

        if (!$departmentSlug || !$programSlug || !$majorSlug) {
            return response()->json(['error' => 'Missing parameters'], 400);
        }

        $programData = $this->programService->getCourseDetails($departmentSlug, $programSlug, $majorSlug);
        $sectionTemplate = $this->loadProgramSections($departmentSlug, $programSlug, $majorSlug);

        return response()->json([
            'programData' => $programData,
            'sections' => $sectionTemplate
        ]);
    }

    /**
     * Save program sections
     */
    public function saveSections(Request $request)
    {
        $validated = $request->validate([
            'department' => 'required|string',
            'program' => 'required|string',
            'major' => 'required|string',
            'sections' => 'required|array',
        ]);

        $filePath = $this->getSectionFilePath($validated['department'], $validated['program'], $validated['major']);

        $data = [
            'department_slug' => $validated['department'],
            'program_slug' => $validated['program'],
            'major_slug' => $validated['major'],
            'updated_at' => now()->toIso8601String(),
            'sections' => $validated['sections'],
        ];

        Storage::put($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return response()->json([
            'success' => true,
            'message' => 'Program sections saved successfully'
        ]);
    }

    /**
     * Update a single section
     */
    public function updateSection(Request $request, $sectionId)
    {
        $validated = $request->validate([
            'department' => 'required|string',
            'program' => 'required|string',
            'major' => 'required|string',
            'section' => 'required|array',
        ]);

        $sections = $this->loadProgramSections($validated['department'], $validated['program'], $validated['major']);

        // Find and update the section
        $updated = false;
        foreach ($sections['sections'] as $index => $section) {
            if ($section['id'] === $sectionId) {
                $sections['sections'][$index] = array_merge($section, $validated['section']);
                $updated = true;
                break;
            }
        }

        if (!$updated) {
            return response()->json(['error' => 'Section not found'], 404);
        }

        // Save updated sections
        $filePath = $this->getSectionFilePath($validated['department'], $validated['program'], $validated['major']);
        $sections['updated_at'] = now()->toIso8601String();
        Storage::put($filePath, json_encode($sections, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return response()->json([
            'success' => true,
            'message' => 'Section updated successfully'
        ]);
    }

    /**
     * Toggle section visibility
     */
    public function toggleVisibility(Request $request, $sectionId)
    {
        $validated = $request->validate([
            'department' => 'required|string',
            'program' => 'required|string',
            'major' => 'required|string',
        ]);

        $sections = $this->loadProgramSections($validated['department'], $validated['program'], $validated['major']);

        // Find and toggle the section
        $found = false;
        $newVisibility = null;
        foreach ($sections['sections'] as $index => $section) {
            if ($section['id'] === $sectionId) {
                $newVisibility = !($section['visible'] ?? true);
                $sections['sections'][$index]['visible'] = $newVisibility;
                $found = true;
                break;
            }
        }

        if (!$found) {
            return response()->json([
                'success' => false,
                'message' => 'Section not found: ' . $sectionId
            ], 404);
        }

        // Save updated sections
        $filePath = $this->getSectionFilePath($validated['department'], $validated['program'], $validated['major']);
        $sections['updated_at'] = now()->toIso8601String();

        // Ensure directory exists
        $directory = dirname($filePath);
        if (!Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        Storage::put($filePath, json_encode($sections, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return response()->json([
            'success' => true,
            'message' => 'Section visibility toggled',
            'visible' => $newVisibility
        ]);
    }

    /**
     * Reorder sections
     */
    public function reorderSections(Request $request)
    {
        $validated = $request->validate([
            'department' => 'required|string',
            'program' => 'required|string',
            'major' => 'required|string',
            'section_ids' => 'required|array',
        ]);

        $sections = $this->loadProgramSections($validated['department'], $validated['program'], $validated['major']);

        // Create a map of current sections
        $sectionMap = [];
        foreach ($sections['sections'] as $section) {
            $sectionMap[$section['id']] = $section;
        }

        // Reorder based on new order
        $newSections = [];
        $order = 1;
        foreach ($validated['section_ids'] as $sectionId) {
            if (isset($sectionMap[$sectionId])) {
                $sectionMap[$sectionId]['order'] = $order++;
                $newSections[] = $sectionMap[$sectionId];
            }
        }

        $sections['sections'] = $newSections;

        // Save updated sections
        $filePath = $this->getSectionFilePath($validated['department'], $validated['program'], $validated['major']);
        $sections['updated_at'] = now()->toIso8601String();
        Storage::put($filePath, json_encode($sections, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return response()->json([
            'success' => true,
            'message' => 'Sections reordered successfully'
        ]);
    }

    /**
     * Add a new section
     */
    public function addSection(Request $request)
    {
        try {
            $validated = $request->validate([
                'department' => 'required|string',
                'program' => 'required|string',
                'major' => 'required|string',
                'section_type' => 'required|string',
            ]);

            $sections = $this->loadProgramSections($validated['department'], $validated['program'], $validated['major']);

            // Get the default template for this section type
            $defaultTemplate = $this->loadDefaultTemplate();
            $newSection = null;

            foreach ($defaultTemplate['sections'] ?? [] as $section) {
                if ($section['type'] === $validated['section_type']) {
                    $newSection = $section;
                    $newSection['id'] = $validated['section_type'] . '_' . Str::random(8);
                    $newSection['order'] = count($sections['sections'] ?? []) + 1;
                    break;
                }
            }

            // If section type not found in template, create a basic section
            if (!$newSection) {
                $sectionTypes = $this->getAvailableSectionTypes();
                if (!isset($sectionTypes[$validated['section_type']])) {
                    return response()->json(['success' => false, 'error' => 'Invalid section type'], 400);
                }

                $newSection = [
                    'id' => $validated['section_type'] . '_' . Str::random(8),
                    'type' => $validated['section_type'],
                    'name' => $sectionTypes[$validated['section_type']]['name'] ?? 'New Section',
                    'visible' => true,
                    'order' => count($sections['sections'] ?? []) + 1,
                    'settings' => [],
                    'content' => []
                ];
            }

            $sections['sections'][] = $newSection;

            // Save updated sections
            $filePath = $this->getSectionFilePath($validated['department'], $validated['program'], $validated['major']);
            $sections['updated_at'] = now()->toIso8601String();

            // Ensure directory exists
            $directory = dirname($filePath);
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
            }

            Storage::put($filePath, json_encode($sections, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return response()->json([
                'success' => true,
                'message' => 'Section added successfully',
                'section' => $newSection
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to add section: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a section
     */
    public function deleteSection(Request $request, $sectionId)
    {
        $validated = $request->validate([
            'department' => 'required|string',
            'program' => 'required|string',
            'major' => 'required|string',
        ]);

        $sections = $this->loadProgramSections($validated['department'], $validated['program'], $validated['major']);

        // Remove the section
        $sections['sections'] = array_values(array_filter($sections['sections'], function($section) use ($sectionId) {
            return $section['id'] !== $sectionId;
        }));

        // Reorder remaining sections
        foreach ($sections['sections'] as $index => $section) {
            $sections['sections'][$index]['order'] = $index + 1;
        }

        // Save updated sections
        $filePath = $this->getSectionFilePath($validated['department'], $validated['program'], $validated['major']);
        $sections['updated_at'] = now()->toIso8601String();
        Storage::put($filePath, json_encode($sections, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return response()->json([
            'success' => true,
            'message' => 'Section deleted successfully'
        ]);
    }

    /**
     * Reset sections to default template
     */
    public function resetToDefault(Request $request)
    {
        $validated = $request->validate([
            'department' => 'required|string',
            'program' => 'required|string',
            'major' => 'required|string',
        ]);

        $filePath = $this->getSectionFilePath($validated['department'], $validated['program'], $validated['major']);

        // Delete existing file to use default
        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sections reset to default template'
        ]);
    }

    /**
     * Apply template to all programs in a department
     */
    public function applyTemplateToAll(Request $request)
    {
        $validated = $request->validate([
            'department' => 'required|string',
            'source_program' => 'required|string',
            'source_major' => 'required|string',
        ]);

        // Get source sections
        $sourceSections = $this->loadProgramSections($validated['department'], $validated['source_program'], $validated['source_major']);

        // Get all programs in department
        $programsByType = $this->programService->getProgramsByType($validated['department']);
        $programs = $this->flattenPrograms($programsByType);

        $applied = 0;
        foreach ($programs as $program) {
            // Skip source program
            if ($program['program_slug'] === $validated['source_program'] && $program['major_slug'] === $validated['source_major']) {
                continue;
            }

            $filePath = $this->getSectionFilePath($validated['department'], $program['program_slug'], $program['major_slug']);

            $data = [
                'department_slug' => $validated['department'],
                'program_slug' => $program['program_slug'],
                'major_slug' => $program['major_slug'],
                'updated_at' => now()->toIso8601String(),
                'sections' => $sourceSections['sections'],
            ];

            Storage::put($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            $applied++;
        }

        return response()->json([
            'success' => true,
            'message' => "Template applied to {$applied} programs"
        ]);
    }

    /**
     * Load program sections from file or return default
     */
    protected function loadProgramSections($departmentSlug, $programSlug, $majorSlug)
    {
        $filePath = $this->getSectionFilePath($departmentSlug, $programSlug, $majorSlug);

        if (Storage::exists($filePath)) {
            return json_decode(Storage::get($filePath), true);
        }

        // Return default template with program-specific identifiers
        $defaultTemplate = $this->loadDefaultTemplate();

        return [
            'department_slug' => $departmentSlug,
            'program_slug' => $programSlug,
            'major_slug' => $majorSlug,
            'updated_at' => null,
            'sections' => $defaultTemplate['sections'],
        ];
    }

    /**
     * Load default template
     */
    protected function loadDefaultTemplate()
    {
        $templatePath = 'content/program-sections/default-template.json';

        if (Storage::exists($templatePath)) {
            return json_decode(Storage::get($templatePath), true);
        }

        return ['sections' => []];
    }

    /**
     * Get file path for program sections
     */
    protected function getSectionFilePath($departmentSlug, $programSlug, $majorSlug)
    {
        return "content/program-sections/{$departmentSlug}/{$programSlug}/{$majorSlug}.json";
    }

    /**
     * Flatten programs by type into a single array
     */
    protected function flattenPrograms($programsByType)
    {
        $programs = [];

        foreach ($programsByType as $type) {
            foreach ($type['programs'] ?? [] as $program) {
                // Parse slug to get program and major slugs
                $slug = $program['slug'] ?? '';
                $parts = explode('/', trim($slug, '/'));

                if (count($parts) >= 3) {
                    $programs[] = [
                        'program_type' => $type['programTypeName'] ?? 'Unknown',
                        'program_name' => $program['programName'] ?? '',
                        'major_name' => $program['majorName'] ?? '',
                        'program_slug' => $parts[1] ?? '',
                        'major_slug' => $parts[2] ?? '',
                        'duration' => $program['courseDuration'] ?? '',
                        'fees' => $program['courseFees'] ?? 0,
                    ];
                }
            }
        }

        return $programs;
    }

    /**
     * Get available section types
     */
    protected function getAvailableSectionTypes()
    {
        // Program-specific sections
        $programSections = [
            'program-hero' => [
                'name' => 'Hero Section',
                'description' => 'Main hero banner with program title, stats, and CTA buttons',
                'icon' => 'fas fa-image',
                'category' => 'program'
            ],
            'program-tabs' => [
                'name' => 'Tab Navigation',
                'description' => 'Navigation tabs for different content sections',
                'icon' => 'fas fa-folder',
                'category' => 'program'
            ],
            'program-overview' => [
                'name' => 'Program Overview',
                'description' => 'Program description and key highlights',
                'icon' => 'fas fa-info-circle',
                'category' => 'program'
            ],
            'program-curriculum' => [
                'name' => 'Curriculum',
                'description' => 'Course curriculum organized by modules',
                'icon' => 'fas fa-book',
                'category' => 'program'
            ],
            'program-tuition' => [
                'name' => 'Tuition & Fees',
                'description' => 'Tuition breakdown and financial aid info',
                'icon' => 'fas fa-dollar-sign',
                'category' => 'program'
            ],
            'program-admissions' => [
                'name' => 'Admissions',
                'description' => 'Eligibility requirements and application process',
                'icon' => 'fas fa-clipboard-check',
                'category' => 'program'
            ],
            'program-sidebar' => [
                'name' => 'Sidebar',
                'description' => 'Quick apply, contact, and share cards',
                'icon' => 'fas fa-columns',
                'category' => 'program'
            ],
        ];

        // Page Builder sections (reusable templates)
        $pageBuilderSections = [
            'hero-standard' => [
                'name' => 'Hero Standard',
                'description' => 'Standard hero section with background image',
                'icon' => 'fas fa-heading',
                'category' => 'page-builder'
            ],
            'hero-v1' => [
                'name' => 'Hero V1',
                'description' => 'Hero variant with different layout',
                'icon' => 'fas fa-heading',
                'category' => 'page-builder'
            ],
            'hero-v2' => [
                'name' => 'Hero V2',
                'description' => 'Hero variant with slider support',
                'icon' => 'fas fa-heading',
                'category' => 'page-builder'
            ],
            'hero-slider' => [
                'name' => 'Hero Slider',
                'description' => 'Full-width image slider',
                'icon' => 'fas fa-images',
                'category' => 'page-builder'
            ],
            'about-standard' => [
                'name' => 'About Standard',
                'description' => 'Standard about section with text and image',
                'icon' => 'fas fa-info',
                'category' => 'page-builder'
            ],
            'about-v1' => [
                'name' => 'About V1',
                'description' => 'About variant with different layout',
                'icon' => 'fas fa-info',
                'category' => 'page-builder'
            ],
            'about-v2' => [
                'name' => 'About V2',
                'description' => 'About variant with features list',
                'icon' => 'fas fa-info',
                'category' => 'page-builder'
            ],
            'features-grid' => [
                'name' => 'Features Grid',
                'description' => 'Grid layout for features with icons',
                'icon' => 'fas fa-th',
                'category' => 'page-builder'
            ],
            'features-grid-v1' => [
                'name' => 'Features Grid V1',
                'description' => 'Features grid variant',
                'icon' => 'fas fa-th',
                'category' => 'page-builder'
            ],
            'cta-standard' => [
                'name' => 'CTA Standard',
                'description' => 'Call-to-action section',
                'icon' => 'fas fa-bullhorn',
                'category' => 'page-builder'
            ],
            'cta-v1' => [
                'name' => 'CTA V1',
                'description' => 'CTA variant with background',
                'icon' => 'fas fa-bullhorn',
                'category' => 'page-builder'
            ],
            'testimonial-slider' => [
                'name' => 'Testimonial Slider',
                'description' => 'Testimonials carousel/slider',
                'icon' => 'fas fa-quote-left',
                'category' => 'page-builder'
            ],
            'testimonial-v1' => [
                'name' => 'Testimonial V1',
                'description' => 'Testimonial variant',
                'icon' => 'fas fa-quote-left',
                'category' => 'page-builder'
            ],
            'testimonial-v2' => [
                'name' => 'Testimonial V2',
                'description' => 'Testimonial grid layout',
                'icon' => 'fas fa-quote-left',
                'category' => 'page-builder'
            ],
            'team-grid' => [
                'name' => 'Team Grid',
                'description' => 'Team members grid layout',
                'icon' => 'fas fa-users',
                'category' => 'page-builder'
            ],
            'faq-accordion' => [
                'name' => 'FAQ Accordion',
                'description' => 'Frequently asked questions with accordion',
                'icon' => 'fas fa-question-circle',
                'category' => 'page-builder'
            ],
            'contact-form' => [
                'name' => 'Contact Form',
                'description' => 'Contact form section',
                'icon' => 'fas fa-envelope',
                'category' => 'page-builder'
            ],
            'gallery-grid' => [
                'name' => 'Gallery Grid',
                'description' => 'Image gallery in grid layout',
                'icon' => 'fas fa-images',
                'category' => 'page-builder'
            ],
            'stats-counter' => [
                'name' => 'Stats Counter',
                'description' => 'Animated statistics counters',
                'icon' => 'fas fa-chart-bar',
                'category' => 'page-builder'
            ],
            'text-block' => [
                'name' => 'Text Block',
                'description' => 'Rich text content block',
                'icon' => 'fas fa-align-left',
                'category' => 'page-builder'
            ],
            'image-text' => [
                'name' => 'Image & Text',
                'description' => 'Image with text side by side',
                'icon' => 'fas fa-columns',
                'category' => 'page-builder'
            ],
            'video-v1' => [
                'name' => 'Video Section',
                'description' => 'Video embed with optional overlay',
                'icon' => 'fas fa-video',
                'category' => 'page-builder'
            ],
            'blog-v1' => [
                'name' => 'Blog Posts',
                'description' => 'Recent blog posts grid',
                'icon' => 'fas fa-newspaper',
                'category' => 'page-builder'
            ],
            'brand-logos' => [
                'name' => 'Brand Logos',
                'description' => 'Partner/brand logos section',
                'icon' => 'fas fa-handshake',
                'category' => 'page-builder'
            ],
            'newsletter-cta' => [
                'name' => 'Newsletter CTA',
                'description' => 'Newsletter subscription form',
                'icon' => 'fas fa-paper-plane',
                'category' => 'page-builder'
            ],
            'pricing-table' => [
                'name' => 'Pricing Table',
                'description' => 'Pricing plans comparison table',
                'icon' => 'fas fa-tags',
                'category' => 'page-builder'
            ],
            'timeline' => [
                'name' => 'Timeline',
                'description' => 'Vertical timeline layout',
                'icon' => 'fas fa-stream',
                'category' => 'page-builder'
            ],
            'divider' => [
                'name' => 'Divider',
                'description' => 'Visual divider/separator',
                'icon' => 'fas fa-minus',
                'category' => 'page-builder'
            ],
            'spacer' => [
                'name' => 'Spacer',
                'description' => 'Empty space for layout',
                'icon' => 'fas fa-arrows-alt-v',
                'category' => 'page-builder'
            ],
            'department-listing' => [
                'name' => 'Department Listing',
                'description' => 'List of departments/schools',
                'icon' => 'fas fa-university',
                'category' => 'page-builder'
            ],
            'programs-listing' => [
                'name' => 'Programs Listing',
                'description' => 'List of academic programs',
                'icon' => 'fas fa-graduation-cap',
                'category' => 'page-builder'
            ],
            'featured-programs' => [
                'name' => 'Featured Programs',
                'description' => 'Highlighted programs showcase',
                'icon' => 'fas fa-star',
                'category' => 'page-builder'
            ],
            'campus-v1' => [
                'name' => 'Campus Section',
                'description' => 'Campus/location showcase',
                'icon' => 'fas fa-building',
                'category' => 'page-builder'
            ],
        ];

        return array_merge($programSections, $pageBuilderSections);
    }
}
