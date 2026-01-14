@php
    // Accept both $section and $data
    $data = $section ?? $data ?? [];
    $sectionData = $data ?? [];
    $subtitle = $sectionData['subtitle'] ?? 'FEATURED PROGRAMS';
    $title = $sectionData['title'] ?? 'Featured Programs at {brand_name}';
    $description = $sectionData['description'] ?? 'Explore our most popular degree programs';
    $viewAllText = $sectionData['view_all_text'] ?? 'View All Programs';
    $viewAllUrl = $sectionData['view_all_url'] ?? '/{department_slug}/academics';
    $showPrice = $sectionData['show_price'] ?? true;
    $showDuration = $sectionData['show_duration'] ?? true;

    // Get featured programs from controller
    $programs = $featuredPrograms ?? [];

    // Replace brand name variable
    $brandName = $globals['seo']['site_name'] ?? 'University';
    $title = str_replace('{brand_name}', $brandName, $title);

    // Replace department slug in view all URL
    if (isset($department)) {
        $viewAllUrl = str_replace('{department_slug}', $department['endpoint'] ?? '', $viewAllUrl);
    }

    // Get button colors from admin settings
    $primaryColor = $globals['colors']['brand']['primary'] ?? '#667eea';
    $primaryHover = $globals['colors']['brand']['primary_hover'] ?? '#5568d3';

    // Generate unique ID for this carousel instance
    $carouselId = 'featuredPrograms' . uniqid();
@endphp

@if(!empty($programs))
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<section class="featured-programs-section position-relative py-5" style="background: #f8f9fa; overflow: hidden;">
    {{-- SVG Background Animations --}}
    <div class="svg-backgrounds">
        <svg class="svg-shape svg-shape-1" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="#667eea" fill-opacity="0.1" d="M44.7,-76.4C58.8,-69.2,71.8,-59.1,79.6,-45.8C87.4,-32.6,90,-16.3,88.5,-0.9C87,14.6,81.4,29.2,73.1,42.8C64.8,56.4,53.8,69,39.8,76.8C25.8,84.6,8.8,87.6,-7.8,87.2C-24.4,86.8,-40.8,82.9,-54.6,75.1C-68.4,67.3,-79.6,55.6,-85.8,41.8C-92,28,-93.2,12.1,-90.4,-2.8C-87.6,-17.7,-80.8,-31.6,-71.8,-43.8C-62.8,-56,-51.6,-66.5,-38.4,-74.2C-25.2,-81.9,-10,-86.8,3.8,-93.4C17.6,-100,30.6,-83.6,44.7,-76.4Z" transform="translate(100 100)" />
        </svg>

        <svg class="svg-shape svg-shape-2" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="#764ba2" fill-opacity="0.08" d="M39.5,-65.5C51.4,-58.2,61.3,-47.3,68.4,-34.8C75.5,-22.3,79.8,-8.2,79.7,5.9C79.6,20,75.1,34.1,67.2,46.8C59.3,59.5,48,70.8,34.8,77.4C21.6,84,6.4,85.9,-8.6,84.8C-23.6,83.7,-38.4,79.6,-51.2,72.2C-64,64.8,-74.8,54.1,-81.2,41.2C-87.6,28.3,-89.6,13.2,-87.5,-0.8C-85.4,-14.8,-79.2,-27.7,-70.8,-39.2C-62.4,-50.7,-51.8,-60.8,-39.4,-67.9C-27,-75,-12.5,-79.1,0.9,-80.5C14.3,-81.9,27.6,-72.8,39.5,-65.5Z" transform="translate(100 100)" />
        </svg>

        <svg class="svg-shape svg-shape-3" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="#667eea" fill-opacity="0.05" d="M47.3,-81.7C61.1,-73.3,72.3,-60.4,79.8,-45.8C87.3,-31.2,91.1,-15.6,90.4,-0.4C89.7,14.8,84.5,29.6,76.8,43.2C69.1,56.8,59,69.2,46.2,77.2C33.4,85.2,18,88.8,2.8,84.3C-12.4,79.8,-27.6,67.2,-41.2,59.5C-54.8,51.8,-66.8,49,-75.6,41.7C-84.4,34.4,-90,22.6,-90.2,10.7C-90.4,-1.2,-85.2,-13.2,-77.8,-24.8C-70.4,-36.4,-60.8,-47.6,-48.6,-56.4C-36.4,-65.2,-21.6,-71.6,-5.8,-73.8C10,-76,27.5,-90.1,47.3,-81.7Z" transform="translate(100 100)" />
        </svg>
    </div>

    <div class="container position-relative" style="z-index: 2;">
        {{-- Section Header --}}
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                @if(!empty($subtitle))
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3 wow fadeInUp" style="font-weight: 600; letter-spacing: 1px;">
                        {{ $subtitle }}
                    </span>
                @endif

                @if(!empty($title))
                    <h2 class="section-title mb-3 wow fadeInUp" data-wow-delay="0.1s" style="font-size: 2.5rem; font-weight: 700; color: #1a1a2e;">
                        {{ $title }}
                    </h2>
                @endif

                @if(!empty($description))
                    <p class="section-description text-muted wow fadeInUp" data-wow-delay="0.2s" style="font-size: 1.125rem;">
                        {{ $description }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Programs Carousel --}}
        <div class="featured-programs-carousel wow fadeInUp" data-wow-delay="0.3s">
            <div class="swiper {{ $carouselId }}">
                <div class="swiper-wrapper">
                    @foreach($programs as $index => $program)
                        <div class="swiper-slide">
                            <div class="program-card">
                                <a href="{{ $program['slug'] ?? '#' }}" class="program-link text-decoration-none">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body p-4">
                                            {{-- Program Type Badge --}}
                                            <div class="mb-3">
                                                <span class="badge bg-gradient-primary text-white px-3 py-2">
                                                    {{ $program['programName'] ?? 'Program' }}
                                                </span>
                                            </div>

                                            {{-- Major Name --}}
                                            <h3 class="program-title h5 mb-3">
                                                {{ $program['majorName'] ?? 'Program Name' }}
                                            </h3>

                                            {{-- Program Details --}}
                                            <div class="program-details">
                                                @if($showDuration && !empty($program['courseDuration']))
                                                    <div class="detail-item d-flex align-items-center mb-2">
                                                        <i class="fas fa-clock text-primary me-2"></i>
                                                        <span class="text-muted">{{ $program['courseDuration'] }}</span>
                                                    </div>
                                                @endif

                                                @if($showPrice && !empty($program['courseFees']))
                                                    <div class="detail-item d-flex align-items-center mb-3">
                                                        <i class="fas fa-dollar-sign text-primary me-2"></i>
                                                        <span class="text-muted">${{ number_format($program['courseFees']) }}</span>
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Learn More Link --}}
                                            <div class="program-cta mt-3 pt-3">
                                                <span class="text-primary fw-semibold">
                                                    Learn More <i class="fas fa-arrow-right ms-1"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Navigation --}}
                <div class="swiper-button-next swiper-nav-{{ $carouselId }}"></div>
                <div class="swiper-button-prev swiper-nav-{{ $carouselId }}"></div>
                <div class="swiper-pagination swiper-pagination-{{ $carouselId }} mt-4"></div>
            </div>
        </div>

        {{-- View All Button --}}
        @if(!empty($viewAllUrl))
            <div class="text-center mt-5 wow fadeInUp" data-wow-delay="0.4s">
                <a href="{{ $viewAllUrl }}" class="btn btn-primary btn-lg px-5 py-3" style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }};">
                    {{ $viewAllText }} <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</section>

