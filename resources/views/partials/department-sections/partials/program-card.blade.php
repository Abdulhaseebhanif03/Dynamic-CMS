{{-- Program Card Partial --}}
@php
    $programName = $program['program_name'] ?? $program['name'] ?? 'Program';
    $programType = $program['program_type'] ?? $program['type'] ?? '';
    $description = $program['description'] ?? '';
    $tuition = $program['tuition'] ?? $program['cost'] ?? '';
    $duration = $program['duration'] ?? '';
    $credits = $program['credits'] ?? '';
    $url = $program['url'] ?? '#';
    $image = $program['image'] ?? 'assets/img/home_1/course_thumb_1.jpg';
@endphp

<div class="td_program_card">
    <div class="td_program_card_thumb">
        <img src="{{ asset($image) }}" alt="{{ $programName }}">
        @if(!empty($programType))
        <span class="td_program_card_badge">{{ $programType }}</span>
        @endif
    </div>
    <div class="td_program_card_content">
        <h3 class="td_program_card_title td_fs_24 td_semibold td_heading_color td_mb_10">
            <a href="{{ $url }}">{{ $programName }}</a>
        </h3>

        @if(!empty($description))
        <p class="td_program_card_text td_fs_14 td_body_color td_mb_15">
            {{ Str::limit($description, 100) }}
        </p>
        @endif

        <div class="td_program_card_meta">
            @if(!empty($tuition))
            <span class="td_program_meta_item">
                <i class="fas fa-dollar-sign"></i> {{ $tuition }}
            </span>
            @endif
            @if(!empty($duration))
            <span class="td_program_meta_item">
                <i class="fas fa-clock"></i> {{ $duration }}
            </span>
            @endif
            @if(!empty($credits))
            <span class="td_program_meta_item">
                <i class="fas fa-graduation-cap"></i> {{ $credits }} Credits
            </span>
            @endif
        </div>

        <a href="{{ $url }}" class="td_program_card_btn td_mt_15">
            Learn More <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<style>
.td_program_card {
    background: var(--white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}
.td_program_card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
}
.td_program_card_thumb {
    position: relative;
    height: 200px;
    overflow: hidden;
}
.td_program_card_thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.td_program_card:hover .td_program_card_thumb img {
    transform: scale(1.05);
}
.td_program_card_badge {
    position: absolute;
    top: 15px;
    left: 15px;
    padding: 5px 15px;
    background: var(--accent-color, #4361ee);
    color: #fff;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.td_program_card_content {
    padding: 20px;
}
.td_program_card_title a {
    color: inherit;
    text-decoration: none;
}
.td_program_card_title a:hover {
    color: var(--accent-color, #4361ee);
}
.td_program_card_meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}
.td_program_meta_item {
    font-size: 13px;
    color: var(--body-color, #666);
}
.td_program_meta_item i {
    color: var(--accent-color, #4361ee);
    margin-right: 5px;
}
.td_program_card_btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: var(--accent-color, #4361ee);
    text-decoration: none;
}
.td_program_card_btn:hover {
    gap: 12px;
}
</style>
