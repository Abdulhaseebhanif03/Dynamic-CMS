{{-- Department Features Section --}}
@php
    $subtitle = $data['subtitle'] ?? 'Why Choose Us';
    $title = $data['title'] ?? $department['h3'] ?? '';
    $description = $data['text'] ?? $data['description'] ?? $department['h3_description'] ?? '';
    $features = $data['features'] ?? [];
    $layout = $data['layout'] ?? 'grid';
    $columns = $data['columns'] ?? 3;
    $iconStyle = $data['icon_style'] ?? 'numbered';
    $ctaButton = $data['cta'] ?? [];

    $colClass = match($columns) {
        2 => 'col-lg-6',
        4 => 'col-lg-3 col-md-6',
        default => 'col-lg-4 col-md-6'
    };
@endphp

<div class="td_features td_style_1">
    <div class="container">
        <div class="td_section_heading td_style_1 td_center">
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
            <p class="td_section_text td_mb_40 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.35s">
                {!! nl2br(e($description)) !!}
            </p>
            @endif
        </div>

        @if(!empty($features))
        <div class="row td_gap_y_30">
            @foreach($features as $index => $feature)
            <div class="{{ $colClass }}">
                <div class="td_feature_box td_style_1 wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">
                    <div class="td_feature_box_icon td_center td_accent_bg td_white_color td_rounded_bg_1">
                        @if($iconStyle === 'numbered')
                            <span class="td_feature_number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        @elseif(!empty($feature['icon']))
                            <i class="{{ $feature['icon'] }}"></i>
                        @else
                            <i class="fas fa-check"></i>
                        @endif
                    </div>
                    <div class="td_feature_box_content">
                        <h3 class="td_feature_box_title td_fs_24 td_semibold td_heading_color td_mb_10">
                            {{ $feature['title'] ?? '' }}
                        </h3>
                        <p class="td_feature_box_text td_fs_16 td_body_color td_mb_0">
                            {{ $feature['text'] ?? $feature['description'] ?? '' }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<style>
.td_feature_box.td_style_1 {
    display: flex;
    gap: 20px;
    padding: 30px;
    background: var(--white);
    border-radius: 10px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}
.td_feature_box.td_style_1:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.12);
}
.td_feature_box_icon {
    width: 70px;
    height: 70px;
    min-width: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 24px;
}
.td_feature_number {
    font-size: 28px;
    font-weight: 700;
}
</style>
