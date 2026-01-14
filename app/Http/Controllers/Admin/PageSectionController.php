<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Models\ComponentLibrary;
use App\Models\SectionStyle;
use App\Services\PageBuilderService;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    protected $pageBuilderService;

    public function __construct(PageBuilderService $pageBuilderService)
    {
        $this->pageBuilderService = $pageBuilderService;
    }

    /**
     * Show page section manager for a specific page
     */
    public function index(Request $request)
    {
        $pageSlug = $request->get('page_slug', 'home');

        $sections = PageSection::with(['component', 'style'])
            ->where('page_slug', $pageSlug)
            ->orderBy('sort_order')
            ->get();

        $availableComponents = $this->pageBuilderService->getAvailableComponents();

        // Get list of unique page slugs for the dropdown
        $pageOptions = PageSection::select('page_slug')
            ->distinct()
            ->pluck('page_slug')
            ->toArray();

        // Add common pages that might not have sections yet
        $commonPages = ['home', 'about', 'contact', 'academics'];
        $pageOptions = array_unique(array_merge($pageOptions, $commonPages));
        sort($pageOptions);

        return view('admin.page-sections.index', compact('sections', 'availableComponents', 'pageSlug', 'pageOptions'));
    }

    /**
     * Add a component to a page (AJAX)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_slug' => 'required|string|max:255',
            'component_id' => 'required|exists:component_library,id',
            'content' => 'nullable|array',
            'settings' => 'nullable|array',
            'sort_order' => 'nullable|integer',
        ]);

        $section = $this->pageBuilderService->addComponentToPage(
            $validated['page_slug'],
            $validated['component_id'],
            $validated['content'] ?? [],
            $validated['settings'] ?? [],
            $validated['sort_order'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => 'Component added to page successfully',
            'section' => $section->load(['component', 'style'])
        ]);
    }

    /**
     * Show form to edit a section
     */
    public function edit(PageSection $pageSection)
    {
        $pageSection->load(['component', 'style']);

        return view('admin.page-sections.edit', compact('pageSection'));
    }

    /**
     * Update section content and settings
     */
    public function update(Request $request, PageSection $pageSection)
    {
        $validated = $request->validate([
            'content' => 'nullable|array',
            'settings' => 'nullable|array',
            'is_visible' => 'nullable|boolean',
        ]);

        if (isset($validated['content'])) {
            $pageSection->content = $validated['content'];
        }

        if (isset($validated['settings'])) {
            $pageSection->settings = $validated['settings'];
        }

        if (isset($validated['is_visible'])) {
            $pageSection->is_visible = $validated['is_visible'];
        }

        $pageSection->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Section updated successfully',
                'section' => $pageSection->load(['component', 'style'])
            ]);
        }

        return redirect()
            ->route('admin.page-sections.index', ['page_slug' => $pageSection->page_slug])
            ->with('success', 'Section updated successfully');
    }

    /**
     * Update section styling
     */
    public function updateStyle(Request $request, PageSection $pageSection)
    {
        $validated = $request->validate([
            'colors' => 'nullable|array',
            'fonts' => 'nullable|array',
            'spacing' => 'nullable|array',
            'layout' => 'nullable|array',
            'background_image' => 'nullable|string',
            'background_type' => 'nullable|in:solid,gradient,image',
            'custom_css' => 'nullable|array',
        ]);

        if (!$pageSection->style) {
            $style = new SectionStyle();
            $style->page_section_id = $pageSection->id;
        } else {
            $style = $pageSection->style;
        }

        foreach ($validated as $key => $value) {
            $style->$key = $value;
        }

        $style->save();

        return response()->json([
            'success' => true,
            'message' => 'Section style updated successfully',
            'style' => $style
        ]);
    }

    /**
     * Reorder sections (AJAX)
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'section_ids' => 'required|array',
            'section_ids.*' => 'integer|exists:page_sections,id',
        ]);

        $this->pageBuilderService->reorderSections($validated['section_ids']);

        return response()->json([
            'success' => true,
            'message' => 'Sections reordered successfully'
        ]);
    }

    /**
     * Toggle section visibility
     */
    public function toggleVisibility(PageSection $pageSection)
    {
        $pageSection->is_visible = !$pageSection->is_visible;
        $pageSection->save();

        return response()->json([
            'success' => true,
            'message' => 'Section visibility updated',
            'is_visible' => $pageSection->is_visible
        ]);
    }

    /**
     * Delete a section
     */
    public function destroy(PageSection $pageSection)
    {
        $pageSlug = $pageSection->page_slug;

        if ($this->pageBuilderService->removeSection($pageSection->id)) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Section deleted successfully'
                ]);
            }

            return redirect()
                ->route('admin.page-sections.index', ['page_slug' => $pageSlug])
                ->with('success', 'Section deleted successfully');
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete section'
        ], 500);
    }

    /**
     * Duplicate a section
     */
    public function duplicate(PageSection $pageSection)
    {
        $newSection = $pageSection->replicate();
        $newSection->section_id = 'section-' . uniqid();
        $newSection->sort_order = PageSection::where('page_slug', $pageSection->page_slug)->max('sort_order') + 1;
        $newSection->save();

        // Duplicate style if exists
        if ($pageSection->style) {
            $newStyle = $pageSection->style->replicate();
            $newStyle->page_section_id = $newSection->id;
            $newStyle->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Section duplicated successfully',
            'section' => $newSection->load(['component', 'style'])
        ]);
    }

    /**
     * Get section preview (AJAX)
     */
    public function preview(PageSection $pageSection)
    {
        $context = [
            'department_slug' => request()->get('department_slug', ''),
            'department_name' => request()->get('department_name', ''),
        ];

        $sections = $this->pageBuilderService->loadPageSections($pageSection->page_slug, $context);

        $targetSection = collect($sections)->first(function($section) use ($pageSection) {
            return $section['section_id'] === $pageSection->section_id;
        });

        if ($targetSection) {
            $html = $this->pageBuilderService->renderSection($targetSection);

            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Section not found'
        ], 404);
    }
}