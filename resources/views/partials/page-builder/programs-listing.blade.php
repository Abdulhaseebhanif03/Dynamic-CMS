{{-- Programs Listing Section - Original UI with Global Styles --}}
@php
    // Accept both $section and $data
    $data = $section ?? $data ?? [];
    $sectionData = $data ?? [];

    $title = $sectionData['title'] ?? 'Our Programs';
    $subtitle = $sectionData['subtitle'] ?? 'DEGREE PROGRAMS';
    $description = $sectionData['description'] ?? '';
    $showTabs = $sectionData['show_tabs'] ?? true;
    $showPagination = $sectionData['show_pagination'] ?? true;
    $itemsPerPage = $sectionData['items_per_page'] ?? 6;
    $showPrice = $sectionData['show_price'] ?? true;
    $showDuration = $sectionData['show_duration'] ?? true;
    $emptyMessage = $sectionData['empty_message'] ?? 'No programs available at this time.';

    // Programs from controller
    $programs = $programsByType ?? [];
@endphp

{{-- Tab Navigation --}}
@if(!empty($programs))
<section class="program-tabs-section sticky-top bg-white shadow-sm" style="top: 0; z-index: 1000;">
    <div class="container">
        @if($showTabs && count($programs) > 1)
        <ul class="nav nav-pills nav-fill border-bottom-0 py-3" id="programTabs" role="tablist">
            @foreach($programs as $index => $programType)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $index === 0 ? 'active' : '' }} px-4 py-3 fw-semibold"
                        id="tab-{{ $index }}"
                        data-tab-target="#content-{{ $index }}"
                        type="button"
                        role="tab">
                    <i class="fas fa-graduation-cap me-2"></i>
                    {{ $programType['programTypeName'] ?? 'Programs' }}
                    <span class="badge td_accent_bg td_white_color ms-2">{{ count($programType['programs'] ?? []) }}</span>
                </button>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</section>

{{-- Section Header --}}
<section class="py-5" style="background: var(--gray-color, #f8f9fa);">
    <div class="container">
        <div class="text-center mb-5">
            @if(!empty($subtitle))
                <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 td_accent_color text-uppercase">
                    <i></i>{{ $subtitle }}<i></i>
                </p>
            @endif

            @if(!empty($title))
                <h2 class="td_fs_48 td_mb_15" style="font-weight: 700; color: var(--heading-color, #1a1a2e);">
                    {!! $title !!}
                </h2>
            @endif

            @if(!empty($description))
                <p class="td_fs_18" style="color: var(--body-color, #555);">
                    {{ $description }}
                </p>
            @endif
        </div>
    </div>
</section>

