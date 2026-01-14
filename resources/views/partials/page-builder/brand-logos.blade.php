{{-- Brand Logos Section - Partner/Client Logo Showcase --}}
@php
    // Accept both $section and $data
    $data = $section ?? $data ?? [];
    $subtitle = $data['subtitle'] ?? 'OUR PARTNERS';
    $title = $data['title'] ?? 'Trusted by Leading Brands';
    $description = $data['description'] ?? 'Join thousands of satisfied clients worldwide';
    $logos = $data['logos'] ?? [];
    $columns = $data['columns'] ?? 6;
    $style = $data['style'] ?? 'grayscale'; // grayscale, color, bordered
    $animated = $data['animated'] ?? true;
@endphp

<section class="td_brands_section td_style_1 td_brands_{{ $style }}" style="{{ $styles ?? '' }}">
    <div class="td_height_112 td_height_lg_75"></div>
    <div class="container">
        @if($title || $description)
            <div class="td_section_heading td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                @if($subtitle)
                    <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
                        {{ $subtitle }}
                    </p>
                @endif
                @if($title)
                    <h2 class="td_section_title td_fs_48 td_mb_15">
                        {{ $title }}
                    </h2>
                @endif
                @if($description)
                    <p class="td_section_subtitle td_fs_18 td_mb_0">
                        {{ $description }}
                    </p>
                @endif
            </div>
            <div class="td_height_50 td_height_lg_50"></div>
        @endif

        <div class="td_brands_wrapper {{ $animated ? 'td_animated' : '' }}">
            <div class="row g-4 align-items-center justify-content-center">
                @forelse($logos as $index => $logo)
                    <div class="col-lg-{{ 12 / $columns }} col-md-{{ 12 / min($columns, 4) }} col-sm-6 col-6">
                        <div class="td_brand_item wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.1 + ($index * 0.05) }}s">
                            @if(!empty($logo['link']))
                                <a href="{{ $logo['link'] }}" target="_blank" rel="noopener" class="td_brand_link">
                                    <img src="{{ asset($logo['image'] ?? '') }}" alt="{{ $logo['name'] ?? 'Brand Logo' }}" class="td_brand_logo">
                                </a>
                            @else
                                <div class="td_brand_link">
                                    <img src="{{ asset($logo['image'] ?? '') }}" alt="{{ $logo['name'] ?? 'Brand Logo' }}" class="td_brand_logo">
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    @for($i = 0; $i < 6; $i++)
                        <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                            <div class="td_brand_item td_placeholder">
                                <div class="td_brand_logo_placeholder"></div>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>
        </div>

        @if($animated && count($logos) > 6)
            {{-- Animated ticker for many logos --}}
            <div class="td_brands_ticker td_mt_50">
                <div class="td_ticker_wrapper">
                    <div class="td_ticker_track">
                        @foreach($logos as $logo)
                            <div class="td_ticker_item">
                                <img src="{{ asset($logo['image'] ?? '') }}" alt="{{ $logo['name'] ?? 'Brand Logo' }}" class="td_ticker_logo">
                            </div>
                        @endforeach
                        {{-- Duplicate for seamless loop --}}
                        @foreach($logos as $logo)
                            <div class="td_ticker_item">
                                <img src="{{ asset($logo['image'] ?? '') }}" alt="{{ $logo['name'] ?? 'Brand Logo' }}" class="td_ticker_logo">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
    <div class="td_height_120 td_height_lg_80"></div>
</section>

<style>
.td_brands_section {
    background: var(--td-light-bg, #f8fafc);
    position: relative;
}

.td_brand_item {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
    border-radius: 12px;
    transition: all 0.3s ease;
    height: 100%;
    min-height: 120px;
}

.td_brands_bordered .td_brand_item {
    border: 1px solid #e2e8f0;
    background: white;
}

.td_brand_link {
    display: block;
    width: 100%;
    text-align: center;
}

.td_brand_logo {
    max-width: 100%;
    max-height: 80px;
    height: auto;
    object-fit: contain;
    transition: all 0.3s ease;
}

/* Grayscale style */
.td_brands_grayscale .td_brand_logo {
    filter: grayscale(100%) opacity(0.6);
}

.td_brands_grayscale .td_brand_item:hover .td_brand_logo {
    filter: grayscale(0%) opacity(1);
    transform: scale(1.05);
}

/* Color style */
.td_brands_color .td_brand_logo {
    opacity: 0.8;
}

.td_brands_color .td_brand_item:hover .td_brand_logo {
    opacity: 1;
    transform: scale(1.05);
}

/* Bordered style */
.td_brands_bordered .td_brand_item:hover {
    border-color: var(--td-accent-color, #f59e0b);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transform: translateY(-5px);
}

/* Animated ticker */
.td_brands_ticker {
    overflow: hidden;
    mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
    -webkit-mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
}

.td_ticker_wrapper {
    display: flex;
}

.td_ticker_track {
    display: flex;
    gap: 60px;
    animation: scroll 30s linear infinite;
    width: fit-content;
}

.td_ticker_track:hover {
    animation-play-state: paused;
}

.td_ticker_item {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.td_ticker_logo {
    max-width: 150px;
    max-height: 60px;
    height: auto;
    object-fit: contain;
    filter: grayscale(100%) opacity(0.6);
    transition: all 0.3s ease;
}

.td_ticker_item:hover .td_ticker_logo {
    filter: grayscale(0%) opacity(1);
}

@keyframes scroll {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

/* Placeholder styles */
.td_brand_item.td_placeholder {
    animation: pulse 1.5s ease-in-out infinite;
}

.td_brand_logo_placeholder {
    width: 120px;
    height: 50px;
    background: #e2e8f0;
    border-radius: 8px;
    margin: 0 auto;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 767px) {
    .td_brand_item {
        padding: 15px;
        min-height: 80px;
    }

    .td_brand_logo {
        max-height: 50px;
    }

    .td_ticker_track {
        gap: 40px;
    }

    .td_ticker_logo {
        max-width: 100px;
        max-height: 40px;
    }
}
</style>
