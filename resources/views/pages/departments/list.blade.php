<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="EduCVE">

    @php
        $seoGlobal = $seo['global'] ?? [];
        $pageTitle = $page_title ?? 'Our Departments';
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

    <style>
        .departments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            padding: 60px 0;
        }

        .department-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .department-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color, #0066cc), var(--secondary-color, #ff6b35));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .department-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .department-card:hover::before {
            transform: scaleX(1);
        }

        .department-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color, #0066cc), var(--secondary-color, #ff6b35));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 28px;
            color: white;
        }

        .department-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .department-description {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .department-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color, #0066cc);
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: gap 0.3s ease;
        }

        .department-card:hover .department-link {
            gap: 12px;
        }

        .departments-header {
            text-align: center;
            padding: 80px 0 40px;
        }

        .departments-header h1 {
            font-size: 42px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
        }

        .departments-header p {
            font-size: 18px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .department-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(0, 102, 204, 0.1);
            color: var(--primary-color, #0066cc);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            .departments-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 40px 0;
            }

            .departments-header h1 {
                font-size: 32px;
            }

            .departments-header {
                padding: 60px 0 30px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="td_theme_2 theme-{{ $theme['slug'] ?? 'default' }} departments-list-page">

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

    {{-- Main Content --}}
    <main class="departments-content">
        <div class="container">
            {{-- Page Header --}}
            <div class="departments-header">
                <h1>Our Departments</h1>
                <p>Explore our diverse range of academic departments and find your passion</p>
            </div>

            {{-- Departments Grid --}}
            @if(count($departments) > 0)
                <div class="departments-grid">
                    @foreach($departments as $dept)
                    <a href="/{{ $dept['endpoint'] }}" class="department-card" style="text-decoration: none;">
                        <span class="department-badge">{{ $dept['api_slug'] ?? 'API' }}</span>

                        <div class="department-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                        <h3 class="department-title">{{ $dept['school_name'] }}</h3>

                        <p class="department-description">
                            {{ strip_tags($dept['h1_description'] ?? 'Explore this department and discover amazing opportunities for your future.') }}
                        </p>

                        <span class="department-link">
                            Learn More
                            <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <i class="fas fa-university" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                    <h3 style="color: #666;">No Departments Available</h3>
                    <p style="color: #999;">Departments will appear here once they are synced from the API.</p>
                </div>
            @endif
        </div>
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
