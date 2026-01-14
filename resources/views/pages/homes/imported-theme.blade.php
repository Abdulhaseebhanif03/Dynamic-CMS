<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="{{ $theme['author'] ?? 'EduCVE' }}">

    @php
        $seoGlobal = $seo['global'] ?? [];
        $pageTitle = $theme['name'] ?? 'Home';
        $titleSuffix = $seoGlobal['title_suffix'] ?? '';
        $fullTitle = $titleSuffix ? "{$pageTitle} {$titleSuffix}" : $pageTitle;
    @endphp

    <!-- Favicon Icon -->
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">
    <!-- Site Title -->
    <title>{{ $fullTitle }}</title>

    {{-- SEO META TAGS --}}
    @include('partials.global-asset.global-seo')

    @include('partials.global-style')

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    {{-- GLOBAL STYLES (fonts, colors, etc.) --}}

    {{-- THEME SPECIFIC CSS --}}
    @if(!empty($importedThemeSlug))
        @php
            $themeCssPath = 'assets/themes/' . $importedThemeSlug . '/css/theme.css';
        @endphp
        @if(file_exists(public_path($themeCssPath)))
            <link rel="stylesheet" href="{{ asset($themeCssPath) }}">
        @endif
    @endif

    {{-- Theme Colors as CSS Variables --}}
    <style>
        :root {
            @if(!empty($themeAssets['colors']))
                @foreach($themeAssets['colors'] as $name => $value)
                    --{{ $name }}-color: {{ $value }};
                @endforeach
            @endif
        }
        {!! $themeStyles ?? '' !!}
    </style>
  </head>
  <body class="td_theme_ecom theme-{{ $importedThemeSlug ?? 'imported' }}">
    {{-- DYNAMIC HEADER --}}
    @php
        $headerVersion = $theme['header_version'] ?? 'header-v1';
        $headerPartial = 'partials.headers.' . $headerVersion;

        // Prepare header data from globals
        $headerData = [
            'logos' => $logos ?? [],
            'header' => $header ?? [],
            'fonts' => $fonts ?? [],
            'colors' => $colors ?? []
        ];
    @endphp
    @if(view()->exists($headerPartial))
        @include($headerPartial, $headerData)
    @endif

    <!-- Start Preloader -->
    <div class="td_preloader">
      <div class="td_preloader_in">
        <span></span>
        <span></span>
      </div>
    </div>
    <!-- End Preloader -->

    {{-- MAIN CONTENT: Render imported theme sections dynamically --}}
    <main class="imported-theme-content">
        @if(!empty($useDynamicRenderer) && !empty($renderedSections))
            {{-- Mode 1: Dynamic JSON Templates (No-Code) --}}
            {!! $renderedSections !!}
        @elseif(!empty($sections))
            {{-- Mode 2: Blade-based Templates (Legacy) --}}
            @foreach($sections as $section)
                @php
                    $sectionType = $section['type'] ?? '';
                    $sectionData = $section['data'] ?? [];
                    $themeSlug = $importedThemeSlug ?? '';

                    // Build the view path for the section
                    $viewPath = "partials.themes.{$themeSlug}.{$sectionType}";
                @endphp

                @if(view()->exists($viewPath))
                    @include($viewPath, ['data' => $sectionData, 'styles' => $themeStyles ?? ''])
                @else
                    {{-- Fallback: show placeholder if section view not found --}}
                    @if(config('app.debug'))
                        <div class="alert alert-warning m-3">
                            <strong>Section not found:</strong> {{ $viewPath }}
                        </div>
                    @endif
                @endif
            @endforeach
        @else
            <div class="container py-5 text-center">
                <h2>No sections configured</h2>
                <p>This theme has no sections defined. Please configure sections in the admin panel.</p>
            </div>
        @endif
    </main>

    {{-- DYNAMIC FOOTER --}}
    @php
        $footerVersion = $theme['footer_version'] ?? 'footer-v1';
        $footerPartial = 'partials.footers.' . $footerVersion;

        // Prepare footer data from globals
        $footerData = [
            'logos' => $logos ?? [],
            'footer' => $footer ?? [],
            'fonts' => $fonts ?? [],
            'colors' => $colors ?? [],
            'text' => $text ?? []
        ];
    @endphp
    @if(view()->exists($footerPartial))
        @include($footerPartial, $footerData)
    @endif

    <div class="td_scrollup">
      <i class="fa-solid fa-arrow-up"></i>
    </div>

    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/odometer.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- Theme Specific JS --}}
    @if(!empty($importedThemeSlug))
        @php
            $themeJsPath = 'assets/themes/' . $importedThemeSlug . '/js/theme.js';
        @endphp
        @if(file_exists(public_path($themeJsPath)))
            <script src="{{ asset($themeJsPath) }}"></script>
        @endif
    @endif
  </body>
</html>
