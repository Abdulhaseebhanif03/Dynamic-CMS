<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DepartmentSectionController extends Controller
{
    protected string $sectionsPath = 'content/departments/department-sections.json';

    /**
     * Display the department sections editor
     */
    public function index()
    {
        $sectionsData = $this->loadSections();
        $globalColors = $this->loadGlobalColors();
        $globalFonts = $this->loadGlobalFonts();

        return view('admin.department-sections.index', [
            'sections' => $sectionsData['sections'] ?? [],
            'meta' => $sectionsData['meta'] ?? [],
            'globalColors' => $globalColors,
            'globalFonts' => $globalFonts,
            'page_title' => 'Department Sections Editor',
            'sectionTypes' => $this->getAvailableSectionTypes()
        ]);
    }

    /**
     * Update a specific section
     */
    public function updateSection(Request $request, string $sectionId)
    {
        $validated = $request->validate([
            'data' => 'sometimes|array',
            'styles' => 'sometimes|array',
            'visible' => 'sometimes|boolean',
            'mapping' => 'sometimes|array'
        ]);

        $sectionsData = $this->loadSections();
        $sections = $sectionsData['sections'] ?? [];

        $updated = false;
        foreach ($sections as &$section) {
            if ($section['id'] === $sectionId) {
                if (isset($validated['data'])) {
                    $section['data'] = array_merge($section['data'] ?? [], $validated['data']);
                }
                if (isset($validated['styles'])) {
                    $section['styles'] = array_merge($section['styles'] ?? [], $validated['styles']);
                }
                if (isset($validated['visible'])) {
                    $section['visible'] = $validated['visible'];
                }
                if (isset($validated['mapping'])) {
                    $section['mapping'] = array_merge($section['mapping'] ?? [], $validated['mapping']);
                }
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

        $sectionsData['sections'] = $sections;
        $sectionsData['meta']['last_updated'] = now()->toIso8601String();

        $this->saveSections($sectionsData);

        return response()->json([
            'success' => true,
            'message' => 'Section updated successfully'
        ]);
    }

    /**
     * Toggle section visibility
     */
    public function toggleVisibility(Request $request, string $sectionId)
    {
        $validated = $request->validate([
            'visible' => 'required|boolean'
        ]);

        $sectionsData = $this->loadSections();
        $sections = $sectionsData['sections'] ?? [];

        foreach ($sections as &$section) {
            if ($section['id'] === $sectionId) {
                $section['visible'] = $validated['visible'];
                break;
            }
        }

        $sectionsData['sections'] = $sections;
        $sectionsData['meta']['last_updated'] = now()->toIso8601String();

        $this->saveSections($sectionsData);

        return response()->json([
            'success' => true,
            'message' => 'Visibility updated successfully'
        ]);
    }

    /**
     * Reorder sections
     */
    public function reorderSections(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'required|string'
        ]);

        $sectionsData = $this->loadSections();
        $sections = $sectionsData['sections'] ?? [];

        $reordered = [];
        $orderIndex = 1;

        foreach ($validated['order'] as $sectionId) {
            foreach ($sections as $section) {
                if ($section['id'] === $sectionId) {
                    $section['order'] = $orderIndex++;
                    $reordered[] = $section;
                    break;
                }
            }
        }

        $sectionsData['sections'] = $reordered;
        $sectionsData['meta']['last_updated'] = now()->toIso8601String();

        $this->saveSections($sectionsData);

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
        $validated = $request->validate([
            'type' => 'required|string',
            'title' => 'sometimes|string'
        ]);

        $sectionsData = $this->loadSections();
        $sections = $sectionsData['sections'] ?? [];

        $sectionTypes = $this->getAvailableSectionTypes();
        $typeConfig = $sectionTypes[$validated['type']] ?? null;

        if (!$typeConfig) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid section type'
            ], 400);
        }

        $newSection = [
            'id' => Str::slug($validated['type']) . '-' . Str::random(8),
            'type' => $validated['type'],
            'visible' => true,
            'order' => count($sections) + 1,
            'data' => $typeConfig['default_data'] ?? [],
            'mapping' => $typeConfig['default_mapping'] ?? [],
            'styles' => $typeConfig['default_styles'] ?? [
                'background_color' => '#ffffff',
                'text_color' => null,
                'padding_top' => '80',
                'padding_bottom' => '80'
            ]
        ];

        $sections[] = $newSection;
        $sectionsData['sections'] = $sections;
        $sectionsData['meta']['last_updated'] = now()->toIso8601String();

        $this->saveSections($sectionsData);

        return response()->json([
            'success' => true,
            'message' => 'Section added successfully',
            'section' => $newSection
        ]);
    }

    /**
     * Delete a section
     */
    public function deleteSection(string $sectionId)
    {
        $sectionsData = $this->loadSections();
        $sections = $sectionsData['sections'] ?? [];

        $sections = array_values(array_filter($sections, function($section) use ($sectionId) {
            return $section['id'] !== $sectionId;
        }));

        // Reorder remaining sections
        foreach ($sections as $index => &$section) {
            $section['order'] = $index + 1;
        }

        $sectionsData['sections'] = $sections;
        $sectionsData['meta']['last_updated'] = now()->toIso8601String();

        $this->saveSections($sectionsData);

        return response()->json([
            'success' => true,
            'message' => 'Section deleted successfully'
        ]);
    }

    /**
     * Get section editor form
     */
    public function getSectionEditor(string $sectionId)
    {
        $sectionsData = $this->loadSections();
        $sections = $sectionsData['sections'] ?? [];

        $section = null;
        foreach ($sections as $s) {
            if ($s['id'] === $sectionId) {
                $section = $s;
                break;
            }
        }

        if (!$section) {
            return response()->json([
                'success' => false,
                'message' => 'Section not found'
            ], 404);
        }

        $globalColors = $this->loadGlobalColors();

        return view('admin.department-sections.partials.section-editor', [
            'section' => $section,
            'globalColors' => $globalColors
        ]);
    }

    /**
     * Update section stats (for stats section)
     */
    public function updateStats(Request $request, string $sectionId)
    {
        $validated = $request->validate([
            'stats' => 'required|array',
            'stats.*.value' => 'required|string',
            'stats.*.label' => 'required|string',
            'stats.*.icon' => 'sometimes|string'
        ]);

        $sectionsData = $this->loadSections();
        $sections = $sectionsData['sections'] ?? [];

        foreach ($sections as &$section) {
            if ($section['id'] === $sectionId) {
                $section['data']['stats'] = $validated['stats'];
                break;
            }
        }

        $sectionsData['sections'] = $sections;
        $sectionsData['meta']['last_updated'] = now()->toIso8601String();

        $this->saveSections($sectionsData);

        return response()->json([
            'success' => true,
            'message' => 'Stats updated successfully'
        ]);
    }

    /**
     * Load sections from JSON file
     */
    protected function loadSections(): array
    {
        if (!Storage::exists($this->sectionsPath)) {
            return ['meta' => [], 'sections' => []];
        }

        $content = Storage::get($this->sectionsPath);
        return json_decode($content, true) ?? ['meta' => [], 'sections' => []];
    }

    /**
     * Save sections to JSON file
     */
    protected function saveSections(array $data): void
    {
        Storage::put($this->sectionsPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Load global colors
     */
    protected function loadGlobalColors(): array
    {
        $path = 'content/global-json/global-colors.json';
        if (!Storage::exists($path)) {
            return [];
        }
        return json_decode(Storage::get($path), true) ?? [];
    }

    /**
     * Load global fonts
     */
    protected function loadGlobalFonts(): array
    {
        $path = 'content/global-json/global-fonts.json';
        if (!Storage::exists($path)) {
            return [];
        }
        return json_decode(Storage::get($path), true) ?? [];
    }

    /**
     * Get available section types with their default configurations
     */
    protected function getAvailableSectionTypes(): array
    {
        return [
            'department-hero' => [
                'name' => 'Hero Section',
                'description' => 'Page header with title, description and CTA buttons',
                'icon' => 'fas fa-image',
                'default_data' => [
                    'background_image' => 'assets/img/others/page_heading_bg.jpg',
                    'show_shapes' => true,
                    'show_breadcrumb' => true,
                    'cta_buttons' => []
                ],
                'default_mapping' => [
                    'title' => 'h1',
                    'description' => 'h1_description'
                ],
                'default_styles' => [
                    'background_color' => null,
                    'text_color' => '#ffffff',
                    'padding_top' => '120',
                    'padding_bottom' => '120'
                ]
            ],
            'department-about' => [
                'name' => 'About Section',
                'description' => 'About section with images and description',
                'icon' => 'fas fa-info-circle',
                'default_data' => [
                    'subtitle' => 'About The College',
                    'image' => 'assets/img/home_1/about_img_1.jpg',
                    'show_video' => false
                ],
                'default_mapping' => [
                    'title' => 'h2',
                    'description' => 'h2_description'
                ],
                'default_styles' => [
                    'background_color' => '#ffffff',
                    'padding_top' => '100',
                    'padding_bottom' => '100'
                ]
            ],
            'department-features' => [
                'name' => 'Features Section',
                'description' => 'Feature cards with icons from H4-H6 data',
                'icon' => 'fas fa-th-large',
                'default_data' => [
                    'subtitle' => 'Why Choose Us',
                    'layout' => 'grid',
                    'columns' => 3
                ],
                'default_mapping' => [
                    'title' => 'h3',
                    'description' => 'h3_description'
                ],
                'default_styles' => [
                    'background_color' => '#f8f9fa',
                    'padding_top' => '100',
                    'padding_bottom' => '100'
                ]
            ],
            'department-programs' => [
                'name' => 'Programs Section',
                'description' => 'Display programs from API',
                'icon' => 'fas fa-graduation-cap',
                'default_data' => [
                    'subtitle' => 'Our Programs',
                    'title' => 'Featured Programs',
                    'layout' => 'carousel',
                    'items_per_row' => 3
                ],
                'default_mapping' => [
                    'programs' => 'api_programs'
                ],
                'default_styles' => [
                    'background_color' => '#ffffff',
                    'padding_top' => '100',
                    'padding_bottom' => '100'
                ]
            ],
            'department-stats' => [
                'name' => 'Stats Counter',
                'description' => 'Statistics with counters',
                'icon' => 'fas fa-chart-bar',
                'default_data' => [
                    'title' => 'Our Achievements',
                    'layout' => 'horizontal',
                    'stats' => [
                        ['value' => '15+', 'label' => 'Years', 'icon' => 'fas fa-award'],
                        ['value' => '95%', 'label' => 'Success', 'icon' => 'fas fa-check'],
                        ['value' => '50+', 'label' => 'Partners', 'icon' => 'fas fa-handshake'],
                        ['value' => '10K+', 'label' => 'Alumni', 'icon' => 'fas fa-users']
                    ]
                ],
                'default_mapping' => [],
                'default_styles' => [
                    'background_color' => null,
                    'text_color' => '#ffffff',
                    'padding_top' => '80',
                    'padding_bottom' => '80'
                ]
            ],
            'department-cta' => [
                'name' => 'Call to Action',
                'description' => 'CTA section with buttons',
                'icon' => 'fas fa-bullhorn',
                'default_data' => [
                    'title' => 'Ready to Start?',
                    'description' => 'Take the first step towards your future.',
                    'buttons' => [
                        ['label' => 'Apply Now', 'url' => '/students-registrations', 'style' => 'primary']
                    ]
                ],
                'default_mapping' => [],
                'default_styles' => [
                    'text_color' => '#ffffff',
                    'padding_top' => '100',
                    'padding_bottom' => '100'
                ]
            ],
            'department-testimonials' => [
                'name' => 'Testimonials',
                'description' => 'Student testimonials carousel',
                'icon' => 'fas fa-quote-right',
                'default_data' => [
                    'title' => 'What Our Students Say',
                    'subtitle' => 'Testimonials',
                    'testimonials' => []
                ],
                'default_mapping' => [],
                'default_styles' => [
                    'background_color' => '#f8f9fa',
                    'padding_top' => '100',
                    'padding_bottom' => '100'
                ]
            ],
            'department-gallery' => [
                'name' => 'Image Gallery',
                'description' => 'Photo gallery grid',
                'icon' => 'fas fa-images',
                'default_data' => [
                    'title' => 'Campus Gallery',
                    'layout' => 'grid',
                    'columns' => 4,
                    'images' => []
                ],
                'default_mapping' => [],
                'default_styles' => [
                    'background_color' => '#ffffff',
                    'padding_top' => '100',
                    'padding_bottom' => '100'
                ]
            ]
        ];
    }
}
