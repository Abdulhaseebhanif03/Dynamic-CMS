{{-- Program Tab Navigation Section --}}
@php
    $tabs = $content['tabs'] ?? [
        ['id' => 'overview', 'label' => 'Overview', 'icon' => 'fas fa-info-circle', 'visible' => true],
        ['id' => 'curriculum', 'label' => 'Curriculum', 'icon' => 'fas fa-book', 'visible' => true],
        ['id' => 'tuition', 'label' => 'Tuition & Fees', 'icon' => 'fas fa-dollar-sign', 'visible' => true],
        ['id' => 'admissions', 'label' => 'Admissions', 'icon' => 'fas fa-clipboard-check', 'visible' => true],
    ];
    $defaultTab = $content['default_tab'] ?? 'overview';
    $tabStyle = $settings['tab_style'] ?? 'pills'; // pills, tabs, underline
    $showIcons = $settings['show_icons'] ?? true;
    $stickyTabs = false; // Sticky disabled
    $tabAlignment = $settings['tab_alignment'] ?? 'start'; // start, center, end
@endphp

<div class="program-tabs-container {{ $stickyTabs ? 'sticky-tabs' : '' }}">
    <div class="program-tabs-wrapper bg-white rounded-4 shadow-sm p-3 mb-4">
        <ul class="nav nav-{{ $tabStyle }} justify-content-{{ $tabAlignment }} flex-wrap" id="programTabs" role="tablist">
            @foreach($tabs as $index => $tab)
                @if($tab['visible'] ?? true)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $tab['id'] === $defaultTab ? 'active' : '' }} rounded-pill px-4 py-2 fw-medium"
                            id="{{ $tab['id'] }}-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#{{ $tab['id'] }}"
                            type="button"
                            role="tab"
                            aria-controls="{{ $tab['id'] }}"
                            aria-selected="{{ $tab['id'] === $defaultTab ? 'true' : 'false' }}">
                        @if($showIcons && isset($tab['icon']))
                            <i class="{{ $tab['icon'] }} me-2"></i>
                        @endif
                        {{ $tab['label'] }}
                    </button>
                </li>
                @endif
            @endforeach
        </ul>
    </div>
</div>

<style>
/* Tab Navigation Styles */
.program-tabs-container {
    margin-bottom: 2rem;
}

/* Sticky tabs disabled */

.program-tabs-wrapper {
    border: 1px solid var(--border-color, #e0e4ea);
}

.program-tabs-wrapper .nav-pills .nav-link {
    color: var(--body-color, #555);
    background: transparent;
    border: 2px solid transparent;
    transition: all 0.3s ease;
    margin: 0.25rem;
}

.program-tabs-wrapper .nav-pills .nav-link:hover {
    color: var(--accent-color, #667eea);
    background: var(--light-bg, #f5f7fa);
}

.program-tabs-wrapper .nav-pills .nav-link.active {
    color: white;
    background: var(--accent-color, #667eea);
    border-color: var(--accent-color, #667eea);
}

/* Tab Style: Underline */
.program-tabs-wrapper .nav-underline .nav-link {
    color: var(--body-color, #555);
    background: transparent;
    border: none;
    border-bottom: 3px solid transparent;
    border-radius: 0;
    padding: 1rem 1.5rem;
}

.program-tabs-wrapper .nav-underline .nav-link:hover {
    color: var(--accent-color, #667eea);
    border-bottom-color: var(--accent-color, #667eea);
}

.program-tabs-wrapper .nav-underline .nav-link.active {
    color: var(--accent-color, #667eea);
    background: transparent;
    border-bottom-color: var(--accent-color, #667eea);
}

/* Tab Style: Classic Tabs */
.program-tabs-wrapper .nav-tabs .nav-link {
    color: var(--body-color, #555);
    background: var(--light-bg, #f5f7fa);
    border: 1px solid var(--border-color, #e0e4ea);
    border-bottom: none;
    border-radius: 8px 8px 0 0;
    margin-right: 2px;
}

.program-tabs-wrapper .nav-tabs .nav-link:hover {
    color: var(--accent-color, #667eea);
    background: white;
}

.program-tabs-wrapper .nav-tabs .nav-link.active {
    color: var(--accent-color, #667eea);
    background: white;
    border-color: var(--border-color, #e0e4ea);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .program-tabs-wrapper .nav {
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 10px;
        -webkit-overflow-scrolling: touch;
    }

    .program-tabs-wrapper .nav-link {
        white-space: nowrap;
        padding: 0.5rem 1rem !important;
        font-size: 0.9rem;
    }

}

/* Scrollbar styling for mobile */
.program-tabs-wrapper .nav::-webkit-scrollbar {
    height: 4px;
}

.program-tabs-wrapper .nav::-webkit-scrollbar-track {
    background: var(--light-bg, #f5f7fa);
    border-radius: 2px;
}

.program-tabs-wrapper .nav::-webkit-scrollbar-thumb {
    background: var(--accent-color, #667eea);
    border-radius: 2px;
}
</style>
