{{-- Program Hero Section - Left Aligned with Side Icons --}}
@php
    $showBreadcrumb = $settings['show_breadcrumb'] ?? true;
    $showStats = $settings['show_stats'] ?? true;
    $showCta = $settings['show_cta_buttons'] ?? true;
    $primaryCta = $content['primary_cta'] ?? ['label' => 'Apply Now', 'url' => $registrationUrl ?? '/students-registrations'];
    $secondaryCta = $content['secondary_cta'] ?? ['label' => 'View Tuition', 'url' => '#tuition'];

    // Background image - can be set from admin or use default
    $backgroundImage = $content['background_image'] ?? $settings['background_image'] ?? 'assets/img/home_1/hero_bg_1.jpg';
    $hasBackground = !empty($backgroundImage);
@endphp

<section class="td_hero td_style_1 td_heading_bg td_bg_filed"
    @if($hasBackground) data-src="{{ asset($backgroundImage) }}" @endif>

    <div class="container">
        <div class="row">
            <div class="col-xl-9 col-lg-10">
                <div class="td_hero_text wow fadeInRight" data-wow-duration="0.9s" data-wow-delay="0.35s">
                    {{-- Breadcrumb --}}
                    @if($showBreadcrumb)
                    <nav class="program-breadcrumb td_mb_20">
                        <a href="/">Home</a>
                        <span class="separator">›</span>
                        <a href="/{{ $department['endpoint'] ?? '#' }}">{{ $program['schoolName'] ?? 'Department' }}</a>
                        <span class="separator">›</span>
                        <a href="/{{ $department['endpoint'] ?? '#' }}/academics">Programs</a>
                        <span class="separator">›</span>
                        <span class="current">{{ Str::limit($program['majorName'] ?? 'Program', 40) }}</span>
                    </nav>
                    @endif

                    {{-- Program Type Badge --}}
                    @if($settings['show_program_badge'] ?? true)
                    <p class="td_hero_subtitle_up td_fs_18 td_white_color td_spacing_1 td_semibold text-uppercase td_mb_12 td_opacity_9">
                        <i class="fas fa-graduation-cap me-2"></i>{{ $program['programName'] ?? 'Program' }}
                    </p>
                    @endif

                    {{-- Program Title --}}
                    <h1 class="td_hero_title td_white_color td_mb_20" style="font-size: clamp(32px, 5vw, 56px); line-height: 1.2;">
                        {{ $program['h1'] ?? $program['majorName'] ?? 'Program Details' }}
                    </h1>

                    {{-- Program Description --}}
                    @if(!empty($program['h2Description']))
                    <p class="td_hero_subtitle td_fs_18 td_white_color td_opacity_8 td_mb_30" style="max-width: 650px; line-height: 1.7;">
                        {{ Str::limit($program['h2Description'], 200) }}
                    </p>
                    @endif

                    {{-- CTA Buttons --}}
                    @if($showCta)
                    <div class="td_btns_group">
                        @if(!empty($primaryCta['label']))
                        <a href="{{ $primaryCta['url'] }}" class="td_btn td_style_1 td_radius_10 td_medium">
                            <span class="td_btn_in td_white_color td_accent_bg">
                                <span><i class="{{ $primaryCta['icon'] ?? 'fas fa-paper-plane' }} me-2"></i>{{ $primaryCta['label'] }}</span>
                                <svg width="19" height="12" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18.5303 6.53033C18.8232 6.23744 18.8232 5.76256 18.5303 5.46967L13.7574 0.696699C13.4645 0.403806 12.9896 0.403806 12.6967 0.696699C12.4038 0.989593 12.4038 1.46447 12.6967 1.75736L16.9393 6L12.6967 10.2426C12.4038 10.5355 12.4038 11.0104 12.6967 11.3033C12.9896 11.5962 13.4645 11.5962 13.7574 11.3033L18.5303 6.53033ZM0 6.75H18V5.25H0V6.75Z" fill="currentColor"/>
                                </svg>
                            </span>
                        </a>
                        @endif
                        @if(!empty($secondaryCta['label']))
                        <a href="#tuition" class="td_btn td_style_1 td_radius_10 td_medium tuition-tab-link">
                            <span class="td_btn_in td_white_color td_accent_bg">
                                <span><i class="{{ $secondaryCta['icon'] ?? 'fas fa-dollar-sign' }} me-2"></i>{{ $secondaryCta['label'] }}</span>
                            </span>
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Animated Side Lines (Icons) --}}
    <div class="td_lines">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
