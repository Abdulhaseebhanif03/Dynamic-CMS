{{-- Program Overview Section --}}
@php
    $showImage = $settings['show_image_placeholder'] ?? true;
    $showHighlights = $settings['show_key_highlights'] ?? true;
    $additionalHeadings = $settings['additional_headings'] ?? ['h3', 'h4', 'h5'];
    $sectionId = $section['id'] ?? 'overview';
    // Check if this section is the first tab by comparing with firstTabId from context
    $isFirst = isset($firstTabId) && $firstTabId === $sectionId;
@endphp

<div class="tab-pane fade {{ $isFirst ? 'show active' : '' }}" id="{{ $sectionId }}" role="tabpanel">
    {{-- Program Image Placeholder --}}
    @if($showImage)
    <div class="program-image-section mb-4">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
            <div class="d-flex align-items-center justify-content-center text-white">
                <div class="text-center">
                    <i class="fas fa-graduation-cap" style="font-size: 5rem; opacity: 0.3;"></i>
                    <p class="mt-3 mb-0 h5">{{ $program['majorName'] ?? 'Program' }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Main Overview Section (H2) --}}
    @if(!empty($program['h2']) || !empty($program['h2Description']))
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
        <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
            {{ $program['h2'] ?? 'Program Overview' }}
        </h2>
        <div class="content-text td_body_color" style="line-height: 1.9; font-size: 1.05rem;">
            <p>{{ $program['h2Description'] ?? '' }}</p>
        </div>
    </div>
    @endif

    {{-- Additional Content Sections (H3, H4, H5) --}}
    @foreach($additionalHeadings as $heading)
        @if(!empty($program[$heading]) || !empty($program[$heading.'Description']))
        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
            <h3 class="h4 mb-4 fw-bold td_heading_color">
                <i class="fas fa-check-circle td_accent_color me-2"></i>{{ $program[$heading] ?? '' }}
            </h3>
            <div class="content-text td_body_color" style="line-height: 1.9; font-size: 1.05rem;">
                <p>{{ $program[$heading.'Description'] ?? '' }}</p>
            </div>
        </div>
        @endif
    @endforeach

    {{-- Key Highlights --}}
    @if($showHighlights && (isset($program['overview']) || isset($program['admissionAndEligibility'])))
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
        <h3 class="h4 mb-4 fw-bold td_heading_color">
            <i class="fas fa-star text-warning me-2"></i>Key Highlights
        </h3>
        <div class="row g-4">
            @if(isset($program['overview']))
            <div class="col-md-6">
                <div class="highlight-item p-4 rounded-3 h-100" style="background: linear-gradient(135deg, var(--light-bg, #f5f7fa) 0%, var(--light-bg-alt, #c3cfe2) 100%);">
                    <i class="fas fa-calendar-alt td_accent_color mb-3" style="font-size: 2rem;"></i>
                    <h5 class="fw-bold mb-2">Flexible Schedule</h5>
                    <p class="mb-0">{{ $program['overview']['courseDuration'] ?? 'Varies' }}</p>
                </div>
            </div>
            @endif
            @if(isset($program['admissionAndEligibility']['criteria']))
            <div class="col-md-6">
                <div class="highlight-item p-4 rounded-3 h-100" style="background: linear-gradient(135deg, var(--secondary-bg, #ffecd2) 0%, var(--secondary-bg-alt, #fcb69f) 100%);">
                    <i class="fas fa-user-check td_accent_color mb-3" style="font-size: 2rem;"></i>
                    <h5 class="fw-bold mb-2">Admission Criteria</h5>
                    <p class="mb-0 small">{{ Str::limit($program['admissionAndEligibility']['criteria'], 80) }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
