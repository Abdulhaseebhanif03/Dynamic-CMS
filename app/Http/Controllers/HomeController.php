<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Services\ThemeService;

class HomeController extends BasePageController
{
    protected ThemeService $themeService;

    public function __construct()
    {
        $this->themeService = new ThemeService();
    }

    /**
     * Dynamic home page - renders based on active theme's home_version
     */
    public function index()
    {
        $theme = $this->themeService->getActiveTheme();
        $themeSlug = $theme['slug'] ?? 'default';

        // Check if this is an imported theme with custom sections
        if (!empty($theme['is_imported'])) {
            return $this->renderImportedTheme($themeSlug);
        }

        $homeVersion = $theme['home_version'] ?? 'home-v1';

        // Extract version number (e.g., "home-v4" -> "4")
        $versionNumber = str_replace('home-v', '', $homeVersion);

        // Build view and JSON paths
        $view = 'pages.homes.v' . $versionNumber;
        $jsonPath = 'content/home-v' . $versionNumber . '.json';

        return $this->buildView($view, $jsonPath);
    }

    /**
     * Check if theme is an imported theme with custom sections
     */
    protected function isImportedTheme(string $slug): bool
    {
        $themePath = storage_path("app/content/themes/{$slug}/theme.json");

        if (!file_exists($themePath)) {
            return false;
        }

        $themeData = json_decode(file_get_contents($themePath), true);

        return ($themeData['is_imported'] ?? false) === true;
    }

    /**
     * Render imported theme with dynamic sections
     *
     * Supports two rendering modes:
     * 1. Blade-based: Uses blade files in partials/themes/{slug}/ (legacy)
     * 2. JSON-based: Uses sections.json with HTML templates (fully dynamic, no-code)
     */
    protected function renderImportedTheme(string $themeSlug)
    {
        $globals = $this->loadGlobals();

        // Load sections from theme's sample-data
        $sections = $this->loadImportedThemeSections($themeSlug);

        // Load theme assets (colors, fonts, etc.)
        $assetsPath = storage_path("app/content/themes/{$themeSlug}/assets.json");
        $themeAssets = file_exists($assetsPath)
            ? json_decode(file_get_contents($assetsPath), true) ?? []
            : [];

        // Build CSS styles from assets
        $themeStyles = $this->buildThemeStyles($themeAssets);

        // Get theme data
        $themePath = storage_path("app/content/themes/{$themeSlug}/theme.json");
        $theme = file_exists($themePath)
            ? json_decode(file_get_contents($themePath), true) ?? []
            : [];

        // Check if theme uses dynamic JSON templates (no blade files needed)
        $useDynamicRenderer = $this->themeUsesDynamicTemplates($themeSlug);

        // Pre-render sections if using dynamic templates
        $renderedSections = '';
        if ($useDynamicRenderer) {
            $renderer = new \App\Services\DynamicSectionRenderer($themeSlug);
            $renderedSections = $renderer->renderAllSections($sections);
        }

        // Prepare header/footer data from globals
        $headerFooterData = [
            'header' => $globals['navigation']['header'] ?? [],
            'footer' => $globals['navigation']['footer'] ?? [],
        ];

        return view('pages.homes.imported-theme', array_merge($globals, [
            'sections' => $sections,
            'importedThemeSlug' => $themeSlug,
            'themeAssets' => $themeAssets,
            'themeStyles' => $themeStyles,
            'theme' => $theme,
            'seo' => $globals['seo'] ?? [],
            'useDynamicRenderer' => $useDynamicRenderer,
            'renderedSections' => $renderedSections,
        ], $headerFooterData));
    }

    /**
     * Check if theme uses dynamic JSON templates instead of blade files
     */
    protected function themeUsesDynamicTemplates(string $themeSlug): bool
    {
        // Check for sections.json file which indicates dynamic template mode
        $sectionsJsonPath = storage_path("app/content/themes/{$themeSlug}/sections.json");
        if (file_exists($sectionsJsonPath)) {
            return true;
        }

        // Also check themes folder
        $sectionsJsonPath = storage_path("app/themes/{$themeSlug}/sections.json");
        return file_exists($sectionsJsonPath);
    }

    /**
     * Load sections from imported theme's sample-data
     */
    protected function loadImportedThemeSections(string $themeSlug): array
    {
        // First check the content/themes location
        $homePath = storage_path("app/content/themes/{$themeSlug}/sample-data/pages/home.json");

        // If not found, check the themes location (import staging area)
        if (!file_exists($homePath)) {
            $homePath = storage_path("app/themes/{$themeSlug}/sample-data/pages/home.json");
        }

        if (!file_exists($homePath)) {
            return [];
        }

        $homeData = json_decode(file_get_contents($homePath), true);
        $sections = $homeData['sections'] ?? [];

        // Sort by order
        usort($sections, function($a, $b) {
            return ($a['order'] ?? 0) - ($b['order'] ?? 0);
        });

        return $sections;
    }

    /**
     * Build inline CSS styles from theme assets
     */
    protected function buildThemeStyles(array $assets): string
    {
        $styles = [];

        if (!empty($assets['colors'])) {
            foreach ($assets['colors'] as $name => $value) {
                $styles[] = "--{$name}-color: {$value};";
            }
        }

        if (empty($styles)) {
            return '';
        }

        return ':root { ' . implode(' ', $styles) . ' }';
    }

    protected function mapHeaderV1Menus(array $globalHeader): array
    {
        $header = [];

        // Use single unified menu variable
        $header['menu'] = $globalHeader['menu'] ?? [];

        return $header;
    }