{{-- Programs Content --}}
<section class="programs-content py-5" style="background: var(--gray-color, #f8f9fa);">
    <div class="container">
        <div class="tab-content" id="programTabsContent">
            @foreach($programs as $index => $programType)
            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                 id="content-{{ $index }}"
                 role="tabpanel">

                {{-- Program Type Header --}}
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-box me-3 td_accent_bg" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-graduation-cap td_white_color" style="font-size: 28px;"></i>
                                </div>
                                <div>
                                    <h2 class="mb-1 td_fs_30" style="font-weight: 700; color: var(--heading-color, #1a1a2e);">
                                        {{ $programType['programTypeName'] ?? 'Programs' }}
                                    </h2>
                                    <p class="mb-0" style="color: var(--body-color, #555);">
                                        {{ count($programType['programs'] ?? []) }} Program{{ count($programType['programs'] ?? []) !== 1 ? 's' : '' }} Available
                                    </p>
                                </div>
                            </div>

                            {{-- Items Per Page Selector --}}
                            @if($showPagination)
                            <div class="items-per-page d-none d-md-flex align-items-center">
                                <label class="me-2 small" style="color: var(--body-color, #555);">Show:</label>
                                <select class="form-select form-select-sm items-selector" data-tab-index="{{ $index }}" style="width: auto;">
                                    <option value="6" {{ $itemsPerPage == 6 ? 'selected' : '' }}>6 per page</option>
                                    <option value="9" {{ $itemsPerPage == 9 ? 'selected' : '' }}>9 per page</option>
                                    <option value="12" {{ $itemsPerPage == 12 ? 'selected' : '' }}>12 per page</option>
                                    <option value="all">All</option>
                                </select>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Programs Grid --}}
                <div class="programs-grid" data-tab-index="{{ $index }}">
                    <div class="row g-4 programs-container">
                        @foreach($programType['programs'] ?? [] as $program)
                            <div class="col-lg-4 col-md-6 program-item">
                                <div class="program-card h-100">
                                    <a href="{{ $program['slug'] ?? '#' }}" class="text-decoration-none">
                                        <div class="card h-100 border-0 shadow-sm program-card-inner">
                                            <div class="card-body p-4">
                                                {{-- Program Type Badge --}}
                                                <div class="mb-3">
                                                    <span class="badge td_accent_bg td_white_color px-3 py-2" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        {{ $program['programName'] ?? 'Program' }}
                                                    </span>
                                                </div>

                                                {{-- Major Name --}}
                                                <h3 class="h5 mb-3" style="color: var(--heading-color, #1a1a2e); font-weight: 600; line-height: 1.4; min-height: 60px;">
                                                    {{ $program['majorName'] ?? 'Program Name' }}
                                                </h3>

                                                {{-- Program Details --}}
                                                <div class="program-details mb-3">
                                                    @if($showDuration && !empty($program['courseDuration']))
                                                        <div class="d-flex align-items-center mb-2" style="font-size: 0.875rem;">
                                                            <i class="fas fa-clock td_accent_color me-2"></i>
                                                            <span style="color: var(--body-color, #555);">{{ $program['courseDuration'] }}</span>
                                                        </div>
                                                    @endif

                                                    @if($showPrice && !empty($program['courseFees']))
                                                        <div class="d-flex align-items-center" style="font-size: 0.875rem;">
                                                            <i class="fas fa-dollar-sign td_accent_color me-2"></i>
                                                            <span style="color: var(--body-color, #555);">${{ number_format($program['courseFees']) }}</span>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Learn More Link --}}
                                                <div class="program-cta mt-3 pt-3" style="border-top: 2px solid #f0f0f0;">
                                                    <span class="td_accent_color fw-semibold" style="font-size: 0.875rem;">
                                                        Learn More <i class="fas fa-arrow-right ms-1"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if($showPagination)
                    <div class="pagination-wrapper mt-5" data-tab-index="{{ $index }}">
                        <nav aria-label="Programs pagination">
                            <ul class="pagination justify-content-center pagination-container">
                                {{-- Pagination will be generated by JavaScript --}}
                            </ul>
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@else
{{-- No Programs Found --}}
<section class="py-5" style="background: var(--gray-color, #f8f9fa);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center py-5">
                <div class="alert alert-info" style="background: white; border: 2px solid var(--accent-color, #667eea); border-radius: 16px; padding: 40px;">
                    <i class="fas fa-info-circle td_accent_color mb-3" style="font-size: 48px;"></i>
                    <h3 class="mb-3" style="color: var(--heading-color, #1a1a2e);">No Programs Available</h3>
                    <p class="mb-0" style="color: var(--body-color, #555);">
                        {{ $emptyMessage }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<style>
/* Tab Navigation - Uses Global Accent Color */
.program-tabs-section {
    transition: all 0.3s ease;
}

.nav-pills .nav-link {
    color: var(--body-color, #666);
    border-radius: 0;
    border-bottom: 3px solid transparent;
    transition: all 0.3s ease;
    font-family: var(--body-font, inherit);
}

.nav-pills .nav-link:hover {
    color: var(--accent-color, #667eea);
    background: var(--gray-color, #f8f9fa);
}

.nav-pills .nav-link.active {
    background: transparent;
    color: var(--accent-color, #667eea);
    border-bottom-color: var(--accent-color, #667eea);
    font-weight: 600;
}

/* Program Cards */
.program-card-inner {
    transition: all 0.3s ease;
    border-radius: 16px;
    background: var(--white-color, #fff);
}

.program-card-inner:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15) !important;
}

.program-card a {
    color: inherit;
}

.program-card a:hover .program-cta .td_accent_color {
    text-decoration: none;
}

/* Icon Animation */
.icon-box {
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Pagination - Uses Global Accent Color */
.pagination {
    gap: 8px;
}

.pagination .page-link {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    color: var(--accent-color, #667eea);
    font-weight: 600;
    padding: 8px 16px;
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background: var(--accent-color, #667eea);
    border-color: var(--accent-color, #667eea);
    color: var(--white-color, #fff);
    transform: translateY(-2px);
}

.pagination .page-item.active .page-link {
    background: var(--accent-color, #667eea);
    border-color: var(--accent-color, #667eea);
}

.pagination .page-item.disabled .page-link {
    opacity: 0.5;
}

/* Responsive */
@media (max-width: 768px) {
    .nav-pills .nav-link {
        font-size: 0.85rem;
        padding: 0.75rem 0.5rem !important;
    }

    .icon-box {
        width: 50px !important;
        height: 50px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabButtons = document.querySelectorAll('#programTabs button[data-tab-target]');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-tab-target');
            const targetPane = document.querySelector(targetId);

            if (!targetPane) return;

            // Remove active from all tabs
            tabButtons.forEach(btn => btn.classList.remove('active'));

            // Add active to clicked tab
            this.classList.add('active');

            // Hide all panes
            const allPanes = document.querySelectorAll('.tab-pane');
            allPanes.forEach(pane => {
                pane.classList.remove('show', 'active');
            });

            // Show target pane
            targetPane.classList.add('show', 'active');

            // Scroll to top of content
            const tabSection = document.querySelector('.program-tabs-section');
            if (tabSection) {
                window.scrollTo({
                    top: tabSection.offsetTop - 20,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Pagination functionality
    function initializePagination() {
        const programGrids = document.querySelectorAll('.programs-grid');

        programGrids.forEach(grid => {
            const tabIndex = grid.getAttribute('data-tab-index');
            const items = grid.querySelectorAll('.program-item');
            const paginationContainer = grid.querySelector('.pagination-container');
            const itemsSelector = document.querySelector(`.items-selector[data-tab-index="${tabIndex}"]`);

            if (!paginationContainer) return;

            let itemsPerPage = {{ $itemsPerPage }};
            let currentPage = 1;

            function showPage(page) {
                currentPage = page;
                const startIndex = (page - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;

                items.forEach((item, index) => {
                    if (itemsPerPage === 'all' || (index >= startIndex && index < endIndex)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });

                updatePagination();
            }

            function updatePagination() {
                if (itemsPerPage === 'all' || items.length <= itemsPerPage) {
                    paginationContainer.innerHTML = '';
                    return;
                }

                const totalPages = Math.ceil(items.length / itemsPerPage);
                let paginationHTML = '';

                // Previous button
                paginationHTML += `
                    <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${currentPage - 1}">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                `;

                // Page numbers
                for (let i = 1; i <= totalPages; i++) {
                    if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                        paginationHTML += `
                            <li class="page-item ${i === currentPage ? 'active' : ''}">
                                <a class="page-link" href="#" data-page="${i}">${i}</a>
                            </li>
                        `;
                    } else if (i === currentPage - 2 || i === currentPage + 2) {
                        paginationHTML += `
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        `;
                    }
                }

                // Next button
                paginationHTML += `
                    <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${currentPage + 1}">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                `;

                paginationContainer.innerHTML = paginationHTML;

                // Add click events to pagination links
                paginationContainer.querySelectorAll('a.page-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const page = parseInt(this.getAttribute('data-page'));
                        if (page >= 1 && page <= totalPages) {
                            showPage(page);

                            // Scroll to top of programs
                            const programsSection = document.querySelector('.programs-content');
                            if (programsSection) {
                                window.scrollTo({
                                    top: programsSection.offsetTop - 100,
                                    behavior: 'smooth'
                                });
                            }
                        }
                    });
                });
            }

            // Items per page selector
            if (itemsSelector) {
                itemsSelector.addEventListener('change', function() {
                    const value = this.value;
                    itemsPerPage = value === 'all' ? 'all' : parseInt(value);
                    currentPage = 1;
                    showPage(1);
                });
            }

            // Initialize first page
            showPage(1);
        });
    }

    // Initialize pagination for all tabs
    initializePagination();
});
</script>
