<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="ThemeDox">

    @php
        $seoGlobal = $seo['global'] ?? [];
        $pageTitle = $page_title ?? ($page_meta['title'] ?? 'Home');
        $titleSuffix = $seoGlobal['title_suffix'] ?? '';
        $fullTitle = $titleSuffix ? "{$pageTitle} {$titleSuffix}" : $pageTitle;
    @endphp

    <!-- Favicon Icon -->
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">
    <!-- Site Title -->
    <title>{{ $fullTitle }}</title>

    {{-- SEO META TAGS --}}
    @include('partials.global-asset.global-seo')

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/jquery-ui.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
     {{-- GLOBAL STYLES (fonts, colors, etc.) --}}
    @include('partials.global-style')

    {{-- THEME CSS --}}
    @if(isset($theme['css']) && file_exists(public_path('assets/css/themes/' . $theme['css'])))
        <link rel="stylesheet" href="{{ asset('assets/css/themes/' . $theme['css']) }}">
    @endif
  </head>
  <body class="td_theme_2 theme-{{ $theme['slug'] ?? 'default' }}">
    {{-- DEBUG --}}
    <!-- Theme: {{ $theme['slug'] ?? 'NOT SET' }} | Header: {{ $theme['header_version'] ?? 'NOT SET' }} | Footer: {{ $theme['footer_version'] ?? 'NOT SET' }} -->

    {{-- DYNAMIC HEADER --}}
    @php
        $headerVersion = $theme['header_version'] ?? 'header-v2';
        $headerPartial = 'partials.headers.' . $headerVersion;
    @endphp
    @include($headerPartial)

    <!-- Start Preloader -->
    <div class="td_preloader">
      <div class="td_preloader_in">
        <span></span>
        <span></span>
      </div>
    </div>
    <!-- End Preloader -->
    <!-- Start Header Section -->

{{-- Check section visibility before rendering --}}
@sectionVisible($hero ?? [])
    @include('partials.sections.home-v2.hero')
@endif

@sectionVisible($categories ?? [])
    @include('partials.sections.home-v2.categories')
@endif

@sectionVisible($rate ?? [])
    @include('partials.sections.home-v2.rate')
@endif

@sectionVisible($about ?? [])
    @include('partials.sections.home-v2.about')
@endif

@sectionVisible($courses ?? [])
    @include('partials.sections.home-v2.courses')
@endif

@sectionVisible($cta_brands ?? [])
    @include('partials.sections.home-v2.white-space')
    @include('partials.sections.home-v2.brand')
@endif

@sectionVisible($testimonial ?? [])
    @include('partials.sections.home-v2.testimonial')
@endif

@sectionVisible($event_schedule ?? [])
    @include('partials.sections.home-v2.event-schedule')
@endif

@sectionVisible($team ?? [])
    @include('partials.sections.home-v2.team')
@endif

@sectionVisible($why_choose_us ?? [])
    @include('partials.sections.home-v2.why-choose-us')
@endif

@sectionVisible($blog ?? [])
    @include('partials.sections.home-v2.blog')
@endif

