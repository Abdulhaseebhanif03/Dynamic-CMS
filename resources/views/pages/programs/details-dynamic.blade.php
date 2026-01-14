@extends('layouts.department.department')

@section('title', ($program['majorName'] ?? 'Program') . ' - ' . ($program['programName'] ?? '') . ' - ' . ($program['schoolName'] ?? ''))

@section('content')
{{-- Hero Section --}}
@if($heroSection)
    {!! $heroSection['html'] !!}
@endif

{{-- Main Content Area --}}
<section class="td_program_details_section td_gray_bg_7 py-5">
    <div class="container">
        <div class="row">
            {{-- Main Content Column --}}
            <div class="{{ ($sidebarHidden ?? false) ? 'col-lg-12' : 'col-lg-8' }}">
                {{-- Tab Navigation --}}
                @if($tabSection)
                    {!! $tabSection['html'] !!}
                @else
                    {{-- Default tab navigation if no custom tab section --}}
                    @php
                        $sectionIcons = [
                            'program-overview' => 'fas fa-info-circle',
                            'program-curriculum' => 'fas fa-book',
                            'program-tuition' => 'fas fa-dollar-sign',
                            'program-admissions' => 'fas fa-clipboard-check',
                        ];
                        $tabTypes = ['program-overview', 'program-curriculum', 'program-tuition', 'program-admissions'];
                        $tabSections = collect($mainSections)->filter(fn($s) => in_array($s['type'], $tabTypes))->values();
                        $firstTabIdFromView = $tabSections->first()['id'] ?? null;
                    @endphp
                    <div class="program-tabs-wrapper bg-white rounded-4 shadow-sm p-3 mb-4">
                        <ul class="nav nav-pills justify-content-start flex-wrap" id="programTabs" role="tablist">
                            @foreach($tabSections as $tabIndex => $section)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ $section['id'] === $firstTabIdFromView ? 'active' : '' }} rounded-pill px-4 py-2 fw-medium"
                                            id="{{ $section['id'] }}-tab"
                                            data-bs-toggle="pill"
                                            data-bs-target="#{{ $section['id'] }}"
                                            type="button"
                                            role="tab"
                                            aria-controls="{{ $section['id'] }}"
                                            aria-selected="{{ $section['id'] === $firstTabIdFromView ? 'true' : 'false' }}">
                                        <i class="{{ $sectionIcons[$section['type']] ?? 'fas fa-cube' }} me-2"></i>
                                        {{ $section['name'] }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tab Content --}}
                <div class="tab-content" id="programTabsContent">
                    @foreach($mainSections as $index => $section)
                        @if(in_array($section['type'], ['program-overview', 'program-curriculum', 'program-tuition', 'program-admissions']))
                            {{-- Tab pane sections render their own wrapper --}}
                            {!! $section['html'] !!}
                        @else
                            {{-- Non-tab sections render directly --}}
                            {!! $section['html'] !!}
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Sidebar Column - only show if not explicitly hidden --}}
            @if(!($sidebarHidden ?? false))
            <div class="col-lg-4">
                @foreach($sidebarSections as $sidebar)
                    {!! $sidebar['html'] !!}
                @endforeach

                {{-- Default sidebar if no custom sidebar section --}}
                @if(empty($sidebarSections))
                    @include('partials.program-sections.sidebar', [
                        'program' => $program,
                        'section' => ['id' => 'sidebar', 'type' => 'program-sidebar'],
                        'settings' => [],
                        'content' => [],
                        'registrationUrl' => $registrationUrl ?? '/students-registrations',
                        'globalContact' => $globalContact ?? [],
                    ])
                @endif
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Program Details Page Styles */
.td_program_details_section {
    background: var(--light-bg, #f5f7fa);
    min-height: 100vh;
}

/* Tab Navigation Styles */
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

/* Tab Content Card Styles */
.content-card-enhanced {
    transition: all 0.3s ease;
}

.content-card-enhanced:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}

