{{-- Department Stats Section --}}
@php
    // Handle both formats:
    // 1. data = [{value, label}, ...] (direct array of stats)
    // 2. data = {title, layout, stats: [...]} (object with stats key)
    if (isset($data[0]) && isset($data[0]['value'])) {
        // Format 1: Direct array of stats
        $title = '';
        $layout = 'horizontal';
        $stats = $data;
    } else {
        // Format 2: Object with stats key
        $title = $data['title'] ?? '';
        $layout = $data['layout'] ?? 'horizontal';
        $stats = $data['stats'] ?? $data ?? [];
    }

    // Filter out non-stat items like __visible meta key
    $stats = array_filter($stats, function($item, $key) {
        return is_array($item) && isset($item['value']) && isset($item['label']);
    }, ARRAY_FILTER_USE_BOTH);
@endphp

<div class="td_stats td_style_1">
    <div class="container">
        @if(!empty($title))
        <div class="td_section_heading td_style_1 td_center td_mb_40">
            <h2 class="td_section_title td_fs_48 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s" style="color: inherit;">
                {!! $title !!}
            </h2>
        </div>
        @endif

        @if(!empty($stats))
        <div class="td_stats_wrap {{ $layout === 'grid' ? 'td_stats_grid' : 'td_stats_horizontal' }}">
            @foreach($stats as $stat)
            <div class="td_stat_item wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($loop->index * 0.1) }}s">
                @if(!empty($stat['icon']))
                <div class="td_stat_icon">
                    <i class="{{ $stat['icon'] }}"></i>
                </div>
                @endif
                <div class="td_stat_content">
                    <div class="td_stat_value td_fs_48 td_bold">
                        <span class="odometer" data-count-to="{{ preg_replace('/[^0-9]/', '', $stat['value'] ?? '0') }}">0</span>
                        <span class="td_stat_suffix">{{ preg_replace('/[0-9]/', '', $stat['value'] ?? '') }}</span>
                    </div>
                    <div class="td_stat_label td_fs_18">{{ $stat['label'] ?? '' }}</div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<style>
.td_stats.td_style_1 {
    position: relative;
}
.td_stats_horizontal {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 30px;
}
.td_stats_grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
}
.td_stat_item {
    text-align: center;
    padding: 30px 20px;
}
.td_stat_icon {
    font-size: 40px;
    margin-bottom: 15px;
    opacity: 0.8;
}
.td_stat_value {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 2px;
    margin-bottom: 5px;
}
.td_stat_suffix {
    font-size: 0.6em;
}
.td_stat_label {
    opacity: 0.9;
}
</style>