{{-- DYNAMIC SECTIONS: Render any additional sections added via Content Manager --}}
@php
    // List of sections already rendered above (core sections)
    $renderedSections = ['hero', 'categories', 'rate', 'about', 'courses', 'cta_brands', 'testimonial', 'event_schedule', 'team', 'why_choose_us', 'blog', 'header', 'footer', 'page_title', 'page_meta', 'page_description'];

    // Template key to blade partial mapping
    $templatePartialMap = [
        'hero_v1' => 'partials.page-builder.hero-v1',
        'hero_v2' => 'partials.page-builder.hero-v2',
        'hero_standard' => 'partials.page-builder.hero-standard',
        'hero_slider' => 'partials.page-builder.hero-slider',
        'about_v1' => 'partials.page-builder.about-v1',
        'about_v2' => 'partials.page-builder.about-v2',
        'about_standard' => 'partials.page-builder.about-standard',
        'stats_counter' => 'partials.page-builder.stats-counter',
        'features_grid' => 'partials.page-builder.features-grid',
        'features_grid_v1' => 'partials.page-builder.features-grid-v1',
        'cta_v1' => 'partials.page-builder.cta-v1',
        'cta_standard' => 'partials.page-builder.cta-standard',
        'newsletter_cta' => 'partials.page-builder.newsletter-cta',
        'testimonial_v1' => 'partials.page-builder.testimonial-v1',
        'testimonial_v2' => 'partials.page-builder.testimonial-v2',
        'testimonial_slider' => 'partials.page-builder.testimonial-slider',
        'team_grid' => 'partials.page-builder.team-grid',
        'faq_accordion' => 'partials.page-builder.faq-accordion',
        'contact_form' => 'partials.page-builder.contact-form',
        'gallery_grid' => 'partials.page-builder.gallery-grid',
        'video_section' => 'partials.page-builder.video-v1',
        'video_v1' => 'partials.page-builder.video-v1',
        'blog_section' => 'partials.page-builder.blog-v1',
        'blog_v1' => 'partials.page-builder.blog-v1',
        'text_block' => 'partials.page-builder.text-block',
        'image_text' => 'partials.page-builder.image-text',
        'timeline' => 'partials.page-builder.timeline',
        'spacer' => 'partials.page-builder.spacer',
        'divider' => 'partials.page-builder.divider',
        'brand_logos' => 'partials.page-builder.brand-logos',
        'pricing_table' => 'partials.page-builder.pricing-table',
        'featured_programs' => 'partials.page-builder.featured-programs',
        'department_listing' => 'partials.page-builder.department-listing',
        'campus_v1' => 'partials.page-builder.campus-v1',
    ];

    // Get all variables that could be sections
    $allVars = get_defined_vars();

    // Filter for potential sections
    $dynamicSections = [];
    foreach ($allVars as $varName => $varValue) {
        if (is_array($varValue) && !in_array($varName, $renderedSections) && !str_starts_with($varName, '__') && !str_starts_with($varName, '_')) {
            // Check if it looks like a section (has visible key or data key)
            if (isset($varValue['visible']) || isset($varValue['data'])) {
                $dynamicSections[$varName] = $varValue;
            }
        }
    }
@endphp

@foreach($dynamicSections as $sectionName => $sectionData)
    @sectionVisible($sectionData)
        @php
            $sectionContent = $sectionData['data'] ?? $sectionData;

            // Extract template type from section key (e.g., hero_v1_abc123 -> hero_v1)
            $templateType = null;
            foreach ($templatePartialMap as $templateKey => $partial) {
                if (str_starts_with($sectionName, $templateKey)) {
                    $templateType = $templateKey;
                    break;
                }
            }

            // Also try exact match
            if (!$templateType && isset($templatePartialMap[$sectionName])) {
                $templateType = $sectionName;
            }

            // Convert section name to partial name (hero_v1 -> hero-v1)
            $partialName = str_replace('_', '-', $sectionName);
            $sectionPartial = 'partials.sections.home-v2.' . $partialName;
            $genericPartial = 'partials.page-builder.' . $partialName;
        @endphp

        @if($templateType && isset($templatePartialMap[$templateType]))
            {{-- Use mapped template partial --}}
            @include($templatePartialMap[$templateType], ['section' => $sectionContent])
        @elseif(view()->exists($sectionPartial))
            {{-- Try home-v2 specific partial --}}
            @include($sectionPartial, [$sectionName => $sectionData])
        @elseif(view()->exists($genericPartial))
            {{-- Try generic page-builder partial --}}
            @include($genericPartial, ['section' => $sectionContent])
        @else
            {{-- Fallback to dynamic renderer --}}
            @include('partials.page-builder.dynamic-section', ['sectionKey' => $sectionName, 'sectionData' => $sectionData])
        @endif
    @endif
@endforeach

    {{-- DYNAMIC FOOTER --}}
    @php
        $footerVersion = $theme['footer_version'] ?? 'footer-v2';
        $footerPartial = 'partials.footers.' . $footerVersion;
    @endphp
    @include($footerPartial)

    <div class="td_scrollup">
      <i class="fa-solid fa-arrow-up"></i>
    </div>
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/jquery.slick.min.js"></script>
    <script src="assets/js/odometer.js"></script>
    <script src="assets/js/gsap.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>
