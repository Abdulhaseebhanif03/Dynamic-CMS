<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class GlobalThemeController extends Controller
{
    private $basePath = 'content/global-json/';

    /**
     * Display the appearance management page
     */
    public function index()
    {
        // Get active theme info
        $themeService = app(ThemeService::class);
        $activeTheme = $themeService->getActiveTheme();

        $data = [
            'colors' => $this->loadJson('global-colors.json'),
            'fonts' => $this->loadJson('global-fonts.json'),
            'logos' => $this->loadJson('global-logos.json'),
            'global_images' => $this->loadJson('global-images.json'),
            'text' => $this->loadJson('global-text.json'),
        ];

        return view('admin.appearance', compact('data', 'activeTheme'));
    }

    /**
     * Update appearance settings
     */
    public function update(Request $request)
    {
        $section = $request->input('section');

        try {
            switch ($section) {
                case 'colors':
                    $this->updateColors($request);
                    break;
                case 'fonts':
                    $this->updateFonts($request);
                    break;
                case 'logos':
                    $this->updateLogos($request);
                    break;
                case 'text':
                    $this->updateText($request);
                    break;
                case 'hero':
                    $this->updateHero($request);
                    break;
                default:
                    return back()->with('error', 'Invalid section');
            }

            return back()->with('success', ucfirst($section) . ' updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }

    /**
     * Update colors
     */
    private function updateColors(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'accent' => 'required|string',
            'heading' => 'required|string',
            'body' => 'required|string',
            'header_bg' => 'nullable|string',
            'header_text' => 'nullable|string',
            'footer_bg' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'gradient_primary_start' => 'nullable|string',
            'gradient_primary_end' => 'nullable|string',
            'gradient_secondary_start' => 'nullable|string',
            'gradient_secondary_end' => 'nullable|string',
            'gradient_direction' => 'nullable|string',
            // Button settings
            'btn_text_color' => 'nullable|string',
            'btn_padding_y' => 'nullable|string',
            'btn_padding_x' => 'nullable|string',
            'btn_border_radius' => 'nullable|string',
            'btn_font_size' => 'nullable|string',
            'btn_font_weight' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }

        $colors = $this->loadJson('global-colors.json');

        // Update base colors
        $colors['base']['accent'] = $request->input('accent');
        $colors['base']['heading'] = $request->input('heading');
        $colors['base']['body'] = $request->input('body');

        // Update header colors (background + text)
        if ($request->filled('header_bg')) {
            $colors['base']['header_bg'] = $request->input('header_bg');
        }
        if ($request->filled('header_text')) {
            $colors['base']['header_text'] = $request->input('header_text');
        }

        // Update footer colors (background + text)
        if ($request->filled('footer_bg')) {
            $colors['base']['footer_bg'] = $request->input('footer_bg');
        }
        if ($request->filled('footer_text')) {
            $colors['base']['footer_text'] = $request->input('footer_text');
        }

        // Update gradient colors
        if (!isset($colors['gradient'])) {
            $colors['gradient'] = [];
        }
        if ($request->filled('gradient_primary_start')) {
            $colors['gradient']['primary_start'] = $request->input('gradient_primary_start');
        }
        if ($request->filled('gradient_primary_end')) {
            $colors['gradient']['primary_end'] = $request->input('gradient_primary_end');
        }
        if ($request->filled('gradient_secondary_start')) {
            $colors['gradient']['secondary_start'] = $request->input('gradient_secondary_start');
        }
        if ($request->filled('gradient_secondary_end')) {
            $colors['gradient']['secondary_end'] = $request->input('gradient_secondary_end');
        }
        if ($request->filled('gradient_direction')) {
            $colors['gradient']['direction'] = $request->input('gradient_direction');
        }

        // Update button settings
        if (!isset($colors['buttons'])) {
            $colors['buttons'] = [];
        }
        if ($request->filled('btn_text_color')) {
            $colors['buttons']['text_color'] = $request->input('btn_text_color');
        }
        if ($request->filled('btn_padding_y')) {
            $colors['buttons']['padding_y'] = $request->input('btn_padding_y');
        }
        if ($request->filled('btn_padding_x')) {
            $colors['buttons']['padding_x'] = $request->input('btn_padding_x');
        }
        if ($request->filled('btn_border_radius')) {
            $colors['buttons']['border_radius'] = $request->input('btn_border_radius');
        }
        if ($request->filled('btn_font_size')) {
            $colors['buttons']['font_size'] = $request->input('btn_font_size');
        }
        if ($request->filled('btn_font_weight')) {
            $colors['buttons']['font_weight'] = $request->input('btn_font_weight');
        }

        $this->saveJson('global-colors.json', $colors);
    }

    /**
     * Update fonts
     */
    private function updateFonts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'primary_font' => 'required|string|max:100',
            'secondary_font' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }

        $fonts = $this->loadJson('global-fonts.json');

        $fonts['default']['primary'] = $request->input('primary_font');
        $fonts['default']['secondary'] = $request->input('secondary_font');

        $this->saveJson('global-fonts.json', $fonts);
    }

    /**
     * Update logos
     */
    private function updateLogos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'header_logo' => 'nullable|string|max:255',
            'footer_logo' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }

        $logos = $this->loadJson('global-logos.json');

        if ($request->filled('header_logo')) {
            $logos['header']['default'] = $request->input('header_logo');
        }

        if ($request->filled('footer_logo')) {
            $logos['footer']['default'] = $request->input('footer_logo');
        }

        $this->saveJson('global-logos.json', $logos);
    }

    /**
     * Update text/contact info
     */
    private function updateText(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_primary' => 'required|string|max:50',
            'email_primary' => 'required|email|max:100',
            'address_primary' => 'required|string|max:255',
            'cta_label' => 'required|string|max:50',
            'cta_url' => 'required|string|max:255',
            'footer_about_text' => 'required|string|max:500',
            'footer_copyright' => 'required|string|max:200',
        ]);

        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }

        $text = $this->loadJson('global-text.json');

        // Update contact info
        $text['contact']['phone']['primary'] = $request->input('phone_primary');
        $text['contact']['phone']['primary_link'] = 'tel:' . preg_replace('/[^0-9+]/', '', $request->input('phone_primary'));
        $text['contact']['email']['primary'] = $request->input('email_primary');
        $text['contact']['address']['primary'] = $request->input('address_primary');
        $text['contact']['address']['primary_html'] = nl2br($request->input('address_primary'));

        // Update header CTA
        $text['header']['cta_button']['label'] = $request->input('cta_label');
        $text['header']['cta_button']['url'] = $request->input('cta_url');

        // Update footer
        $text['footer']['about']['text'] = $request->input('footer_about_text');
        $text['footer']['bottom']['copyright'] = $request->input('footer_copyright');

        $this->saveJson('global-text.json', $text);
    }

    /**
     * Update hero settings
     */
    private function updateHero(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hero_heading' => 'required|string|max:255',
            'hero_subheading' => 'nullable|string|max:500',
            'hero_badge_text' => 'nullable|string|max:100',
            'hero_overlay_opacity' => 'nullable|string|max:10',
        ]);

        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }

        $text = $this->loadJson('global-text.json');

        // Initialize hero section if not exists
        if (!isset($text['hero'])) {
            $text['hero'] = [];
        }

        // Update hero settings
        $text['hero']['heading'] = $request->input('hero_heading');
        $text['hero']['subheading'] = $request->input('hero_subheading', '');
        $text['hero']['badge_text'] = $request->input('hero_badge_text', '');
        $text['hero']['overlay_opacity'] = $request->input('hero_overlay_opacity', '0.5');

        $this->saveJson('global-text.json', $text);
    }

    /**
     * Load JSON file
     */
    private function loadJson($filename)
    {
        $path = $this->basePath . $filename;

        if (!Storage::exists($path)) {
            throw new \Exception("File not found: {$filename}");
        }

        $content = Storage::get($path);
        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Invalid JSON in {$filename}: " . json_last_error_msg());
        }

        return $data;
    }

    /**
     * Save JSON file with backup
     */
    private function saveJson($filename, $data)
    {
        $path = $this->basePath . $filename;

        // Create backup
        $this->createBackup($filename);

        // Save new data
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        Storage::put($path, $json);
    }

    /**
     * Create backup of JSON file
     */
    private function createBackup($filename)
    {
        $sourcePath = $this->basePath . $filename;
        $backupPath = 'content/global-json-backups/' . date('Y-m-d_His') . '_' . $filename;

        if (Storage::exists($sourcePath)) {
            $content = Storage::get($sourcePath);
            Storage::put($backupPath, $content);
        }
    }
}