/* Responsive Adjustments */
@media (max-width: 991.98px) {
    .program-tabs-wrapper {
        position: relative;
        top: 0;
    }

    .program-tabs-wrapper .nav {
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 10px;
    }

    .program-tabs-wrapper .nav-link {
        white-space: nowrap;
    }
}

@media (max-width: 767.98px) {
    .td_program_details_section {
        padding: 2rem 0;
    }

    .content-card-enhanced {
        padding: 1.5rem !important;
    }
}

/* Animation for tab transitions */
.tab-pane {
    animation: fadeInTab 0.3s ease;
}

@keyframes fadeInTab {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get tab elements - use more flexible selectors
    const tabButtons = document.querySelectorAll('#programTabs .nav-link');
    const tabPanes = document.querySelectorAll('#programTabsContent .tab-pane');

    console.log('Tab buttons found:', tabButtons.length);
    console.log('Tab panes found:', tabPanes.length);

    // Debug: log tab pane IDs
    tabPanes.forEach(function(pane, index) {
        console.log('Tab pane ' + index + ':', pane.id);
    });

    // Function to switch tabs
    function switchToTab(targetId) {
        // Ensure targetId starts with #
        if (!targetId.startsWith('#')) {
            targetId = '#' + targetId;
        }

        const targetPane = document.querySelector(targetId);
        const targetBtn = document.querySelector('#programTabs .nav-link[data-bs-target="' + targetId + '"]');

        console.log('Switching to tab:', targetId, 'Found pane:', !!targetPane, 'Found btn:', !!targetBtn);

        if (!targetPane) {
            console.warn('Tab pane not found:', targetId);
            return false;
        }

        // Remove active from all buttons
        tabButtons.forEach(function(btn) {
            btn.classList.remove('active');
            btn.setAttribute('aria-selected', 'false');
        });

        // Remove show/active from all panes
        tabPanes.forEach(function(pane) {
            pane.classList.remove('show', 'active');
        });

        // Add active to target button
        if (targetBtn) {
            targetBtn.classList.add('active');
            targetBtn.setAttribute('aria-selected', 'true');
        }

        // Add show/active to target pane
        targetPane.classList.add('show', 'active');

        // Scroll to tab content
        setTimeout(function() {
            const tabWrapper = document.querySelector('.program-tabs-wrapper');
            if (tabWrapper) {
                const offsetTop = tabWrapper.getBoundingClientRect().top + window.pageYOffset - 100;
                window.scrollTo({ top: offsetTop, behavior: 'smooth' });
            }
        }, 100);

        return true;
    }

    // Ensure first tab is active on page load
    if (tabButtons.length > 0 && tabPanes.length > 0) {
        let hasActivePane = false;

        tabPanes.forEach(function(pane) {
            if (pane.classList.contains('show') && pane.classList.contains('active')) {
                hasActivePane = true;
            }
        });

        // If no active pane, activate the first one
        if (!hasActivePane) {
            console.log('No active pane found, activating first one');
            tabButtons[0].classList.add('active');
            tabButtons[0].setAttribute('aria-selected', 'true');
            tabPanes[0].classList.add('show', 'active');
        }
    }

    // Tab click handler - attach to each button
    tabButtons.forEach(function(tabBtn, index) {
        console.log('Attaching click handler to tab button:', index, tabBtn.dataset.bsTarget);

        tabBtn.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();

            const targetId = this.getAttribute('data-bs-target');
            console.log('Tab clicked, target:', targetId);

            if (targetId && switchToTab(targetId)) {
                history.replaceState(null, null, targetId);
            }
        });
    });

    // Handle View Tuition button click from hero
    document.querySelectorAll('.tuition-tab-link, a[href="#tuition"]').forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            console.log('Tuition link clicked');
            switchToTab('#tuition');
            history.replaceState(null, null, '#tuition');
        });
    });

    // Handle URL hash for direct tab linking
    if (window.location.hash) {
        const hash = window.location.hash;
        console.log('URL hash detected:', hash);
        setTimeout(function() {
            switchToTab(hash);
        }, 200);
    }
});
</script>
@endpush
