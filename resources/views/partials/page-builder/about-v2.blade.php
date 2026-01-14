{{-- About Section V2 - Page Builder Compatible --}}
@php
    $data = $section ?? $data ?? [];
    $image = $data['image'] ?? 'assets/img/home_2/about_img_1.jpg';
    $subtitle = $data['subtitle'] ?? 'About Us';
    $title = $data['title'] ?? 'Who We Are';
    $description = $data['description'] ?? 'Add your about content here.';
    $btnText = $data['btn_text'] ?? '';
    $btnLink = $data['btn_link'] ?? '#';
@endphp

<section class="td_about td_style_2">
    <div class="container">
        <div class="row td_gap_y_40 align-items-center">
            <div class="col-lg-6">
                <div class="td_about_img wow fadeInLeft" data-wow-duration="0.9s" data-wow-delay="0.25s">
                    <img src="{{ asset($image) }}" alt="{{ $title }}">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="td_section_heading td_style_1">
                    @if($subtitle)
                        <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10">
                            {{ $subtitle }}
                        </p>
                    @endif

                    @if($title)
                        <h2 class="td_section_title td_fs_48 mb-0">
                            {!! $title !!}
                        </h2>
                    @endif
                </div>

                @if($description)
                    <div class="td_height_15"></div>
                    <p class="td_opacity_7">{{ $description }}</p>
                @endif

                @if($btnText)
                    <div class="td_height_25"></div>
                    <a href="{{ $btnLink }}" class="td_btn td_style_1 td_radius_10 td_medium">
                        <span class="td_btn_in td_white_color td_accent_bg">
                            <span>{{ $btnText }}</span>
                            <svg width="19" height="12" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.5303 6.53033C18.8232 6.23744 18.8232 5.76256 18.5303 5.46967L13.7574 0.696699C13.4645 0.403806 12.9896 0.403806 12.6967 0.696699C12.4038 0.989593 12.4038 1.46447 12.6967 1.75736L16.9393 6L12.6967 10.2426C12.4038 10.5355 12.4038 11.0104 12.6967 11.3033C12.9896 11.5962 13.4645 11.5962 13.7574 11.3033L18.5303 6.53033ZM0 6.75H18V5.25H0V6.75Z" fill="currentColor"/>
                            </svg>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
