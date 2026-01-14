{{--
    Dynamic Section Renderer
    Renders any section added via Content Manager
    Falls back to displaying raw content if no specific template exists
--}}
@php
    $section = $sectionData['data'] ?? $sectionData;
    $visible = $sectionData['visible'] ?? true;
    $sectionClasses = $section['section_classes'] ?? 'td_section';
@endphp

@if($visible)
<section class="{{ $sectionClasses }} dynamic-section dynamic-section-{{ $sectionKey }}">
    <div class="container">
        {{-- Title and Subtitle --}}
        @if(!empty($section['subtitle']) || !empty($section['title']))
            <div class="td_section_heading td_style_1 text-center">
                @if(!empty($section['subtitle']))
                    <p class="td_section_subtitle td_fs_18 td_semibold td_spacing_1 td_mb_10 td_accent_color text-uppercase">
                        {{ $section['subtitle'] }}
                    </p>
                @endif
                @if(!empty($section['title']))
                    <h2 class="td_section_title td_fs_48 mb-0">
                        {!! $section['title'] !!}
                    </h2>
                @endif
                @if(!empty($section['description']))
                    <p class="td_section_desc td_fs_18 td_heading_color td_opacity_7 td_mt_15 mb-0">
                        {!! $section['description'] !!}
                    </p>
                @endif
            </div>
            <div class="td_height_50 td_height_lg_50"></div>
        @endif

        {{-- Content --}}
        @if(!empty($section['content']))
            <div class="td_section_content">
                {!! $section['content'] !!}
            </div>
        @endif

        {{-- Image --}}
        @if(!empty($section['image']))
            <div class="td_section_image text-center">
                <img src="{{ asset($section['image']) }}" alt="{{ $section['title'] ?? 'Section Image' }}" class="img-fluid">
            </div>
        @endif

        {{-- Items/Features/Cards Grid --}}
        @php
            $items = $section['items'] ?? $section['features'] ?? $section['cards'] ?? $section['list'] ?? [];
        @endphp
        @if(!empty($items) && is_array($items))
            <div class="row">
                @foreach($items as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="td_card td_style_1 td_mb_30">
                            @if(!empty($item['icon']))
                                <div class="td_card_icon">
                                    <i class="{{ $item['icon'] }}"></i>
                                </div>
                            @endif
                            @if(!empty($item['image']))
                                <div class="td_card_thumb">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] ?? '' }}">
                                </div>
                            @endif
                            @if(!empty($item['title']))
                                <h3 class="td_card_title td_fs_24 td_mb_10">{{ $item['title'] }}</h3>
                            @endif
                            @if(!empty($item['description']) || !empty($item['text']))
                                <p class="td_card_desc mb-0">{{ $item['description'] ?? $item['text'] ?? '' }}</p>
                            @endif
                            @if(!empty($item['url']) || !empty($item['link']))
                                <a href="{{ $item['url'] ?? $item['link'] }}" class="td_card_link">
                                    {{ $item['link_text'] ?? 'Learn More' }} <i class="fas fa-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Button/CTA --}}
        @if(!empty($section['button']))
            <div class="td_section_btn text-center td_mt_30">
                <a href="{{ $section['button']['url'] ?? '#' }}" class="td_btn td_style_1 td_radius_30 td_medium">
                    <span class="td_btn_in td_white_color td_accent_bg">
                        <span>{{ $section['button']['text'] ?? 'Learn More' }}</span>
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>
            </div>
        @endif

        {{-- Images Gallery --}}
        @if(!empty($section['images']) && is_array($section['images']))
            <div class="row td_gap_y_30">
                @foreach($section['images'] as $img)
                    <div class="col-lg-4 col-md-6">
                        @php
                            $imgSrc = is_array($img) ? ($img['src'] ?? $img['image'] ?? '') : $img;
                            $imgTitle = is_array($img) ? ($img['title'] ?? '') : '';
                        @endphp
                        <div class="td_gallery_item">
                            <img src="{{ asset($imgSrc) }}" alt="{{ $imgTitle }}" class="img-fluid rounded">
                            @if($imgTitle)
                                <p class="td_gallery_title text-center mt-2">{{ $imgTitle }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
<div class="td_height_120 td_height_lg_80"></div>
@endif
