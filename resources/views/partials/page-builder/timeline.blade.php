{{-- Timeline Section - History/Process/Journey Display --}}
@php
    // Accept both $section and $data
    $data = $section ?? $data ?? [];
    $subtitle = $data['subtitle'] ?? 'OUR JOURNEY';
    $title = $data['title'] ?? 'Our Story Through the Years';
    $description = $data['description'] ?? 'Milestones that shaped who we are today';
    $items = $data['items'] ?? [];
    $style = $data['style'] ?? 'vertical'; // vertical, horizontal, zigzag
    $showYear = $data['show_year'] ?? true;
@endphp

<section class="td_timeline_section td_style_1 td_timeline_{{ $style }}" style="{{ $styles ?? '' }}">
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

        <div class="td_height_60 td_height_lg_50"></div>

        <div class="td_timeline_wrapper">
            @forelse($items as $index => $item)
                <div class="td_timeline_item {{ $index % 2 === 0 ? 'td_left' : 'td_right' }} wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">
                    <div class="td_timeline_content">
                        @if($showYear && !empty($item['year']))
                            <div class="td_timeline_year td_accent_color">
                                <span class="td_year_badge">{{ $item['year'] }}</span>
                            </div>
                        @endif

                        <div class="td_timeline_card">
                            @if(!empty($item['icon']))
                                <div class="td_timeline_icon td_accent_bg td_white_color">
                                    @if(str_starts_with($item['icon'], 'fa-'))
                                        <i class="fas {{ $item['icon'] }} td_fs_24"></i>
                                    @elseif(view()->exists('svg.' . $item['icon']))
                                        @include('svg.' . $item['icon'])
                                    @else
                                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="15" cy="15" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                                            <path d="M15 10v10M10 15h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @endif
                                </div>
                            @endif

                            @if(!empty($item['image']))
                                <div class="td_timeline_image td_mb_20">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] ?? '' }}" class="td_img_fluid">
                                </div>
                            @endif

                            <h3 class="td_timeline_title td_fs_24 td_semibold td_mb_12">
                                {{ $item['title'] ?? 'Timeline Event' }}
                            </h3>

                            @if(!empty($item['subtitle']))
                                <p class="td_timeline_subtitle td_fs_14 td_accent_color td_semibold td_mb_12 text-uppercase td_spacing_1">
                                    {{ $item['subtitle'] }}
                                </p>
                            @endif

                            @if(!empty($item['description']))
                                <p class="td_timeline_description td_fs_16 td_opacity_7 td_mb_0">
                                    {{ $item['description'] }}
                                </p>
                            @endif

                            @if(!empty($item['link']))
                                <div class="td_height_15"></div>
                                <a href="{{ $item['link'] }}" class="td_timeline_link td_fs_16 td_semibold td_accent_color">
                                    Read More
                                    <svg width="16" height="12" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-left: 6px;">
                                        <path d="M18.5303 6.53033C18.8232 6.23744 18.8232 5.76256 18.5303 5.46967L13.7574 0.696699C13.4645 0.403806 12.9896 0.403806 12.6967 0.696699C12.4038 0.989593 12.4038 1.46447 12.6967 1.75736L16.9393 6L12.6967 10.2426C12.4038 10.5355 12.4038 11.0104 12.6967 11.3033C12.9896 11.5962 13.4645 11.5962 13.7574 11.3033L18.5303 6.53033ZM0 6.75H18V5.25H0V6.75Z" fill="currentColor"/>
                                    </svg>
                                </a>
                            @endif
                        </div>

                        <div class="td_timeline_dot"></div>
                    </div>
                </div>
            @empty
                @for($i = 0; $i < 4; $i++)
                    <div class="td_timeline_item {{ $i % 2 === 0 ? 'td_left' : 'td_right' }} td_placeholder">
                        <div class="td_timeline_content">
                            <div class="td_timeline_year">
                                <span class="td_year_badge">----</span>
                            </div>
                            <div class="td_timeline_card">
                                <div class="td_placeholder_line td_mb_12" style="width: 70%;"></div>
                                <div class="td_placeholder_line td_mb_10"></div>
                                <div class="td_placeholder_line" style="width: 90%;"></div>
                            </div>
                            <div class="td_timeline_dot"></div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
    <div class="td_height_120 td_height_lg_80"></div>
