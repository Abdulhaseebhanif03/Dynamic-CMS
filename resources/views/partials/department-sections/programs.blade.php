{{-- Department Programs Section --}}
@php
    // Handle heading from nested structure or direct keys
    $heading = $data['heading'] ?? [];
    $subtitle = $heading['subtitle'] ?? $data['subtitle'] ?? 'Our Programs';
    $title = $heading['title'] ?? $data['title'] ?? 'Featured Programs';
    $description = $data['description'] ?? '';
    $layout = $data['layout'] ?? 'grid';
    $itemsPerRow = $data['items_per_row'] ?? 3;
    $showTuition = $data['show_tuition'] ?? true;
    $showDuration = $data['show_duration'] ?? true;
    $ctaButton = $data['cta'] ?? $data['cta_button'] ?? [];

    // Programs come from API via featuredPrograms variable or data.programs
    $programs = $featuredPrograms ?? $data['programs'] ?? [];

    $colClass = match($itemsPerRow) {
        2 => 'col-lg-6',
        4 => 'col-lg-3 col-md-6',
        default => 'col-lg-4 col-md-6'
    };
@endphp

<div class="td_programs td_style_1">
    <div class="container">
        <div class="td_section_heading td_style_1 td_center td_mb_40">
            @if(!empty($subtitle))
            <p class="td_section_subtitle td_fs_18 td_semibold td_heading_color td_mb_6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                {{ $subtitle }}
            </p>
            @endif

            @if(!empty($title))
            <h2 class="td_section_title td_fs_48 td_mb_20 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                {!! $title !!}
            </h2>
            @endif

            @if(!empty($description))
            <p class="td_section_text wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.35s">
                {!! nl2br(e($description)) !!}
            </p>
            @endif
        </div>

        @if(!empty($programs))
            @if($layout === 'carousel')
            <div class="td_slider td_style_1 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.4s">
                <div class="td_slider_container">
                    <div class="td_slider_wrapper">
                        @foreach($programs as $program)
                        <div class="td_slider_slide">
                            @include('partials.department-sections.partials.program-card', ['program' => $program])
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="td_slider_pagination"></div>
            </div>
            @else
            <div class="row td_gap_y_30">
                @foreach($programs as $index => $program)
                <div class="{{ $colClass }}">
                    <div class="wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">
                        @include('partials.department-sections.partials.program-card', ['program' => $program])
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        @else
        <div class="text-center">
            <p class="td_body_color">No programs available at this time.</p>
        </div>
        @endif

        @if(!empty($ctaButton))
        <div class="td_programs_btn td_center td_mt_50 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s">
            <a href="{{ str_replace('{department_slug}', $department['endpoint'] ?? '', $ctaButton['url'] ?? '#') }}" class="td_btn td_style_1">
                <span class="td_btn_text">{{ $ctaButton['text'] ?? $ctaButton['label'] ?? 'View All Programs' }}</span>
                <span class="td_btn_icon"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>
        @endif
    </div>
</div>
