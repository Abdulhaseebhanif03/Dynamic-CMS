{{-- Department About Section --}}
@php
    $subtitle = $data['subtitle'] ?? 'About The College';
    $title = $data['title'] ?? $department['h2'] ?? '';
    $description = $data['text'] ?? $data['description'] ?? $department['h2_description'] ?? '';
    $image = $data['image'] ?? 'assets/img/home_1/about_img_1.jpg';
    $image2 = $data['image_2'] ?? 'assets/img/home_1/about_img_2.jpg';
    $showVideo = $data['show_video'] ?? false;
    $videoUrl = $data['video_url'] ?? '';
    $ctaButton = $data['cta_button'] ?? [];
@endphp

<div class="td_about td_style_1">
    <div class="container">
        <div class="row td_gap_y_60 td_row_reverse">
            <div class="col-lg-6">
                <div class="td_about_thumb_wrap td_about_thumb_wrap_1">
                    <div class="td_about_thumb_1 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
                        <img src="{{ asset($image) }}" alt="{{ $title }}">
                    </div>
                    <div class="td_about_thumb_2 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.35s">
                        <img src="{{ asset($image2) }}" alt="{{ $title }}">
                    </div>

                    @if($showVideo && !empty($videoUrl))
                    <div class="td_about_video_btn wow zoomIn" data-wow-duration="1s" data-wow-delay="0.4s">
                        <a href="{{ $videoUrl }}" class="td_video_open td_center td_rounded_bg_1 td_white_color">
                            <span class="td_btn_anim"></span>
                            <i class="fa-solid fa-play"></i>
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                <div class="td_about_content">
                    <div class="td_section_heading td_style_1">
                        <p class="td_section_subtitle td_fs_18 td_semibold td_heading_color td_mb_6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                            {{ $subtitle }}
                        </p>
                        <h2 class="td_section_title td_fs_48 td_mb_20 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                            {!! $title !!}
                        </h2>
                        <p class="td_section_text wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.35s">
                            {!! nl2br(e($description)) !!}
                        </p>
                    </div>

                    @if(!empty($ctaButton))
                    <div class="td_about_btn td_mt_30 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.4s">
                        <a href="{{ $ctaButton['url'] ?? '#' }}" class="td_btn td_style_1">
                            <span class="td_btn_text">{{ $ctaButton['label'] ?? 'Learn More' }}</span>
                            <span class="td_btn_icon"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