</section>

<style>
.td_timeline_section {
    background: var(--td-light-bg, #f8fafc);
    position: relative;
}

.td_timeline_wrapper {
    position: relative;
    max-width: 1000px;
    margin: 0 auto;
}

/* Vertical style (default) */
.td_timeline_vertical .td_timeline_wrapper::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, var(--td-accent-color, #f59e0b) 0%, var(--td-primary-color, #2563eb) 100%);
    transform: translateX(-50%);
}

.td_timeline_item {
    position: relative;
    width: 100%;
    margin-bottom: 50px;
}

.td_timeline_content {
    display: flex;
    align-items: center;
    gap: 30px;
}

.td_timeline_vertical .td_timeline_item.td_left .td_timeline_content {
    flex-direction: row;
    justify-content: flex-end;
}

.td_timeline_vertical .td_timeline_item.td_right .td_timeline_content {
    flex-direction: row-reverse;
    justify-content: flex-end;
}

.td_timeline_year {
    flex-shrink: 0;
}

.td_year_badge {
    display: inline-block;
    background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 18px;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.td_timeline_card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    width: calc(50% - 40px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    position: relative;
}

.td_timeline_card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    border-color: var(--td-accent-color, #f59e0b);
}

.td_timeline_icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.td_timeline_image {
    border-radius: 12px;
    overflow: hidden;
}

.td_timeline_image img {
    width: 100%;
    height: auto;
    display: block;
}

.td_timeline_dot {
    position: absolute;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: white;
    border: 4px solid var(--td-accent-color, #f59e0b);
    box-shadow: 0 0 0 4px white, 0 0 0 6px var(--td-accent-color, #f59e0b);
    z-index: 2;
}

.td_timeline_vertical .td_timeline_item .td_timeline_dot {
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
}

.td_timeline_title {
    color: var(--td-heading-color, #1e293b);
}

.td_timeline_description {
    color: var(--td-body-color, #475569);
    line-height: 1.7;
}

.td_timeline_link {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    transition: gap 0.3s ease;
}

.td_timeline_link:hover {
    gap: 10px;
}

/* Horizontal style */
.td_timeline_horizontal .td_timeline_wrapper {
    display: flex;
    overflow-x: auto;
    gap: 30px;
    padding-bottom: 20px;
}

.td_timeline_horizontal .td_timeline_wrapper::before {
    display: none;
}

.td_timeline_horizontal .td_timeline_item {
    flex-shrink: 0;
    width: 350px;
    margin-bottom: 0;
}

.td_timeline_horizontal .td_timeline_content {
    flex-direction: column;
}

.td_timeline_horizontal .td_timeline_card {
    width: 100%;
}

.td_timeline_horizontal .td_timeline_dot {
    display: none;
}

/* Zigzag style */
.td_timeline_zigzag .td_timeline_wrapper::before {
    left: 50%;
    transform: translateX(-50%);
}

/* Placeholder styles */
.td_timeline_item.td_placeholder {
    animation: pulse 1.5s ease-in-out infinite;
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

/* Responsive */
@media (max-width: 991px) {
    .td_timeline_vertical .td_timeline_wrapper::before {
        left: 30px;
    }

    .td_timeline_vertical .td_timeline_item .td_timeline_content {
        flex-direction: row !important;
        justify-content: flex-start !important;
        padding-left: 60px;
    }

    .td_timeline_vertical .td_timeline_item .td_timeline_dot {
        left: 30px;
        transform: translateY(-50%);
    }

    .td_timeline_year {
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
    }

    .td_timeline_card {
        width: 100%;
    }

    .td_timeline_horizontal .td_timeline_item {
        width: 300px;
    }
}

@media (max-width: 767px) {
    .td_timeline_card {
        padding: 20px;
    }

    .td_timeline_title {
        font-size: 20px;
    }

    .td_year_badge {
        font-size: 14px;
        padding: 6px 12px;
    }

    .td_timeline_horizontal .td_timeline_item {
        width: 280px;
    }
}
</style>
