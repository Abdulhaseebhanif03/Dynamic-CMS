<?php

namespace App\Services;

use App\Models\PageSection;
use App\Models\ComponentLibrary;
use Illuminate\Support\Facades\View;

class PageBuilderService
{
    /**
     * Load all sections for a given page
     *
     * @param string $pageSlug
     * @param array $context Additional context variables for rendering
     * @return array
     */
    public function loadPageSections(string $pageSlug, array $context = []): array
    {
        $sections = PageSection::with(['component', 'style'])
            ->where('page_slug', $pageSlug)
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        $renderedSections = [];

        foreach ($sections as $section) {
            $renderedSections[] = $this->prepareSection($section, $context);
        }

        return $renderedSections;
    }

    /**
     * Prepare a section for rendering
     *
     * @param PageSection $section
     * @param array $context
     * @return array
     */
    protected function prepareSection(PageSection $section, array $context = []): array
    {
        $component = $section->component;

        // Merge default settings with section settings and content
        $settings = array_merge(
            $component->default_settings ?? [],
            $section->settings ?? [],
            $section->content ?? []
        );

        // Replace variables in settings
        $settings = $this->replaceVariables($settings, $context);

        return [
            'component_path' => $component->component_path,
            'settings' => $settings,
            'style' => $section->style ? $this->prepareStyles($section->style) : null,
            'section_id' => $section->section_id ?? 'section-' . $section->id,
        ];
    }

    /**
     * Replace variables in settings
     *
     * @param array $settings
     * @param array $context
     * @return array
     */
    protected function replaceVariables(array $settings, array $context = []): array
    {
        $globals = app('site_globals') ?? [];

        // Build replacement map
        $replacements = [
            '{brand_name}' => $globals['brand_name'] ?? config('app.name'),
            '{site_name}' => $globals['brand_name'] ?? config('app.name'),
            '{department_slug}' => $context['department_slug'] ?? '',
            '{department_name}' => $context['department_name'] ?? '',
            '{program_slug}' => $context['program_slug'] ?? '',
        ];

        return $this->recursiveReplace($settings, $replacements);
    }

    /**
     * Recursively replace variables in array
     *
     * @param mixed $data
     * @param array $replacements
     * @return mixed
     */
    protected function recursiveReplace($data, array $replacements)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->recursiveReplace($value, $replacements);
            }
            return $data;
        }

        if (is_string($data)) {
            return str_replace(array_keys($replacements), array_values($replacements), $data);
        }

        return $data;
    }

    /**
     * Prepare styles for rendering
     *
     * @param \App\Models\SectionStyle $style
     * @return array
     */
    protected function prepareStyles($style): array
    {
        $css = [];

        // Colors
        if (!empty($style->colors)) {
            if (isset($style->colors['background'])) {
                $css['background-color'] = $style->colors['background'];
            }
            if (isset($style->colors['text'])) {
                $css['color'] = $style->colors['text'];
            }
        }

        // Spacing
        if (!empty($style->spacing)) {
            if (isset($style->spacing['padding_top'])) {
                $css['padding-top'] = $style->spacing['padding_top'];
            }
            if (isset($style->spacing['padding_bottom'])) {
                $css['padding-bottom'] = $style->spacing['padding_bottom'];
            }
            if (isset($style->spacing['margin_top'])) {
                $css['margin-top'] = $style->spacing['margin_top'];
            }
            if (isset($style->spacing['margin_bottom'])) {
                $css['margin-bottom'] = $style->spacing['margin_bottom'];
            }
        }

        // Background image
        if ($style->background_type === 'image' && !empty($style->background_image)) {
            $css['background-image'] = "url('{$style->background_image}')";
            $css['background-size'] = 'cover';
            $css['background-position'] = 'center';
        }

        return [
            'css' => $css,
            'colors' => $style->colors,
            'fonts' => $style->fonts,
            'spacing' => $style->spacing,
            'layout' => $style->layout,
            'custom_css' => $style->custom_css,
        ];
    }

    /**
     * Render a section to HTML
     *
     * @param array $section
     * @return string
     */
    public function renderSection(array $section): string
    {
        try {
            $styles = '';
            if (!empty($section['style']['css'])) {
                $styleArray = [];
                foreach ($section['style']['css'] as $property => $value) {
                    $styleArray[] = "$property: $value";
                }
                $styles = 'style="' . implode('; ', $styleArray) . '"';
            }

            $html = '<div class="dynamic-section" id="' . $section['section_id'] . '" ' . $styles . '>';
            $html .= View::make($section['component_path'], $section['settings'])->render();
            $html .= '</div>';

            return $html;
        } catch (\Exception $e) {
            \Log::error('Error rendering section: ' . $e->getMessage(), [
                'component_path' => $section['component_path'],
                'section_id' => $section['section_id']
            ]);

            return '<!-- Section rendering failed: ' . $section['component_path'] . ' -->';
        }
    }

    /**
     * Render all sections for a page
     *
     * @param string $pageSlug
     * @param array $context
     * @return string
     */
    public function renderPage(string $pageSlug, array $context = []): string
    {
        $sections = $this->loadPageSections($pageSlug, $context);

        $html = '';
        foreach ($sections as $section) {
            $html .= $this->renderSection($section);
        }

        return $html;
    }

    /**
     * Check if a page has any sections
     *
     * @param string $pageSlug
     * @return bool
     */
    public function hasPageSections(string $pageSlug): bool
    {
        return PageSection::where('page_slug', $pageSlug)
            ->where('is_visible', true)
            ->exists();
    }

    /**
     * Get available components from library
     *
     * @param string|null $category
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAvailableComponents(?string $category = null)
    {
        $query = ComponentLibrary::where('is_active', true)
            ->orderBy('sort_order');

        if ($category) {
            $query->where('category', $category);
        }

        return $query->get();
    }

    /**
     * Add a component to a page
     *
     * @param string $pageSlug
     * @param int $componentId
     * @param array $content
     * @param array $settings
     * @param int|null $sortOrder
     * @return PageSection
     */
    public function addComponentToPage(
        string $pageSlug,
        int $componentId,
        array $content = [],
        array $settings = [],
        ?int $sortOrder = null
    ): PageSection {
        if ($sortOrder === null) {
            $sortOrder = PageSection::where('page_slug', $pageSlug)->max('sort_order') + 1;
        }

        return PageSection::create([
            'page_slug' => $pageSlug,
            'component_id' => $componentId,
            'content' => $content,
            'settings' => $settings,
            'sort_order' => $sortOrder,
            'is_visible' => true,
            'section_id' => 'section-' . uniqid(),
        ]);
    }

    /**
     * Remove a section from a page
     *
     * @param int $sectionId
     * @return bool
     */
    public function removeSection(int $sectionId): bool
    {
        $section = PageSection::find($sectionId);
        if ($section) {
            return $section->delete();
        }
        return false;
    }

    /**
     * Reorder sections on a page
     *
     * @param array $sectionIds Array of section IDs in desired order
     * @return bool
     */
    public function reorderSections(array $sectionIds): bool
    {
        foreach ($sectionIds as $index => $sectionId) {
            PageSection::where('id', $sectionId)->update(['sort_order' => $index]);
        }
        return true;
    }
}