<style>
.featured-programs-section .svg-backgrounds {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 0;
    overflow: hidden;
    pointer-events: none;
}

.svg-shape {
    position: absolute;
    opacity: 0.6;
}

.svg-shape-1 {
    width: 400px;
    height: 400px;
    top: -100px;
    right: -100px;
    animation: float 20s ease-in-out infinite;
}

.svg-shape-2 {
    width: 350px;
    height: 350px;
    bottom: -80px;
    left: -80px;
    animation: float 25s ease-in-out infinite reverse;
}

.svg-shape-3 {
    width: 300px;
    height: 300px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: pulse 15s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0) rotate(0deg); }
    33% { transform: translate(30px, -30px) rotate(120deg); }
    66% { transform: translate(-20px, 20px) rotate(240deg); }
}

@keyframes pulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
    50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.3; }
}

.bg-gradient-primary {
    background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
}

.program-card .card {
    transition: all 0.3s ease;
    border-radius: 16px;
    height: 100%;
    background: white;
}

.program-card .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15) !important;
}

.program-title {
    color: #1a1a2e;
    font-weight: 600;
    line-height: 1.4;
    min-height: 50px;
}

.program-cta {
    border-top: 2px solid #f0f0f0;
    font-size: 0.875rem;
}

.program-link:hover .program-cta .text-primary {
    color: #667eea !important;
}

.program-details .detail-item {
    font-size: 0.875rem;
}

.badge {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.swiper-button-next,
.swiper-button-prev {
    color: #667eea;
    background: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.swiper-button-next:after,
.swiper-button-prev:after {
    font-size: 20px;
}

.swiper-button-next:hover,
.swiper-button-prev:hover {
    background: #667eea;
    color: white;
}

.swiper-pagination {
    position: relative;
    bottom: 0 !important;
    z-index: 10;
    padding-top: 20px;
}

.swiper-pagination-bullet {
    width: 12px;
    height: 12px;
    background: #667eea;
    opacity: 0.3;
    transition: all 0.3s ease;
}

.swiper-pagination-bullet-active {
    opacity: 1;
    width: 30px;
    border-radius: 6px;
    background: #667eea;
}

.featured-programs-section .btn-primary {
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.featured-programs-section .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    background-color: {{ $primaryHover }} !important;
    border-color: {{ $primaryHover }} !important;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.{{ $carouselId }}', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: {{ count($programs) > 3 ? 'true' : 'false' }},
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        speed: 800,
        effect: 'slide',
        pagination: {
            el: '.swiper-pagination-{{ $carouselId }}',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: '.swiper-nav-{{ $carouselId }}.swiper-button-next',
            prevEl: '.swiper-nav-{{ $carouselId }}.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 25,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 30,
            }
        }
    });
});
</script>
@else
{{-- Only show empty message on full page contexts, not when added as a section --}}
@if(!isset($hideEmptyMessage) || !$hideEmptyMessage)
<section class="featured-programs-section py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                @if(!empty($title))
                    <h2 class="section-title mb-3" style="font-size: 2rem; font-weight: 700; color: #1a1a2e;">
                        {{ $title }}
                    </h2>
                @endif
                @if(!empty($description))
                    <p class="text-muted mb-4">{{ $description }}</p>
                @endif
                <div class="p-4 bg-white rounded-3 shadow-sm">
                    <i class="fas fa-graduation-cap text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted mb-0">Programs will be displayed here when available.</p>
                    <small class="text-muted">Configure featured programs in the admin panel.</small>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
@endif
