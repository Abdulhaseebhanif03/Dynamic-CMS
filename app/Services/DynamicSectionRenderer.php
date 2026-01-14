<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

/**
 * Dynamic Section Renderer
 *
 * Renders theme sections dynamically from JSON templates without requiring
 * pre-created blade files. This enables true no-code theme imports.
 *
 * Theme developers define sections with:
 * 1. HTML template with placeholders like {{variable_name}}
 * 2. CSS styles
 * 3. JavaScript (optional)
 * 4. Default data
 *
 * The renderer parses these and outputs complete HTML.
 */
class DynamicSectionRenderer
{
    protected string $themeSlug;
    protected array $themeConfig;
    protected array $sectionTemplates = [];

    public function __construct(string $themeSlug)
    {
        $this->themeSlug = $themeSlug;
        $this->loadThemeConfig();
        $this->loadSectionTemplates();
    }

    /**
     * Load theme configuration
     */
    protected function loadThemeConfig(): void
    {
        $configPath = "themes/{$this->themeSlug}/theme.json";

        if (Storage::exists($configPath)) {
            $this->themeConfig = json_decode(Storage::get($configPath), true) ?? [];
        } else {
            // Try content/themes location
            $configPath = "content/themes/{$this->themeSlug}/theme.json";
            $this->themeConfig = Storage::exists($configPath)
                ? json_decode(Storage::get($configPath), true) ?? []
                : [];
        }
    }

    /**
     * Load all section templates from theme package
     */
    protected function loadSectionTemplates(): void
    {
        // Check for sections.json in theme package
        $sectionsPath = "themes/{$this->themeSlug}/sections.json";

        if (!Storage::exists($sectionsPath)) {
            $sectionsPath = "content/themes/{$this->themeSlug}/sections.json";
        }

        if (Storage::exists($sectionsPath)) {
            $this->sectionTemplates = json_decode(Storage::get($sectionsPath), true) ?? [];
        }
    }

    /**
     * Render a single section
     *
     * @param string $sectionType The section type (e.g., 'hero', 'features')
     * @param array $data Section data from page configuration
     * @return string Rendered HTML
     */
    public function renderSection(string $sectionType, array $data = []): string
    {
        // Get section template
        $template = $this->sectionTemplates[$sectionType] ?? null;

        if (!$template) {
            // Try loading from individual section file
            $template = $this->loadIndividualSectionTemplate($sectionType);
        }

        if (!$template) {
            return $this->renderPlaceholder($sectionType);
        }

        // Merge default data with provided data
        $mergedData = array_merge($template['defaults'] ?? [], $data);

        // Render the section
        $html = $this->parseTemplate($template['html'] ?? '', $mergedData);
        $css = $template['css'] ?? '';
        $js = $template['js'] ?? '';

        // Combine into complete section
        $output = '';

        if ($css) {
            $output .= "<style>{$css}</style>\n";
        }

        $output .= $html;

        if ($js) {
            $output .= "\n<script>{$js}</script>";
        }

        return $output;
    }

    /**
     * Load individual section template from file
     */
    protected function loadIndividualSectionTemplate(string $sectionType): ?array
    {
        $paths = [
            "themes/{$this->themeSlug}/sections/{$sectionType}.json",
            "content/themes/{$this->themeSlug}/sections/{$sectionType}.json",
        ];

        foreach ($paths as $path) {
            if (Storage::exists($path)) {
                return json_decode(Storage::get($path), true);
            }
        }

        return null;
    }

    /**
     * Parse template with data
     * Supports:
     * - {{variable}} - Simple replacement
     * - {{variable|default:value}} - With default
     * - {{#if variable}}...{{/if}} - Conditionals
     * - {{#each items}}...{{/each}} - Loops
     * - {{#include partial_name}} - Include other templates
     */
    protected function parseTemplate(string $template, array $data): string
    {
        // Process includes first
        $template = $this->processIncludes($template, $data);

        // Process loops
        $template = $this->processLoops($template, $data);

        // Process conditionals
        $template = $this->processConditionals($template, $data);

        // Process simple variables
        $template = $this->processVariables($template, $data);

        return $template;
    }

    /**
     * Process {{#include partial_name}} directives
     */
    protected function processIncludes(string $template, array $data): string
    {
        return preg_replace_callback(
            '/\{\{#include\s+([a-zA-Z0-9_-]+)\}\}/',
            function ($matches) use ($data) {
                $partialName = $matches[1];
                $partialTemplate = $this->sectionTemplates[$partialName]['html'] ?? '';
                return $this->parseTemplate($partialTemplate, $data);
            },
            $template
        );
    }

    /**
     * Process {{#each items}}...{{/each}} loops
     */
    protected function processLoops(string $template, array $data): string
    {
        return preg_replace_callback(
            '/\{\{#each\s+([a-zA-Z0-9_.]+)\}\}(.*?)\{\{\/each\}\}/s',
            function ($matches) use ($data) {
                $arrayKey = $matches[1];
                $loopContent = $matches[2];
                $items = $this->getNestedValue($data, $arrayKey);

                if (!is_array($items)) {
                    return '';
                }

                $output = '';
                foreach ($items as $index => $item) {
                    $itemData = is_array($item) ? $item : ['value' => $item];
                    $itemData['@index'] = $index;
                    $itemData['@first'] = $index === 0;
                    $itemData['@last'] = $index === count($items) - 1;

                    // Merge parent data for nested access
                    $mergedData = array_merge($data, $itemData);
                    $output .= $this->parseTemplate($loopContent, $mergedData);
                }

                return $output;
            },
            $template
        );
    }

