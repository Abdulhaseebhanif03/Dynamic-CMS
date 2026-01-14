<?php

namespace App\Services;

use Illuminate\Support\Facades\View;

class DynamicHeaderFooterRenderer
{
    /**
     * Render header - checks theme-specific first, then falls back to global
     */
    public static function renderHeader($themeSlug, $headerVersion, $data = [])
    {
        // Check for theme-specific header JSON
        $themePath = storage_path("app/content/themes/{$themeSlug}/headers.json");
        if (file_exists($themePath)) {
            $headers = json_decode(file_get_contents($themePath), true);
            if (isset($headers[$headerVersion])) {
                return self::renderTemplate($headers[$headerVersion], $data);
            }
        }

        // Fallback to global blade file
        $viewPath = "partials.headers.{$headerVersion}";
        if (View::exists($viewPath)) {
            return view($viewPath, $data)->render();
        }

        return '';
    }

    /**
     * Render footer - checks theme-specific first, then falls back to global
     */
    public static function renderFooter($themeSlug, $footerVersion, $data = [])
    {
        // Check for theme-specific footer JSON
        $themePath = storage_path("app/content/themes/{$themeSlug}/footers.json");
        if (file_exists($themePath)) {
            $footers = json_decode(file_get_contents($themePath), true);
            if (isset($footers[$footerVersion])) {
                return self::renderTemplate($footers[$footerVersion], $data);
            }
        }

        // Fallback to global blade file
        $viewPath = "partials.footers.{$footerVersion}";
        if (View::exists($viewPath)) {
            return view($viewPath, $data)->render();
        }

        return '';
    }

    /**
     * Get all available header versions (theme-specific + global)
     */
    public static function getAvailableHeaders($themeSlug = null)
    {
        $headers = [];

        // Get theme-specific headers
        if ($themeSlug) {
            $themePath = storage_path("app/content/themes/{$themeSlug}/headers.json");
            if (file_exists($themePath)) {
                $themeHeaders = json_decode(file_get_contents($themePath), true);
                foreach (array_keys($themeHeaders) as $version) {
                    $headers[$version] = [
                        'version' => $version,
                        'source' => 'theme',
                        'name' => $themeHeaders[$version]['name'] ?? ucfirst(str_replace('-', ' ', $version))
                    ];
                }
            }
        }

        // Get global headers
        $globalPath = resource_path('views/partials/headers');
        if (is_dir($globalPath)) {
            $files = scandir($globalPath);
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                if (str_ends_with($file, '.blade.php')) {
                    $version = str_replace('.blade.php', '', $file);
                    if (!isset($headers[$version])) {
                        $headers[$version] = [
                            'version' => $version,
                            'source' => 'global',
                            'name' => ucfirst(str_replace('-', ' ', $version))
                        ];
                    }
                }
            }
        }

        ksort($headers);
        return $headers;
    }

    /**
     * Get all available footer versions (theme-specific + global)
     */
    public static function getAvailableFooters($themeSlug = null)
    {
        $footers = [];

        // Get theme-specific footers
        if ($themeSlug) {
            $themePath = storage_path("app/content/themes/{$themeSlug}/footers.json");
            if (file_exists($themePath)) {
                $themeFooters = json_decode(file_get_contents($themePath), true);
                foreach (array_keys($themeFooters) as $version) {
                    $footers[$version] = [
                        'version' => $version,
                        'source' => 'theme',
                        'name' => $themeFooters[$version]['name'] ?? ucfirst(str_replace('-', ' ', $version))
                    ];
                }
            }
        }

        // Get global footers
        $globalPath = resource_path('views/partials/footers');
        if (is_dir($globalPath)) {
            $files = scandir($globalPath);
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                if (str_ends_with($file, '.blade.php')) {
                    $version = str_replace('.blade.php', '', $file);
                    if (!isset($footers[$version])) {
                        $footers[$version] = [
                            'version' => $version,
                            'source' => 'global',
                            'name' => ucfirst(str_replace('-', ' ', $version))
                        ];
                    }
                }
            }
        }

        ksort($footers);
        return $footers;
    }

    /**
     * Render JSON template (for theme-specific headers/footers)
     */
    protected static function renderTemplate($template, $data)
    {
        $html = $template['html'] ?? '';
        $merged = array_merge($template['defaults'] ?? [], $data);

        // Simple template variable replacement
        foreach ($merged as $key => $value) {
            if (!is_array($value)) {
                $html = str_replace("{{" . $key . "}}", htmlspecialchars($value), $html);
            }
        }

        // Handle loops (basic implementation)
        $html = preg_replace_callback('/{{#each (\w+)}}(.*?){{\/each}}/s', function($matches) use ($merged) {
            $arrayKey = $matches[1];
            $template = $matches[2];
            $output = '';

            if (isset($merged[$arrayKey]) && is_array($merged[$arrayKey])) {
                foreach ($merged[$arrayKey] as $item) {
                    $itemHtml = $template;
                    foreach ($item as $k => $v) {
                        if (!is_array($v)) {
                            $itemHtml = str_replace("{{" . $k . "}}", htmlspecialchars($v), $itemHtml);
                        }
                    }
                    $output .= $itemHtml;
                }
            }

            return $output;
        }, $html);

        // Handle conditionals (basic implementation)
        $html = preg_replace_callback('/{{#if (\w+)}}(.*?){{\/if}}/s', function($matches) use ($merged) {
            $varName = $matches[1];
            $content = $matches[2];

            if (!empty($merged[$varName])) {
                return $content;
            }

            return '';
        }, $html);

        // Inject CSS
        $output = $html;
        if (!empty($template['css'])) {
            $output .= "\n<style>" . $template['css'] . "</style>";
        }

        // Inject JS
        if (!empty($template['js'])) {
            $output .= "\n<script>" . $template['js'] . "</script>";
        }

        return $output;
    }

    /**
     * Get preview data for header/footer
     */
    public static function getPreviewData($type = 'header')
    {
        return [
            'logo' => asset('assets/images/logo.png'),
            'company_name' => config('app.name', 'EduCVE'),
            'tagline' => 'Education Made Easy',
            'menu_items' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Courses', 'url' => '/courses'],
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Contact', 'url' => '/contact']
            ],
            'quick_links' => [
                ['label' => 'Privacy Policy', 'url' => '/privacy'],
                ['label' => 'Terms of Service', 'url' => '/terms'],
                ['label' => 'Help Center', 'url' => '/help']
            ],
            'social_links' => [
                ['icon' => 'fab fa-facebook', 'url' => 'https://facebook.com'],
                ['icon' => 'fab fa-twitter', 'url' => 'https://twitter.com'],
                ['icon' => 'fab fa-linkedin', 'url' => 'https://linkedin.com']
            ],
            'current_year' => date('Y')
        ];
    }
}