</section>

{{-- Quick Stats Section --}}
@if($showStats && (isset($program['overview']) || isset($program['admissionAndEligibility']) || isset($program['tutionFee'])))
@php
    $duration = $program['overview']['courseDuration'] ?? ($program['admissionAndEligibility']['courseDuration'] ?? 'N/A');
    $courses = $program['overview']['totalCourses'] ?? ($program['admissionAndEligibility']['coursesOffered'] ?? 'N/A');
    $credits = $program['overview']['totalCreditHours'] ?? ($program['admissionAndEligibility']['creditHours'] ?? 'N/A');
    $cost = isset($program['tutionFee']['totalEstimatedFees']) ? '$' . number_format($program['tutionFee']['totalEstimatedFees']) : 'N/A';
@endphp
<section class="program-stats-section">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <div class="col-lg-3 col-md-6 col-6">
                <div class="program-stat-card wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.1s">
                    <i class="fas fa-clock"></i>
                    <h4>{{ $duration }}</h4>
                    <p>Duration</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="program-stat-card wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.2s">
                    <i class="fas fa-book-open"></i>
                    <h4>{{ $courses }}</h4>
                    <p>Total Courses</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="program-stat-card wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <i class="fas fa-certificate"></i>
                    <h4>{{ $credits }}</h4>
                    <p>Credit Hours</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="program-stat-card wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.4s">
                    <i class="fas fa-dollar-sign"></i>
                    <h4>{{ $cost }}</h4>
                    <p>Total Cost</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<style>
/* Hero Section Alignment Fix */
.td_hero.td_style_1 {
    height: calc(100vh - 65px);
    min-height: 700px;
    max-height: 1100px;
    position: relative;
    padding-top: 20px;
    display: flex;
    flex-direction: row;
    align-items: center;
}

/* Program Hero Breadcrumb Styling */
.program-breadcrumb {
    font-size: 14px;
    font-weight: 500;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0;
}
.program-breadcrumb a {
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    transition: color 0.3s ease;
}
.program-breadcrumb a:hover {
    color: #fff;
    text-decoration: underline;
}
.program-breadcrumb .separator {
    color: rgba(255,255,255,0.5);
    margin: 0 10px;
    font-weight: 300;
}
.program-breadcrumb .current {
    color: #fff;
    font-weight: 600;
}

/* Hero Title Constraints */
.td_hero .td_hero_title {
    word-wrap: break-word;
    overflow-wrap: break-word;
}

/* Stats Section */
.program-stats-section {
    background: #f8f9fa;
    padding: 30px 0;
}

.program-stat-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px 15px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
}
.program-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.program-stat-card i {
    font-size: 28px;
    color: var(--td-accent-color, #b30909);
    margin-bottom: 12px;
    display: block;
}
.program-stat-card h4 {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 5px;
}
.program-stat-card p {
    font-size: 13px;
    color: #666;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Responsive */
@media (max-width: 991px) {
    .program-breadcrumb {
        font-size: 13px;
    }
    .program-breadcrumb .separator {
        margin: 0 6px;
    }
}

@media (max-width: 575px) {
    .program-breadcrumb {
        font-size: 12px;
    }
    .program-breadcrumb .separator {
        margin: 0 5px;
    }
    .program-stat-card {
        padding: 20px 10px;
    }
    .program-stat-card i {
        font-size: 22px;
    }
    .program-stat-card h4 {
        font-size: 16px;
    }
    .program-stat-card p {
        font-size: 11px;
    }
}
</style>