    protected function buildView(string $view, string $jsonPath)
    {
        $globals = $this->loadGlobals();
        $content = json_decode(Storage::get($jsonPath), true) ?? [];

        $content['header'] = $content['header'] ?? [];
        $content['footer'] = $content['footer'] ?? [];

        $globalHeader = $globals['navigation']['header'] ?? [];
        $globalHeaderText = $globals['text']['header'] ?? [];
        $globalContact = $globals['text']['contact'] ?? [];

        if (str_contains($view, '.v1')) {
            $content['header'] = array_merge(
                $content['header'],
                $this->mapHeaderV1Menus($globalHeader)
            );
            // Add socials for header-v1
            if (!empty($globalContact['socials'])) {
                $content['header']['socials'] = $globalContact['socials'];
            }
        } else {
            if (!empty($globalHeader['menu'])) {
                $content['header']['menu'] = $globalHeader['menu'];
            }
        }

        if (!empty($globalHeader['category'])) {
            $content['header']['category'] = $globalHeader['category'];
        }

        if (!empty($globalHeaderText['top'])) {
            $content['header']['top'] = $globalHeaderText['top'];
        }

        // Build header contact from global contact
        if (!empty($globalContact)) {
            $content['header']['contact'] = [
                'phone' => [
                    'label' => $globalContact['labels']['phone'] ?? 'Call',
                    'value' => $globalContact['phone']['secondary'] ?? '',
                    'icon' => $globalContact['icons']['phone'] ?? ''
                ],
                'email' => [
                    'label' => $globalContact['labels']['email'] ?? 'Email',
                    'value' => $globalContact['email']['support'] ?? '',
                    'icon' => $globalContact['icons']['email'] ?? ''
                ]
            ];
        }

        // Initialize side header from global text if available
        if (!empty($globalHeaderText['side'])) {
            $content['header']['side'] = $globalHeaderText['side'];
        }

        // Always merge global contact into side header
        if (!empty($globalContact)) {
            $content['header']['side'] = $content['header']['side'] ?? [];
            $content['header']['side']['contact'] = [
                'title' => $globalContact['labels']['contact_title'] ?? 'Contact Us',
                'phone' => $globalContact['phone']['primary'] ?? '',
                'phone_link' => $globalContact['phone']['primary_link'] ?? '',
                'email' => $globalContact['email']['primary'] ?? '',
                'address' => $globalContact['address']['primary_html'] ?? ''
            ];
            $content['header']['side']['social'] = [
                'title' => $globalContact['labels']['follow_us'] ?? 'Follow Us',
                'links' => $globalContact['socials'] ?? []
            ];
        }

        if (!empty($globalHeaderText['buttons'])) {
            $content['header']['buttons'] = $globalHeaderText['buttons'];
        }

        // Add CTA button from global text
        if (!empty($globalHeaderText['cta_button'])) {
            $content['header']['cta_button'] = $globalHeaderText['cta_button'];
        }

        $globalFooterNav = $globals['navigation']['footer'] ?? [];
        foreach (['navigate', 'courses', 'bottom'] as $key) {
            if (!empty($globalFooterNav[$key])) {
                $content['footer'][$key] = $globalFooterNav[$key];
            }
        }

        $globalFooterText = $globals['text']['footer'] ?? [];

        // Build footer about from global contact
        if (!empty($globalContact)) {
            $content['footer']['about'] = array_merge($content['footer']['about'] ?? [], [
                'text' => $globalFooterText['about']['text'] ?? ($content['footer']['about']['text'] ?? ''),
                'phone' => $globalContact['phone']['primary'] ?? '',
                'phone_link' => $globalContact['phone']['primary_link'] ?? '',
                'email' => $globalContact['email']['primary'] ?? '',
                'address' => $globalContact['address']['primary_html'] ?? '',
                'socials' => $globalContact['socials'] ?? []
            ]);
        }

        // Merge other footer text
        foreach (['subscribe', 'bottom'] as $key) {
            if (!empty($globalFooterText[$key])) {
                $content['footer'][$key] = array_merge(
                    $content['footer'][$key] ?? [],
                    $globalFooterText[$key]
                );
            }
        }

        if (
            empty($content['footer']['subscribe']['socials']) &&
            !empty($content['footer']['about']['socials'])
        ) {
            $content['footer']['subscribe']['socials'] = $content['footer']['about']['socials'];
        }

        // Extract theme data from globals (ensure it's passed to view)
        $theme = $globals['theme'] ?? [];
        $themeVersions = $globals['themeVersions'] ?? [];
        $themeAssets = $globals['themeAssets'] ?? [];
        $seo = $globals['seo'] ?? [];

        return view($view, array_merge($content, $globals, [
            'globalContact' => $globalContact,
            'theme' => $theme,
            'themeVersions' => $themeVersions,
            'themeAssets' => $themeAssets,
            'seo' => $seo,
        ]));
    }

    public function homeV1() { return $this->buildView('pages.homes.v1', 'content/home-v1.json'); }
    public function homeV2() { return $this->buildView('pages.homes.v2', 'content/home-v2.json'); }
    public function homeV3() { return $this->buildView('pages.homes.v3', 'content/home-v3.json'); }
    public function homeV4() { return $this->buildView('pages.homes.v4', 'content/home-v4.json'); }
    public function homeV5() { return $this->buildView('pages.homes.v5', 'content/home-v5.json'); }
    public function homeV6() { return $this->buildView('pages.homes.v6', 'content/home-v6.json'); }
    public function homeV7() { return $this->buildView('pages.homes.v7', 'content/home-v7.json'); }
    public function homeV8() { return $this->buildView('pages.homes.v8', 'content/home-v8.json'); }
}
