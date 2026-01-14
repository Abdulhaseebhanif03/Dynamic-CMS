# Theme-Specific Headers & Footers System

## Overview

This document explains how to create theme-specific headers and footers that are fully portable and work independently of global header/footer files.

## Current vs. Enhanced System

### Current System (Global References)
```
Theme references → global header-v2.blade.php
```
**Limitation**: Themes depend on platform having specific header/footer files

### Enhanced System (Theme-Bundled)
```
Theme includes → its own header/footer variations
```
**Benefit**: Themes are fully portable and self-contained

## Implementation Strategy

### Option 1: JSON-Based Headers/Footers (Recommended)

Store headers/footers as JSON templates in the theme package, similar to sections.

#### Theme Structure
```
my-theme/
├── theme.json
├── assets.json
├── headers.json          # ← NEW: Header variations
├── footers.json          # ← NEW: Footer variations
├── sections.json
└── sample-data/
```

#### headers.json Format
```json
{
  "header-v1": {
    "name": "Simple Header",
    "description": "Clean navigation with logo",
    "defaults": {
      "logo": "/assets/logo.png",
      "menu_items": []
    },
    "html": "<header class=\"header-v1\" style=\"background: var(--header-bg); color: var(--header-text); padding: 20px 0;\">
  <div class=\"container d-flex justify-content-between align-items-center\">
    <a href=\"/\" class=\"logo\">
      <img src=\"{{logo}}\" alt=\"Logo\" style=\"height: 50px;\">
    </a>
    <nav class=\"main-nav\">
      <ul class=\"nav-menu d-flex list-unstyled m-0 gap-4\">
        {{#each menu_items}}
        <li><a href=\"{{url}}\" class=\"nav-link\" style=\"color: var(--header-text); text-decoration: none; font-weight: 500;\">{{label}}</a></li>
        {{/each}}
      </ul>
    </nav>
  </div>
</header>",
    "css": ".header-v1 .nav-link:hover { color: var(--primary-color); }",
    "js": ""
  },
  "header-v2": {
    "name": "Centered Header",
    "description": "Logo centered with menu below",
    "html": "...",
    "css": "...",
    "js": ""
  }
}
```

#### footers.json Format
```json
{
  "footer-v1": {
    "name": "Simple Footer",
    "description": "3-column footer with social links",
    "defaults": {
      "company_name": "My Company",
      "tagline": "Making the world better",
      "social_links": []
    },
    "html": "<footer class=\"footer-v1\" style=\"background: var(--footer-bg); color: var(--footer-text); padding: 60px 0 20px;\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-md-4\">
        <h5>{{company_name}}</h5>
        <p style=\"opacity: 0.8;\">{{tagline}}</p>
      </div>
      <div class=\"col-md-4\">
        <h6>Quick Links</h6>
        <ul class=\"list-unstyled\">
          {{#each quick_links}}
          <li><a href=\"{{url}}\" style=\"color: var(--footer-text); opacity: 0.8; text-decoration: none;\">{{label}}</a></li>
          {{/each}}
        </ul>
      </div>
      <div class=\"col-md-4\">
        <h6>Follow Us</h6>
        <div class=\"social-links d-flex gap-3\">
          {{#each social_links}}
          <a href=\"{{url}}\" target=\"_blank\" style=\"color: var(--footer-text); font-size: 24px;\"><i class=\"{{icon}}\"></i></a>
          {{/each}}
        </div>
      </div>
    </div>
    <div class=\"text-center mt-4 pt-4\" style=\"border-top: 1px solid rgba(255,255,255,0.1);\">
      <p class=\"m-0\" style=\"opacity: 0.7;\">&copy; {{current_year}} {{company_name}}. All rights reserved.</p>
    </div>
  </div>
</footer>",
    "css": ".footer-v1 a:hover { color: var(--primary-color) !important; }",
    "js": ""
  }
}
```

### Option 2: Blade File Bundles

Store actual blade files in the theme package.

#### Theme Structure
```
my-theme/
├── theme.json
├── headers/
│   ├── header-v1.blade.php
│   ├── header-v2.blade.php
│   └── header-v3.blade.php
├── footers/
│   ├── footer-v1.blade.php
│   ├── footer-v2.blade.php
│   └── footer-v3.blade.php
└── sections/
```

**Security Note**: This requires careful validation during import to prevent malicious blade code.

## Implementation Steps

### Phase 1: Add JSON Support (Safer, Faster)

1. **Update Theme Import Service**
   ```php
   // app/Services/ThemeImportService.php

   protected function importHeaders($themePath, $themeSlug)
   {
       $headersJson = $themePath . '/headers.json';
       if (file_exists($headersJson)) {
           $headers = json_decode(file_get_contents($headersJson), true);
           $destination = storage_path("app/content/themes/{$themeSlug}/headers.json");
           file_put_contents($destination, json_encode($headers, JSON_PRETTY_PRINT));
       }
   }

   protected function importFooters($themePath, $themeSlug)
   {
       $footersJson = $themePath . '/footers.json';
       if (file_exists($footersJson)) {
           $footers = json_decode(file_get_contents($footersJson), true);
           $destination = storage_path("app/content/themes/{$themeSlug}/footers.json");
           file_put_contents($destination, json_encode($footers, JSON_PRETTY_PRINT));
       }
   }
   ```

