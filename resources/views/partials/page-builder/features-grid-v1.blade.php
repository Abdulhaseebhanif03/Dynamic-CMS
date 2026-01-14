{{-- Features Grid V1 - Icon-based Feature Showcase --}}
@php
    $data = $section ?? $data ?? [];
    $subtitle = $data['subtitle'] ?? 'WHY CHOOSE US';
    $title = $data['title'] ?? 'Our Amazing Features';
    $description = $data['description'] ?? 'Discover what makes us stand out from the rest';
    $features = $data['features'] ?? [];
    $columns = $data['columns'] ?? 3;
    $style = $data['style'] ?? 'icon-top'; // icon-top, icon-left, minimal
@endphp

<section class="td_features_section td_style_1 td_features_{{ $style }}" style="{{ $styles ?? '' }}">
    <div class="td_height_112 td_height_lg_75"></div>
    <div class="container">
        <div class="td_section_heading td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
            <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
                {{ $subtitle }}
            </p>
            <h2 class="td_section_title td_fs_48 mb-0">
                {{ $title }}
            </h2>
            <p class="td_section_subtitle td_fs_18 mb-0">
                {{ $description }}
            </p>
        </div>

        <div class="td_height_50 td_height_lg_50"></div>

        <div class="row g-4">
            @forelse($features as $index => $feature)
                <div class="col-lg-{{ 12 / $columns }} col-md-6">
                    <div class="td_feature_card td_style_1 wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">
                        @if(!empty($feature['icon']))
                            <div class="td_feature_icon td_accent_color td_mb_20">
                                @if(str_starts_with($feature['icon'], 'fa-'))
                                    <i class="fas {{ $feature['icon'] }} td_fs_48"></i>
                                @elseif(view()->exists('svg.' . $feature['icon']))
                                    @include('svg.' . $feature['icon'])
                                @else
                                    <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect width="60" height="60" rx="12" fill="currentColor" opacity="0.1"/>
                                        <path d="M30 15L35 25H25L30 15Z M30 35L35 45H25L30 35Z M15 30L25 35V25L15 30Z M45 30L35 35V25L45 30Z" fill="currentColor"/>
                                    </svg>
                                @endif
                            </div>
                        @endif

                        <h3 class="td_feature_title td_fs_24 td_semibold td_mb_15">
                            {{ $feature['title'] ?? 'Feature Title' }}
                        </h3>

                        @if(!empty($feature['description']))
                            <p class="td_feature_text td_fs_16 td_opacity_7 td_mb_0">
                                {{ $feature['description'] }}
                            </p>
                        @endif

                        @if(!empty($feature['link']))
                            <div class="td_height_15"></div>
                            <a href="{{ $feature['link'] }}" class="td_feature_link td_fs_16 td_semibold td_accent_color">
                                Learn More
                                <svg width="16" height="12" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-left: 8px;">
                                    <path d="M18.5303 6.53033C18.8232 6.23744 18.8232 5.76256 18.5303 5.46967L13.7574 0.696699C13.4645 0.403806 12.9896 0.403806 12.6967 0.696699C12.4038 0.989593 12.4038 1.46447 12.6967 1.75736L16.9393 6L12.6967 10.2426C12.4038 10.5355 12.4038 11.0104 12.6967 11.3033C12.9896 11.5962 13.4645 11.5962 13.7574 11.3033L18.5303 6.53033ZM0 6.75H18V5.25H0V6.75Z" fill="currentColor"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                @for($i = 0; $i < 3; $i++)
                    <div class="col-lg-4 col-md-6">
                        <div class="td_feature_card td_style_1 td_placeholder">
                            <div class="td_feature_icon_placeholder td_mb_20"></div>
                            <div class="td_placeholder_line td_mb_15" style="width: 70%;"></div>
                            <div class="td_placeholder_line td_mb_10"></div>
                            <div class="td_placeholder_line" style="width: 90%;"></div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
    <div class="td_height_120 td_height_lg_80"></div>
</section>

<style>
.td_features_section {
    position: relative;
    background: var(--td-light-bg, #ffffff);
}

.td_feature_card {
    background: white;
    border-radius: 16px;
    padding: 35px 30px;
    height: 100%;
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
}

.td_feature_card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    border-color: var(--td-accent-color, #f59e0b);
}

.td_features_icon-top .td_feature_card {
    text-align: center;
}

.td_features_icon-top .td_feature_icon {
    display: flex;
    justify-content: center;
}

.td_features_icon-left .td_feature_card {
    display: flex;
    gap: 20px;
}

.td_features_icon-left .td_feature_icon {
    flex-shrink: 0;
}

.td_features_icon-left .td_feature_content {
    flex: 1;
}

.td_features_minimal .td_feature_card {
    background: transparent;
    border: none;
    padding: 20px;
    box-shadow: none;
}

.td_features_minimal .td_feature_card:hover {
    transform: translateY(-3px);
    box-shadow: none;
}

.td_feature_icon {
    position: relative;
}

.td_feature_icon svg,
.td_feature_icon i {
    transition: all 0.3s ease;
}

.td_feature_card:hover .td_feature_icon svg,
.td_feature_card:hover .td_feature_icon i {
    transform: scale(1.1) rotate(5deg);
}

.td_feature_title {
    color: var(--td-heading-color, #1e293b);
    transition: color 0.3s ease;
}

.td_feature_card:hover .td_feature_title {
    color: var(--td-accent-color, #f59e0b);
}

.td_feature_text {
    color: var(--td-body-color, #475569);
    line-height: 1.7;
}

.td_feature_link {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.td_feature_link:hover {
    gap: 12px;
}

/* Placeholder styles */
.td_feature_card.td_placeholder {
    animation: pulse 1.5s ease-in-out infinite;
}

.td_feature_icon_placeholder {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: #e2e8f0;
    margin: 0 auto;
}

.td_placeholder_line {
    height: 14px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 10px;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 991px) {
    .td_feature_card {
        padding: 25px 20px;
    }
}

@media (max-width: 767px) {
    .td_features_icon-left .td_feature_card {
        flex-direction: column;
        text-align: center;
    }

    .td_features_icon-left .td_feature_icon {
        margin: 0 auto;
    }
}
</style>
