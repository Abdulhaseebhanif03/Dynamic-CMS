{{-- Department CTA Section --}}
@php
    $title = $data['title'] ?? 'Ready to Start Your Journey?';
    $description = $data['description'] ?? '';
    $buttons = $data['buttons'] ?? [];
    $bgImage = $data['background_image'] ?? '';
    $overlayOpacity = $styles['overlay_opacity'] ?? '0.8';
@endphp

<div class="td_cta td_style_1 td_center {{ !empty($bgImage) ? 'td_bg_filed' : '' }}" @if(!empty($bgImage)) data-src="{{ asset($bgImage) }}" @endif>
    @if(!empty($bgImage))
    <div class="td_cta_overlay" style="background: rgba(0,0,0,{{ $overlayOpacity }});"></div>
    @endif

    <div class="container">
        <div class="td_cta_content position-relative">
            <h2 class="td_cta_title td_fs_48 td_bold td_mb_20 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s" style="color: inherit;">
                {!! $title !!}
            </h2>

            @if(!empty($description))
            <p class="td_cta_text td_fs_18 td_mb_30 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s" style="color: inherit; opacity: 0.9;">
                {!! nl2br(e($description)) !!}
            </p>
            @endif

            @if(!empty($buttons))
            <div class="td_cta_btns wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.4s">
                @foreach($buttons as $btn)
                <a href="{{ $btn['url'] ?? '#' }}" class="td_btn {{ ($btn['style'] ?? 'primary') === 'outline' ? 'td_btn_outline td_white_border' : 'td_style_1' }}">
                    <span class="td_btn_text">{{ $btn['label'] ?? 'Learn More' }}</span>
                    <span class="td_btn_icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.td_cta.td_style_1 {
    position: relative;
    overflow: hidden;
}
.td_cta_overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}
.td_cta_content {
    z-index: 2;
}
.td_cta_btns {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}
.td_btn_outline {
    background: transparent;
    border: 2px solid;
}
.td_white_border {
    border-color: rgba(255,255,255,0.5);
    color: #fff;
}
.td_white_border:hover {
    background: #fff;
    color: var(--heading-color, #000);
}
</style>