2. **Create Dynamic Header/Footer Renderer**
   ```php
   // app/Services/DynamicHeaderFooterRenderer.php

   namespace App\Services;

   class DynamicHeaderFooterRenderer
   {
       public static function renderHeader($themeSlug, $headerVersion, $data = [])
       {
           // Check for theme-specific header
           $themePath = storage_path("app/content/themes/{$themeSlug}/headers.json");
           if (file_exists($themePath)) {
               $headers = json_decode(file_get_contents($themePath), true);
               if (isset($headers[$headerVersion])) {
                   return self::renderTemplate($headers[$headerVersion], $data);
               }
           }

           // Fallback to global blade file
           return view("partials.headers.{$headerVersion}", $data)->render();
       }

       protected static function renderTemplate($template, $data)
       {
           $html = $template['html'];
           $merged = array_merge($template['defaults'] ?? [], $data);

           // Simple template engine (use Handlebars or Mustache for production)
           foreach ($merged as $key => $value) {
               if (!is_array($value)) {
                   $html = str_replace("{{" . $key . "}}", $value, $html);
               }
           }

           // Inject CSS
           if (!empty($template['css'])) {
               $html .= "<style>" . $template['css'] . "</style>";
           }

           return $html;
       }
   }
   ```

3. **Update Theme Controller**
   ```php
   // In ThemeController::edit()

   // Get available versions - check theme-specific first
   $headerVersions = $this->getThemeHeaderVersions($slug)
                     ?: $this->getAvailableVersions('headers', 'header-');
   $footerVersions = $this->getThemeFooterVersions($slug)
                     ?: $this->getAvailableVersions('footers', 'footer-');
   ```

4. **Update Master Layout**
   ```blade
   {{-- resources/views/layouts/app.blade.php --}}

   @php
       $themeSlug = config('theme.active');
       $headerVersion = $theme['header_version'] ?? 'header-v1';
   @endphp

   {!! App\Services\DynamicHeaderFooterRenderer::renderHeader($themeSlug, $headerVersion, $headerData) !!}
   ```

### Phase 2: Add Preview Rendering

1. **Create Preview Endpoint**
   ```php
   // ThemeController::previewHeader($slug, $version)

   public function previewHeader(string $slug, string $version)
   {
       $html = DynamicHeaderFooterRenderer::renderHeader($slug, $version, [
           'logo' => '/assets/logo.png',
           'menu_items' => [
               ['label' => 'Home', 'url' => '/'],
               ['label' => 'About', 'url' => '/about'],
               ['label' => 'Contact', 'url' => '/contact']
           ]
       ]);

       return view('admin.preview-iframe', ['html' => $html]);
   }
   ```

2. **Update Theme Edit View**
   ```blade
   {{-- Show live preview --}}
   <div class="live-preview-box">
       <iframe
           src="{{ route('admin.themes.preview-header', [$theme['slug'], $theme['header_version']]) }}"
           style="width: 100%; height: 150px; border: 1px solid #ddd; border-radius: 6px;">
       </iframe>
   </div>
   ```

### Phase 3: Theme Developer Guide

Update THEME_DEVELOPMENT_GUIDE.md with header/footer creation instructions.

## Migration Path

### For Existing Themes

1. **Keep Global Compatibility**: Themes without `headers.json`/`footers.json` continue using global files
2. **Gradual Adoption**: Themes can be updated to include their own headers/footers
3. **No Breaking Changes**: System checks theme files first, then falls back to global

### For New Themes

1. **Bundle Everything**: Include headers.json and footers.json in theme package
2. **Self-Contained**: Theme works on any platform without dependencies
3. **Easy Testing**: Upload ZIP, activate, and it just works

## Benefits

### For Theme Developers
- ✅ Complete control over header/footer design
- ✅ No dependency on platform having specific files
- ✅ Can create unlimited variations
- ✅ Theme truly portable

### For Platform Owners
- ✅ Import any theme without manual file copying
- ✅ Themes can't break each other
- ✅ Easy to preview before activation
- ✅ Automatic updates when theme is updated

### For Users (Admins)
- ✅ See actual header/footer previews in theme editor
- ✅ Switch between variations instantly
- ✅ No technical knowledge required
- ✅ Themes work out of the box

## Example: Complete Theme Package

```
business-starter/
├── theme.json               # "header_version": "header-v2"
├── assets.json              # Colors, fonts
├── headers.json             # 8 header variations
├── footers.json             # 8 footer variations
├── sections.json            # Section templates
├── sample-data/
│   └── pages/              # 10 pre-built pages
│       ├── home.json
│       ├── about.json
│       └── ...
└── preview.jpg
```

When imported:
1. All files copied to `storage/app/content/themes/business-starter/`
2. Theme selects header-v2 and footer-v2 from its own files
3. Site renders using theme's bundled templates
4. No global files needed!

## Next Steps

1. **Implement DynamicHeaderFooterRenderer service**
2. **Update ThemeImportService to handle headers.json and footers.json**
3. **Add preview iframe to theme edit page**
4. **Update theme package validation**
5. **Create example theme with bundled headers/footers**
6. **Update documentation for theme developers**

## Conclusion

This system makes themes truly portable and self-contained, fulfilling the vision of "AI/developer creates theme → owner imports → works immediately with no code."
