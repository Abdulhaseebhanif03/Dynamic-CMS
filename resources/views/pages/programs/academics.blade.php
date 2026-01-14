@extends('layouts.department.department')

@section('title', ($department['school_name'] ?? 'Department') . ' - Academic Programs')

@section('content')
{{-- Page Header --}}
<section class="page-header" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%)); padding: 80px 0; position: relative; overflow: hidden;">
    {{-- Background Pattern --}}
    <div class="header-pattern" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.1;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="rgba(255,255,255,0.2)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,144C960,149,1056,139,1152,122.7C1248,107,1344,85,1392,74.7L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row">
            <div class="col-lg-10 mx-auto text-center text-white">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb justify-content-center bg-transparent">
                        <li class="breadcrumb-item"><a href="/" class="text-white text-decoration-none"><i class="fas fa-home me-1"></i>Home</a></li>
                        <li class="breadcrumb-item"><a href="/{{ $department['endpoint'] }}" class="text-white text-decoration-none">{{ $department['school_name'] }}</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Academic Programs</li>
                    </ol>
                </nav>
                <h1 class="display-4 fw-bold mb-3">Academic Programs</h1>
                <p class="lead mb-0" style="font-size: 1.25rem; opacity: 0.95;">
                    Explore all degree programs offered by {{ $department['school_name'] }}
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Tab Navigation --}}
@if(!empty($programsByType))
<section class="program-tabs-section sticky-top bg-white shadow-sm" style="top: 0; z-index: 1000;">
    <div class="container">
        <ul class="nav nav-pills nav-fill border-bottom-0 py-3" id="programTabs" role="tablist">
            @foreach($programsByType as $index => $programType)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $index === 0 ? 'active' : '' }} px-4 py-3 fw-semibold"
                        id="tab-{{ $index }}"
                        data-tab-target="#content-{{ $index }}"
                        type="button"
                        role="tab">
                    <i class="fas fa-graduation-cap me-2"></i>
                    {{ $programType['programTypeName'] ?? 'Programs' }}
                    <span class="badge bg-primary bg-opacity-10 text-primary ms-2">{{ count($programType['programs'] ?? []) }}</span>
                </button>
            </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Programs Content --}}
<section class="programs-content py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="tab-content" id="programTabsContent">
            @foreach($programsByType as $index => $programType)
            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                 id="content-{{ $index }}"
                 role="tabpanel">

                {{-- Program Type Header --}}
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-box me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-graduation-cap text-white" style="font-size: 28px;"></i>
                                </div>
                                <div>
                                    <h2 class="mb-1" style="font-size: 2rem; font-weight: 700; color: #1a1a2e;">
                                        {{ $programType['programTypeName'] ?? 'Programs' }}
                                    </h2>
                                    <p class="text-muted mb-0">
                                        {{ count($programType['programs'] ?? []) }} Program{{ count($programType['programs'] ?? []) !== 1 ? 's' : '' }} Available
                                    </p>
                                </div>
                            </div>

                            {{-- Items Per Page Selector --}}
                            <div class="items-per-page d-none d-md-flex align-items-center">
                                <label class="me-2 text-muted small">Show:</label>
                                <select class="form-select form-select-sm items-selector" data-tab-index="{{ $index }}" style="width: auto;">
                                    <option value="6" selected>6 per page</option>
                                    <option value="9">9 per page</option>
                                    <option value="12">12 per page</option>
                                    <option value="all">All</option>
                                </select>
                            </div>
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
                                        <div class="card h-100 border-0 shadow-sm" style="transition: all 0.3s ease; border-radius: 16px;">
                                            <div class="card-body p-4">
                                                {{-- Program Type Badge --}}
                                                <div class="mb-3">
                                                    <span class="badge text-white px-3 py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        {{ $program['programName'] ?? 'Program' }}
                                                    </span>
                                                </div>

                                                {{-- Major Name --}}
                                                <h3 class="h5 mb-3" style="color: #1a1a2e; font-weight: 600; line-height: 1.4; min-height: 60px;">
                                                    {{ $program['majorName'] ?? 'Program Name' }}
                                                </h3>

                                                {{-- Program Details --}}
                                                <div class="program-details mb-3">
                                                    @if(!empty($program['courseDuration']))
                                                        <div class="d-flex align-items-center mb-2" style="font-size: 0.875rem;">
                                                            <i class="fas fa-clock text-primary me-2"></i>
                                                            <span class="text-muted">{{ $program['courseDuration'] }}</span>
                                                        </div>
                                                    @endif

                                                    @if(!empty($program['courseFees']))
                                                        <div class="d-flex align-items-center" style="font-size: 0.875rem;">
                                                            <i class="fas fa-dollar-sign text-primary me-2"></i>
                                                            <span class="text-muted">${{ number_format($program['courseFees']) }}</span>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Learn More Link --}}
                                                <div class="program-cta mt-3 pt-3" style="border-top: 2px solid #f0f0f0;">
                                                    <span class="text-primary fw-semibold" style="font-size: 0.875rem;">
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
                    <div class="pagination-wrapper mt-5" data-tab-index="{{ $index }}">
                        <nav aria-label="Programs pagination">
                            <ul class="pagination justify-content-center pagination-container">
                                {{-- Pagination will be generated by JavaScript --}}
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@else
{{-- No Programs Found --}}
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center py-5">
                <div class="alert alert-info" style="background: white; border: 2px solid #667eea; border-radius: 16px; padding: 40px;">
                    <i class="fas fa-info-circle text-primary mb-3" style="font-size: 48px;"></i>
                    <h3 class="mb-3" style="color: #1a1a2e;">No Programs Available</h3>
                    <p class="text-muted mb-0">
                        We're currently updating our program offerings for {{ $department['school_name'] }}. Please check back soon or contact us for more information.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<style>
/* Tab Navigation */
.program-tabs-section {
    transition: all 0.3s ease;
}

.nav-pills .nav-link {
    color: #666;
    border-radius: 0;
    border-bottom: 3px solid transparent;
    transition: all 0.3s ease;
}

.nav-pills .nav-link:hover {
    color: #667eea;
    background: #f8f9fa;
}

.nav-pills .nav-link.active {
    background: transparent;
    color: #667eea;
    border-bottom-color: #667eea;
    font-weight: 600;
}

/* Program Cards */
.program-card .card {
    background: white;
}

.program-card .card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15) !important;
}

.program-card a {
    color: inherit;
}

.program-card a:hover .program-cta .text-primary {
    color: #667eea !important;
}

/* Icon Animation */
.icon-box {
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Pagination */
.pagination {
    gap: 8px;
}

.pagination .page-link {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    color: #667eea;
    font-weight: 600;
    padding: 8px 16px;
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background: #667eea;
    border-color: #667eea;
    color: white;
    transform: translateY(-2px);
}

.pagination .page-item.active .page-link {
    background: #667eea;
    border-color: #667eea;
}

.pagination .page-item.disabled .page-link {
    opacity: 0.5;
}

/* Header */
.page-header {
    position: relative;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.7);
}

.breadcrumb-item a:hover {
    text-decoration: underline !important;
}

/* Responsive */
@media (max-width: 768px) {
    .page-header {
        padding: 60px 0 !important;
    }

    .page-header h1 {
        font-size: 2rem !important;
    }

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

            let itemsPerPage = 6;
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
@endsection
