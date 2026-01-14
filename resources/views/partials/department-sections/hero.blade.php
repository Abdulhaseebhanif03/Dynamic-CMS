{{-- Department Hero Section --}}
@php
    $bgImage = $data['bg'] ?? $data['background_image'] ?? 'assets/img/others/page_heading_bg.jpg';
    $showShapes = $data['show_shapes'] ?? true;
    $showBreadcrumb = $data['show_breadcrumb'] ?? true;
    $title = $data['title'] ?? $department['h1'] ?? $department['school_name'] ?? '';
    $description = $data['text'] ?? $data['description'] ?? $department['h1_description'] ?? '';
    $ctaButtons = $data['cta_buttons'] ?? [];
    $overlayOpacity = $styles['overlay_opacity'] ?? '0.7';
@endphp

<div class="td_page_heading td_center td_bg_filed td_hob360" data-src="{{ asset($bgImage) }}">
    <div class="td_page_heading_overlay" style="background: rgba(0,0,0,{{ $overlayOpacity }});"></div>

    @if($showShapes)
    <div class="td_page_heading_shape_1">
        <img src="{{ asset('assets/img/others/page_heading_shape_1.svg') }}" alt="">
    </div>
    <div class="td_page_heading_shape_2">
        <img src="{{ asset('assets/img/others/page_heading_shape_2.svg') }}" alt="">
    </div>
    <div class="td_page_heading_shape_3">
        <img src="{{ asset('assets/img/others/page_heading_shape_3.svg') }}" alt="">
    </div>
    <div class="td_page_heading_shape_4">
        <img src="{{ asset('assets/img/others/page_heading_shape_4.svg') }}" alt="">
    </div>
    <div class="td_page_heading_shape_5">
        <img src="{{ asset('assets/img/others/page_heading_shape_5.svg') }}" alt="">
    </div>
    @endif

    <div class="container">
        <div class="td_page_heading_in">
            @if($showBreadcrumb)
            <ol class="td_page_breadcrumb td_mp0 td_flex_center td_fs_18 td_heading_color">
                <li><a href="{{ url('/') }}">{{ $data['breadcrumb_home'] ?? 'Home' }}</a></li>
                <li><a href="{{ url('/departments') }}">Departments</a></li>
                <li>{{ $department['school_name'] ?? '' }}</li>
            </ol>
            @endif

            <h1 class="td_page_heading_title td_fs_64 td_mb_10 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                {!! $title !!}
            </h1>

            @if(!empty($description))
            <p class="td_page_heading_text td_fs_18 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                {!! nl2br(e($description)) !!}
            </p>
            @endif

            @if(!empty($ctaButtons))
            <div class="td_hero_btns td_mt_30 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.4s">
                @foreach($ctaButtons as $btn)
                <a href="{{ $btn['url'] ?? '#' }}" class="td_btn td_style_1 {{ ($btn['style'] ?? 'primary') === 'secondary' ? 'td_btn_secondary' : '' }}">
                    <span class="td_btn_text">{{ $btn['label'] ?? 'Learn More' }}</span>
                    <span class="td_btn_icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
