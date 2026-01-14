<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="EduCVE">

    @php
        $seoGlobal = $seo['global'] ?? [];
        $pageTitle = $page_title ?? ($page_meta['title'] ?? 'Department');
        $titleSuffix = $seoGlobal['title_suffix'] ?? '';
        $fullTitle = $titleSuffix ? "{$pageTitle} {$titleSuffix}" : $pageTitle;
    @endphp
    <title>{{ $fullTitle }}</title>

    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">

    {{-- SEO META TAGS --}}
    @include('partials.global-asset.global-seo')

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    {{-- GLOBAL STYLES --}}
    @include('partials.global-style')

    {{-- THEME CSS --}}
    @if(isset($theme['css']) && file_exists(public_path('assets/css/themes/' . $theme['css'])))
        <link rel="stylesheet" href="{{ asset('assets/css/themes/' . $theme['css']) }}">
    @endif

    @stack('styles')
</head>

<body class="td_theme_2 theme-{{ $theme['slug'] ?? 'default' }} department-page">

    {{-- Dynamic Header based on theme --}}
    @php
        $headerVersion = $theme['header_version'] ?? 'header-v1';
        $headerPartial = 'partials.headers.' . $headerVersion;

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

    <!-- Preloader -->
    <div class="td_preloader">
        <div class="td_preloader_in">
            <span></span>
            <span></span>
        </div>
    </div>

    {{-- Main Content - Section-based Layout (using original department partials) --}}
    <main class="department-content">

        {{-- Hero Section --}}
        @sectionVisible($hero ?? [])
            @include('partials.department.hero')
        @endif

        {{-- Featured Programs Section --}}
        @sectionVisible($featured_programs ?? [])
            @include('partials.department.featured-section')
        @endif

        {{-- About Section --}}
        @sectionVisible($about ?? [])
            @include('partials.department.about-section')
        @endif

        {{-- Stats Section --}}
        @sectionVisible($stats ?? [])
            @include('partials.department.stats')
        @endif

        {{-- Features/Unlock Section --}}
        @sectionVisible($features ?? [])
            @include('partials.department.unlock', ['unlock' => $features ?? []])
        @endif

        {{-- Ranking Section (if exists) --}}
        @if(!empty($ranking))
        @sectionVisible($ranking ?? [])
            @include('partials.department.ranking')
        @endif
        @endif

    </main>

    {{-- Dynamic Footer based on theme --}}
    @php
        $footerVersion = $theme['footer_version'] ?? 'footer-v1';
        $footerPartial = 'partials.footers.' . $footerVersion;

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

    {{-- Scripts --}}
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/odometer.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    @stack('scripts')
</body>
</html>
