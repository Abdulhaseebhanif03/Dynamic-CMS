{{-- Stats Counter Section - Animated Number Counters --}}
@php
    // Accept both $section and $data
    $data = $section ?? $data ?? [];
    $subtitle = $data['subtitle'] ?? 'OUR ACHIEVEMENTS';
    $title = $data['title'] ?? 'Success in Numbers';
    $description = $data['description'] ?? 'Real results that speak for themselves';
    $stats = $data['stats'] ?? $data['items'] ?? [];
    $columns = $data['columns'] ?? 4;
    $style = $data['style'] ?? 'with-icons'; // with-icons, minimal, bordered
    $backgroundStyle = $data['background_style'] ?? 'gradient'; // gradient, solid, transparent
@endphp

<section class="td_stats_section td_style_1 td_stats_{{ $style }} td_bg_{{ $backgroundStyle }}" style="{{ $styles ?? '' }}">
    <div class="td_stats_overlay"></div>
    <div class="td_height_112 td_height_lg_75"></div>
    <div class="container">
        <div class="td_section_heading td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
            <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
                {{ $subtitle }}
            </p>
            <h2 class="td_section_title td_fs_48 td_mb_15">
                {{ $title }}
            </h2>
            <p class="td_section_subtitle td_fs_18 td_mb_0">
                {{ $description }}
            </p>
        </div>

        <div class="td_height_50 td_height_lg_50"></div>

        <div class="row g-4 justify-content-center">
            @forelse($stats as $index => $stat)
                <div class="col-lg-{{ 12 / $columns }} col-md-6 col-sm-6">
                    <div class="td_stat_card td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">
                        @if($style === 'with-icons' && !empty($stat['icon']))
                            <div class="td_stat_icon td_accent_color td_mb_20">
                                @if(str_starts_with($stat['icon'], 'fa-'))
                                    <i class="fas {{ $stat['icon'] }} td_fs_48"></i>
                                @elseif(view()->exists('svg.' . $stat['icon']))
                                    @include('svg.' . $stat['icon'])
                                @else
                                    <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="25" cy="25" r="20" stroke="currentColor" stroke-width="3" fill="none"/>
                                        <path d="M25 15v20M15 25h20" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                @endif
                            </div>
                        @endif

                        <div class="td_stat_number td_fs_56 td_bold td_mb_10" data-count="{{ $stat['number'] ?? 0 }}">
                            <span class="td_counter" data-target="{{ $stat['number'] ?? 0 }}">0</span>{{ $stat['suffix'] ?? '' }}
                        </div>

                        <h3 class="td_stat_title td_fs_20 td_semibold td_mb_5">
                            {{ $stat['title'] ?? 'Stat Title' }}
                        </h3>

                        @if(!empty($stat['description']))
                            <p class="td_stat_description td_fs_14 td_opacity_7 td_mb_0">
                                {{ $stat['description'] }}
                            </p>
                        @endif
                    </div>
                </div>
            @empty
                @for($i = 0; $i < 4; $i++)
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="td_stat_card td_style_1 text-center td_placeholder">
                            <div class="td_stat_icon_placeholder td_mb_20"></div>
                            <div class="td_placeholder_line td_large td_mb_10"></div>
                            <div class="td_placeholder_line td_mb_5" style="width: 60%; margin-left: auto; margin-right: auto;"></div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
    <div class="td_height_120 td_height_lg_80"></div>
</section>

<style>
.td_stats_section {
    position: relative;
}

.td_bg_gradient {
    background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
}

.td_bg_gradient .td_section_subtitle_up,
.td_bg_gradient .td_section_title,
.td_bg_gradient .td_section_subtitle,
.td_bg_gradient .td_stat_number,
.td_bg_gradient .td_stat_title,
.td_bg_gradient .td_stat_description {
    color: white !important;
}

.td_bg_gradient .td_section_subtitle_up {
    color: var(--td-accent-color, #f59e0b) !important;
}

.td_bg_solid {
    background: var(--td-accent-bg, #f8fafc);
}

.td_bg_transparent {
    background: transparent;
}

.td_stats_overlay {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 50% 50%, rgba(255,255,255,0.05) 0%, transparent 70%);
    pointer-events: none;
}

.td_stat_card {
    padding: 35px 25px;
    border-radius: 16px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.td_stats_bordered .td_stat_card {
    border: 2px solid #e2e8f0;
    background: white;
}

.td_stats_with-icons .td_stat_card {
    background: rgba(255,255,255,0.05);
}

.td_stats_minimal .td_stat_card {
    background: transparent;
    padding: 25px 15px;
}

.td_stat_card::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 0;
    background: var(--td-accent-color, #f59e0b);
    transition: height 0.3s ease;
    opacity: 0.1;
}

.td_stat_card:hover::before {
    height: 100%;
}

.td_stat_card:hover {
    transform: translateY(-10px);
}

.td_stats_bordered .td_stat_card:hover {
    border-color: var(--td-accent-color, #f59e0b);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.td_stat_icon {
    display: flex;
    justify-content: center;
    align-items: center;
}

.td_stat_icon svg,
.td_stat_icon i {
    transition: all 0.3s ease;
}

.td_stat_card:hover .td_stat_icon svg,
.td_stat_card:hover .td_stat_icon i {
    transform: scale(1.15) rotate(5deg);
}

.td_stat_number {
    color: var(--td-heading-color, #1e293b);
    line-height: 1;
    font-weight: 700;
    position: relative;
    z-index: 1;
}

.td_bg_gradient .td_stat_number {
    color: white;
}

.td_stat_title {
    color: var(--td-heading-color, #1e293b);
    position: relative;
    z-index: 1;
}

.td_stat_description {
    color: var(--td-body-color, #475569);
    position: relative;
    z-index: 1;
}

/* Counter animation */
.td_counter {
    display: inline-block;
}

/* Placeholder styles */
.td_stat_card.td_placeholder {
    animation: pulse 1.5s ease-in-out infinite;
}

.td_stat_icon_placeholder {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e2e8f0;
    margin: 0 auto;
}

.td_placeholder_line {
    height: 14px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 10px;
}

.td_placeholder_line.td_large {
    height: 50px;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 767px) {
    .td_stat_number {
        font-size: 40px;
    }

    .td_stat_card {
        padding: 25px 15px;
    }
}
</style>

<script>
// Counter animation script
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.td_counter');

    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000; // 2 seconds
        const steps = 60;
        const increment = target / steps;
        let current = 0;
        const stepDuration = duration / steps;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                counter.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                counter.textContent = Math.floor(current).toLocaleString();
            }
        }, stepDuration);
    };

    // Intersection Observer for triggering animation when in view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                entry.target.classList.add('animated');
                animateCounter(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
});
</script>
