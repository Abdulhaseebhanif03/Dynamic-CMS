{{-- Generic Section Template (Fallback) --}}
@php
    // Handle both section object and direct data
    $sectionData = $section ?? [];
    $sectionId = $sectionData['id'] ?? 'generic-section';
    $sectionName = $sectionData['name'] ?? 'Section';
    $sectionType = $sectionData['type'] ?? 'unknown';
    $settings = $settings ?? [];
    $content = $content ?? $sectionData;

    // If content is the section data itself (page builder style), extract useful fields
    $title = $content['title'] ?? $sectionData['title'] ?? '';
    $subtitle = $content['subtitle'] ?? $sectionData['subtitle'] ?? '';
    $description = $content['description'] ?? $sectionData['description'] ?? '';
    $text = $content['text'] ?? $sectionData['text'] ?? '';
    $items = $content['items'] ?? $sectionData['items'] ?? [];
    $image = $content['image'] ?? $sectionData['image'] ?? '';
@endphp

<div class="generic-section-wrapper mb-4" id="{{ $sectionId }}">
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-4">
        {{-- Section Header (only show if it's truly a fallback) --}}
        @if(empty($title) && empty($description) && empty($text) && empty($items))
        <div class="d-flex align-items-center mb-3">
            <div class="section-icon me-3" style="width: 40px; height: 40px; background: var(--accent-color, #667eea); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-cube text-white"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold td_heading_color">{{ $sectionName }}</h4>
                <small class="text-muted">Section type: {{ $sectionType }}</small>
            </div>
        </div>
        @endif

        {{-- Content Section --}}
        @if(!empty($title) || !empty($description) || !empty($text) || !empty($items))
            <div class="section-content">
                @if(!empty($subtitle))
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3" style="font-weight: 600; letter-spacing: 1px;">
                        {{ $subtitle }}
                    </span>
                @endif

                @if(!empty($title))
                    <h3 class="fw-bold td_heading_color mb-3">{{ $title }}</h3>
                @endif

                @if(!empty($description))
                    <p class="text-muted mb-3">{{ $description }}</p>
                @endif

                @if(!empty($image))
                    <div class="mb-3">
                        <img src="{{ asset($image) }}" alt="{{ $title }}" class="img-fluid rounded-3" style="max-height: 400px; object-fit: cover;">
                    </div>
                @endif

                @if(!empty($text))
                    <div class="content-text">
                        {!! $text !!}
                    </div>
                @endif

                @if(!empty($items) && is_array($items))
                    <ul class="list-unstyled mt-3">
                        @foreach($items as $item)
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                <span>{{ is_array($item) ? ($item['text'] ?? $item['title'] ?? $item['label'] ?? '') : $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-info-circle text-muted mb-2" style="font-size: 2rem; opacity: 0.3;"></i>
                <p class="text-muted mb-0">This section is using a generic template.</p>
                <small class="text-muted">Configure content in the admin panel to add title, description, or items.</small>
            </div>
        @endif
    </div>
</div>