    /**
     * Process {{#if variable}}...{{/if}} and {{#if variable}}...{{else}}...{{/if}}
     */
    protected function processConditionals(string $template, array $data): string
    {
        // Process if-else
        $template = preg_replace_callback(
            '/\{\{#if\s+([a-zA-Z0-9_.]+)\}\}(.*?)\{\{else\}\}(.*?)\{\{\/if\}\}/s',
            function ($matches) use ($data) {
                $condition = $matches[1];
                $trueContent = $matches[2];
                $falseContent = $matches[3];

                $value = $this->getNestedValue($data, $condition);
                return $this->parseTemplate($value ? $trueContent : $falseContent, $data);
            },
            $template
        );

        // Process simple if
        $template = preg_replace_callback(
            '/\{\{#if\s+([a-zA-Z0-9_.]+)\}\}(.*?)\{\{\/if\}\}/s',
            function ($matches) use ($data) {
                $condition = $matches[1];
                $content = $matches[2];

                $value = $this->getNestedValue($data, $condition);
                return $value ? $this->parseTemplate($content, $data) : '';
            },
            $template
        );

        // Process unless (inverse if)
        $template = preg_replace_callback(
            '/\{\{#unless\s+([a-zA-Z0-9_.]+)\}\}(.*?)\{\{\/unless\}\}/s',
            function ($matches) use ($data) {
                $condition = $matches[1];
                $content = $matches[2];

                $value = $this->getNestedValue($data, $condition);
                return !$value ? $this->parseTemplate($content, $data) : '';
            },
            $template
        );

        return $template;
    }

    /**
     * Process simple {{variable}} and {{variable|default:value}} placeholders
     */
    protected function processVariables(string $template, array $data): string
    {
        // Process variables with defaults: {{variable|default:value}}
        $template = preg_replace_callback(
            '/\{\{([a-zA-Z0-9_.]+)\|default:([^}]+)\}\}/',
            function ($matches) use ($data) {
                $key = $matches[1];
                $default = $matches[2];
                $value = $this->getNestedValue($data, $key);
                return $value !== null && $value !== '' ? e($value) : $default;
            },
            $template
        );

        // Process raw output (no escaping): {{{variable}}}
        $template = preg_replace_callback(
            '/\{\{\{([a-zA-Z0-9_.]+)\}\}\}/',
            function ($matches) use ($data) {
                $key = $matches[1];
                return $this->getNestedValue($data, $key) ?? '';
            },
            $template
        );

        // Process simple variables: {{variable}}
        $template = preg_replace_callback(
            '/\{\{([a-zA-Z0-9_.]+)\}\}/',
            function ($matches) use ($data) {
                $key = $matches[1];
                $value = $this->getNestedValue($data, $key);
                return $value !== null ? e($value) : '';
            },
            $template
        );

        return $template;
    }

    /**
     * Get nested value from array using dot notation
     */
    protected function getNestedValue(array $data, string $key)
    {
        $keys = explode('.', $key);
        $value = $data;

        foreach ($keys as $k) {
            if (is_array($value) && isset($value[$k])) {
                $value = $value[$k];
            } else {
                return null;
            }
        }

        return $value;
    }

    /**
     * Render placeholder for missing section
     */
    protected function renderPlaceholder(string $sectionType): string
    {
        if (!config('app.debug')) {
            return '';
        }

        return <<<HTML
        <div class="section-placeholder" style="padding: 40px; background: #f8fafc; border: 2px dashed #cbd5e1; text-align: center; margin: 20px 0;">
            <h4 style="color: #64748b; margin-bottom: 10px;">Section: {$sectionType}</h4>
            <p style="color: #94a3b8;">Template not found for this section type.</p>
        </div>
        HTML;
    }

    /**
     * Render all sections for a page
     *
     * @param array $sections Array of section configurations
     * @return string Complete rendered HTML
     */
    public function renderAllSections(array $sections): string
    {
        // Sort by order
        usort($sections, fn($a, $b) => ($a['order'] ?? 0) - ($b['order'] ?? 0));

        $output = '';
        foreach ($sections as $section) {
            $type = $section['type'] ?? '';
            $data = $section['data'] ?? [];

            if ($type) {
                $output .= $this->renderSection($type, $data);
            }
        }

        return $output;
    }

    /**
     * Get theme assets (colors, fonts, etc.)
     */
    public function getThemeAssets(): array
    {
        $assetsPath = "themes/{$this->themeSlug}/assets.json";

        if (!Storage::exists($assetsPath)) {
            $assetsPath = "content/themes/{$this->themeSlug}/assets.json";
        }

        if (Storage::exists($assetsPath)) {
            return json_decode(Storage::get($assetsPath), true) ?? [];
        }

        return [];
    }

    /**
     * Generate CSS variables from theme assets
     */
    public function generateCssVariables(): string
    {
        $assets = $this->getThemeAssets();
        $css = ":root {\n";

        // Colors
        if (!empty($assets['colors'])) {
            foreach ($assets['colors'] as $name => $value) {
                $css .= "    --{$name}-color: {$value};\n";
            }
        }

        // Fonts
        if (!empty($assets['fonts'])) {
            foreach ($assets['fonts'] as $name => $value) {
                $css .= "    --font-{$name}: {$value};\n";
            }
        }

        $css .= "}\n";

        return $css;
    }
}
