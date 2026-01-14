@extends('layouts.department.department')

@section('title', ($program['MajorName'] ?? 'Program') . ' - ' . ($program['ProgramName'] ?? '') . ' - ' . ($program['SchoolName'] ?? ''))

@section('content')
{{-- Hero Section with Enhanced Design --}}
<section class="program-hero-enhanced" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%)); padding: 120px 0 80px; position: relative; overflow: hidden;">
    {{-- Animated Background Shapes --}}
    <div class="hero-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                {{-- Breadcrumb --}}
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb justify-content-center bg-transparent">
                        <li class="breadcrumb-item"><a href="/" class="text-white text-decoration-none"><i class="fas fa-home me-1"></i>Home</a></li>
                        <li class="breadcrumb-item"><a href="/{{ $department['endpoint'] ?? '#' }}" class="text-white text-decoration-none">{{ $program['SchoolName'] ?? 'Department' }}</a></li>
                        <li class="breadcrumb-item"><a href="/{{ $department['endpoint'] ?? '#' }}/academics" class="text-white text-decoration-none">Programs</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $program['MajorName'] ?? 'Program' }}</li>
                    </ol>
                </nav>

                <div class="text-center text-white">
                    {{-- Program Type Badge --}}
                    <div class="mb-3">
                        <span class="badge bg-white bg-opacity-25 text-white px-4 py-2 rounded-pill" style="font-size: 0.9rem; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; backdrop-filter: blur(10px);">
                            <i class="fas fa-graduation-cap me-2"></i>{{ $program['ProgramName'] ?? 'Program' }}
                        </span>
                    </div>

                    {{-- Program Title --}}
                    <h1 class="display-3 fw-bold mb-4" style="font-size: 3.5rem; text-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                        {{ $program['H1'] ?? $program['MajorName'] ?? 'Program Details' }}
                    </h1>

                    {{-- Program Description --}}
                    @if(!empty($program['H2Description']))
                    <p class="lead mb-5" style="font-size: 1.2rem; max-width: 900px; margin: 0 auto; opacity: 0.95;">
                        {{ Str::limit($program['H2Description'], 200) }}
                    </p>
                    @endif

                    {{-- CTA Buttons --}}
                    <div class="d-flex justify-content-center gap-3 mb-5">
                        <a href="{{ $registrationUrl ?? '/students-registrations' }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill shadow-lg" style="font-weight: 600;">
                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                        </a>
                        <a href="#tuition" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill" style="font-weight: 600; backdrop-filter: blur(10px);">
                            <i class="fas fa-dollar-sign me-2"></i>View Tuition
                        </a>
                    </div>

                    {{-- Enhanced Quick Stats --}}
                    @if(isset($program['overview']) || isset($program['admissionAndEligibility']))
                    <div class="row g-4 mt-4">
                        <div class="col-md-3 col-6">
                            <div class="stat-card-enhanced bg-white bg-opacity-15 p-4 rounded-4 h-100" style="backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                                <div class="stat-icon mb-3">
                                    <i class="fas fa-clock" style="font-size: 2.5rem;"></i>
                                </div>
                                <h3 class="h4 mb-1 fw-bold">{{ $program['overview']['courseDuration'] ?? ($program['admissionAndEligibility']['courseDuration'] ?? 'N/A') }}</h3>
                                <p class="mb-0 small text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Program Duration</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="stat-card-enhanced bg-white bg-opacity-15 p-4 rounded-4 h-100" style="backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                                <div class="stat-icon mb-3">
                                    <i class="fas fa-book-open" style="font-size: 2.5rem;"></i>
                                </div>
                                <h3 class="h4 mb-1 fw-bold">{{ $program['overview']['totalCourses'] ?? ($program['admissionAndEligibility']['coursesOffered'] ?? 'N/A') }}</h3>
                                <p class="mb-0 small text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Total Courses</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="stat-card-enhanced bg-white bg-opacity-15 p-4 rounded-4 h-100" style="backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                                <div class="stat-icon mb-3">
                                    <i class="fas fa-certificate" style="font-size: 2.5rem;"></i>
                                </div>
                                <h3 class="h4 mb-1 fw-bold">{{ $program['overview']['totalCreditHours'] ?? ($program['admissionAndEligibility']['creditHours'] ?? 'N/A') }}</h3>
                                <p class="mb-0 small text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Credit Hours</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="stat-card-enhanced bg-white bg-opacity-15 p-4 rounded-4 h-100" style="backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                                <div class="stat-icon mb-3">
                                    <i class="fas fa-dollar-sign" style="font-size: 2.5rem;"></i>
                                </div>
                                <h3 class="h4 mb-1 fw-bold">${{ isset($program['tutionFee']['totalEstimatedFees']) ? number_format($program['tutionFee']['totalEstimatedFees']) : 'N/A' }}</h3>
                                <p class="mb-0 small text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">Total Cost</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Tab Navigation Section --}}
<section class="tab-navigation-section sticky-top bg-white shadow-sm" style="top: 0; z-index: 1000;">
    <div class="container">
        <ul class="nav nav-pills nav-fill border-bottom-0 py-3" id="programTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active px-4 py-3 fw-semibold" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                    <i class="fas fa-info-circle me-2"></i>Program Overview
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link px-4 py-3 fw-semibold" id="curriculum-tab" data-bs-toggle="tab" data-bs-target="#curriculum" type="button" role="tab">
                    <i class="fas fa-book me-2"></i>Curriculum
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link px-4 py-3 fw-semibold" id="tuition-tab" data-bs-toggle="tab" data-bs-target="#tuition" type="button" role="tab">
                    <i class="fas fa-money-bill-wave me-2"></i>Tuition & Fees
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link px-4 py-3 fw-semibold" id="admissions-tab" data-bs-toggle="tab" data-bs-target="#admissions" type="button" role="tab">
                    <i class="fas fa-clipboard-check me-2"></i>Admissions
                </button>
            </li>
        </ul>
    </div>
</section>

{{-- Main Content Area --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            {{-- Main Content Column --}}
            <div class="col-lg-8">
                <div class="tab-content" id="programTabsContent">

                    {{-- Overview Tab --}}
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        {{-- Program Image Placeholder --}}
                        <div class="program-image-section mb-4">
                            <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                                <div class="d-flex align-items-center justify-content-center text-white">
                                    <div class="text-center">
                                        <i class="fas fa-graduation-cap" style="font-size: 5rem; opacity: 0.3;"></i>
                                        <p class="mt-3 mb-0 h5">{{ $program['MajorName'] ?? 'Program' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Main Overview Section --}}
                        @if(!empty($program['H2']) || !empty($program['H2Description']))
                        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
                            <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
                                {{ $program['H2'] ?? 'Program Overview' }}
                            </h2>
                            <div class="content-text td_body_color" style="line-height: 1.9; font-size: 1.05rem;">
                                <p>{{ $program['H2Description'] ?? '' }}</p>
                            </div>
                        </div>
                        @endif

                        {{-- Additional Content Sections (H3, H4, H5) --}}
                        @foreach(['H3', 'H4', 'H5'] as $heading)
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
                        @if(isset($program['overview']) || isset($program['admissionAndEligibility']))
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

                    {{-- Curriculum Tab --}}
                    <div class="tab-pane fade" id="curriculum" role="tabpanel">
                        @if(!empty($program['courses']))
                        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
                            <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
                                <i class="fas fa-book-open td_accent_color me-2"></i>Course Curriculum by Modules
                            </h2>
                            <p class="text-muted mb-5">Explore our comprehensive curriculum designed to provide you with industry-relevant skills and knowledge.</p>

                            @php
                                $moduleCounter = 1;
                            @endphp

                            @foreach($program['courses'] as $courseGroup)
                                {{-- Module Card --}}
                                <div class="module-section mb-5">
                                    <div class="module-header p-4 rounded-4 mb-3" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                                        <div class="d-flex align-items-center text-white">
                                            <div class="module-number me-4" style="font-size: 3rem; font-weight: 700; opacity: 0.5;">
                                                {{ str_pad($moduleCounter, 2, '0', STR_PAD_LEFT) }}
                                            </div>
                                            <div>
                                                <h3 class="h4 mb-1 fw-bold">Module {{ $moduleCounter }}: {{ $courseGroup['courseType'] ?? 'Core' }} Courses</h3>
                                                <p class="mb-0 small" style="opacity: 0.9;">
                                                    {{ count($courseGroup['courses'] ?? []) }} courses in this module
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Courses in Module --}}
                                    <div class="module-courses">
                                        @foreach($courseGroup['courses'] ?? [] as $course)
                                        <div class="course-item mb-3 border border-2 rounded-4 overflow-hidden hover-lift" style="transition: all 0.3s ease;">
                                            <div class="course-header p-4" style="background: #f8f9fa; cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#course-{{ $loop->parent->index }}-{{ $loop->index }}">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center flex-grow-1">
                                                        <span class="badge td_accent_bg me-3 px-3 py-2" style="font-size: 0.85rem; font-weight: 600;">
                                                            {{ $course['courseCode'] ?? 'CODE' }}
                                                        </span>
                                                        <div>
                                                            <h5 class="mb-1 fw-bold td_heading_color">{{ $course['courseName'] ?? 'Course Name' }}</h5>
                                                            @if(!empty($course['courseTwoLiner']))
                                                            <p class="mb-0 small text-muted">{{ Str::limit($course['courseTwoLiner'], 100) }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <i class="fas fa-chevron-down td_accent_color" style="font-size: 1.2rem;"></i>
                                                </div>
                                            </div>

                                            <div id="course-{{ $loop->parent->index }}-{{ $loop->index }}" class="collapse">
                                                <div class="course-body p-4 bg-white">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <h6 class="fw-bold mb-3 td_accent_color">
                                                                <i class="fas fa-info-circle me-2"></i>Course Overview
                                                            </h6>
                                                            <p class="text-muted" style="line-height: 1.8;">
                                                                {{ $course['courseTwoLiner'] ?? 'No description available for this course.' }}
                                                            </p>

                                                            @if(!empty($course['courseDetail']))
                                                            <div class="mt-4">
                                                                <button class="btn btn-outline-primary btn-sm rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#courseDetailModal-{{ $loop->parent->index }}-{{ $loop->index }}">
                                                                    <i class="fas fa-file-alt me-2"></i>View Detailed Syllabus
                                                                </button>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                @php
                                    $moduleCounter++;
                                @endphp
                            @endforeach
                        </div>
                        @else
                        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 text-center">
                            <i class="fas fa-book text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                            <h4 class="text-muted">Curriculum information is not available at this time.</h4>
                            <p class="text-muted">Please contact admissions for detailed course information.</p>
                        </div>
                        @endif
                    </div>

                    {{-- Tuition Tab --}}
                    <div class="tab-pane fade" id="tuition" role="tabpanel">
                        @if(isset($program['tutionFee']))
                        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
                            <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
                                <i class="fas fa-dollar-sign text-success me-2"></i>Tuition & Fees Breakdown
                            </h2>

                            {{-- Total Cost Highlight --}}
                            <div class="total-cost-card p-5 rounded-4 mb-5 text-center" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                                <p class="text-white mb-2 text-uppercase" style="letter-spacing: 2px; font-size: 0.9rem; opacity: 0.9;">Total Program Investment</p>
                                <h2 class="display-3 fw-bold text-white mb-3">${{ number_format($program['tutionFee']['totalEstimatedFees'] ?? 0) }}</h2>
                                <p class="text-white mb-4" style="opacity: 0.9;">Complete program cost including all fees</p>
                                <a href="{{ $registrationUrl ?? '/students-registrations' }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill">
                                    <i class="fas fa-paper-plane me-2"></i>Apply Now
                                </a>
                            </div>

                            {{-- Detailed Fee Breakdown --}}
                            <h4 class="h5 mb-4 fw-bold td_heading_color">
                                <i class="fas fa-list-ul td_accent_color me-2"></i>Detailed Cost Breakdown
                            </h4>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead style="background: #f8f9fa;">
                                        <tr>
                                            <th class="py-3 fw-bold td_heading_color">Fee Component</th>
                                            <th class="py-3 text-end fw-bold td_heading_color">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($program['tutionFee']['tuition']))
                                        <tr>
                                            <td class="py-3">
                                                <i class="fas fa-book-reader td_accent_color me-2"></i>
                                                <strong>Tuition Fees</strong>
                                            </td>
                                            <td class="py-3 text-end fw-semibold">${{ number_format($program['tutionFee']['tuition'] ?? 0) }}</td>
                                        </tr>
                                        @endif

                                        @if(isset($program['tutionFee']['technologyFee']))
                                        <tr>
                                            <td class="py-3">
                                                <i class="fas fa-laptop td_accent_color me-2"></i>
                                                <strong>Technology Fee</strong>
                                            </td>
                                            <td class="py-3 text-end fw-semibold">${{ number_format($program['tutionFee']['technologyFee'] ?? 0) }}</td>
                                        </tr>
                                        @endif

                                        @if(isset($program['tutionFee']['registrationFee']))
                                        <tr>
                                            <td class="py-3">
                                                <i class="fas fa-id-card td_accent_color me-2"></i>
                                                <strong>Registration Fee</strong>
                                            </td>
                                            <td class="py-3 text-end fw-semibold">${{ number_format($program['tutionFee']['registrationFee'] ?? 0) }}</td>
                                        </tr>
                                        @endif

                                        @if(isset($program['tutionFee']['otherFees']))
                                        <tr>
                                            <td class="py-3">
                                                <i class="fas fa-file-invoice-dollar td_accent_color me-2"></i>
                                                <strong>Other Fees</strong>
                                            </td>
                                            <td class="py-3 text-end fw-semibold">${{ number_format($program['tutionFee']['otherFees'] ?? 0) }}</td>
                                        </tr>
                                        @endif

                                        <tr style="background: #f8f9fa; border-top: 2px solid #dee2e6;">
                                            <td class="py-4">
                                                <strong class="td_heading_color" style="font-size: 1.1rem;">
                                                    <i class="fas fa-calculator text-success me-2"></i>Total Program Cost
                                                </strong>
                                            </td>
                                            <td class="py-4 text-end">
                                                <strong class="td_accent_color" style="font-size: 1.3rem;">
                                                    ${{ number_format($program['tutionFee']['totalEstimatedFees'] ?? 0) }}
                                                </strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Financial Aid Info --}}
                            <div class="financial-aid-card mt-5 p-4 rounded-4" style="background: linear-gradient(135deg, var(--light-bg, #f5f7fa) 0%, var(--light-bg-alt, #c3cfe2) 100%);">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h5 class="fw-bold mb-2 td_heading_color">
                                            <i class="fas fa-hand-holding-usd text-success me-2"></i>Financial Aid Available
                                        </h5>
                                        <p class="mb-0 text-muted">Multiple financing options and scholarships are available to help you achieve your educational goals.</p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button class="btn td_accent_bg text-white btn-lg rounded-pill px-4">
                                            <i class="fas fa-info-circle me-2"></i>Learn More
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 text-center">
                            <i class="fas fa-dollar-sign text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                            <h4 class="text-muted">Tuition information is not available at this time.</h4>
                            <p class="text-muted">Please contact our admissions office for current tuition rates and fees.</p>
                            <button class="btn btn-primary btn-lg mt-3 rounded-pill px-5">
                                <i class="fas fa-phone me-2"></i>Contact Admissions
                            </button>
                        </div>
                        @endif
                    </div>

                    {{-- Admissions Tab --}}
                    <div class="tab-pane fade" id="admissions" role="tabpanel">
                        @if(isset($program['admissionAndEligibility']))
                        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
                            <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
                                <i class="fas fa-user-graduate td_accent_color me-2"></i>Admissions & Eligibility Requirements
                            </h2>
                            <p class="text-muted mb-5">Review the admission requirements to ensure you meet the criteria for this program.</p>

                            {{-- Requirements Grid --}}
                            <div class="row g-4 mb-5">
                                @if(!empty($program['admissionAndEligibility']['criteria']))
                                <div class="col-md-6">
                                    <div class="requirement-card p-4 rounded-4 h-100 border border-2" style="border-color: var(--accent-color, #667eea) !important;">
                                        <div class="requirement-icon mb-3">
                                            <div class="icon-circle d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                                                <i class="fas fa-check-circle text-white" style="font-size: 1.8rem;"></i>
                                            </div>
                                        </div>
                                        <h5 class="fw-bold mb-3 td_heading_color">Eligibility Criteria</h5>
                                        <p class="text-muted mb-0" style="line-height: 1.8;">{{ $program['admissionAndEligibility']['criteria'] }}</p>
                                    </div>
                                </div>
                                @endif

                                @if(!empty($program['admissionAndEligibility']['creditHours']))
                                <div class="col-md-6">
                                    <div class="requirement-card p-4 rounded-4 h-100 border border-2" style="border-color: var(--accent-color, #667eea) !important;">
                                        <div class="requirement-icon mb-3">
                                            <div class="icon-circle d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                                                <i class="fas fa-certificate text-white" style="font-size: 1.8rem;"></i>
                                            </div>
                                        </div>
                                        <h5 class="fw-bold mb-3 td_heading_color">Credit Hours Required</h5>
                                        <p class="text-muted mb-0" style="line-height: 1.8;">{{ $program['admissionAndEligibility']['creditHours'] }} credit hours</p>
                                    </div>
                                </div>
                                @endif

                                @if(!empty($program['admissionAndEligibility']['courseDuration']))
                                <div class="col-md-6">
                                    <div class="requirement-card p-4 rounded-4 h-100 border border-2" style="border-color: var(--accent-color, #667eea) !important;">
                                        <div class="requirement-icon mb-3">
                                            <div class="icon-circle d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                                                <i class="fas fa-clock text-white" style="font-size: 1.8rem;"></i>
                                            </div>
                                        </div>
                                        <h5 class="fw-bold mb-3 td_heading_color">Program Duration</h5>
                                        <p class="text-muted mb-0" style="line-height: 1.8;">{{ $program['admissionAndEligibility']['courseDuration'] }}</p>
                                    </div>
                                </div>
                                @endif

                                @if(!empty($program['admissionAndEligibility']['coursesOffered']))
                                <div class="col-md-6">
                                    <div class="requirement-card p-4 rounded-4 h-100 border border-2" style="border-color: var(--accent-color, #667eea) !important;">
                                        <div class="requirement-icon mb-3">
                                            <div class="icon-circle d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                                                <i class="fas fa-book-open text-white" style="font-size: 1.8rem;"></i>
                                            </div>
                                        </div>
                                        <h5 class="fw-bold mb-3 td_heading_color">Courses Offered</h5>
                                        <p class="text-muted mb-0" style="line-height: 1.8;">{{ $program['admissionAndEligibility']['coursesOffered'] }} total courses in the program</p>
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- Application Process --}}
                            <div class="application-process-section p-5 rounded-4 mb-4" style="background: linear-gradient(135deg, var(--light-bg, #f5f7fa) 0%, var(--light-bg-alt, #c3cfe2) 100%);">
                                <h4 class="h5 fw-bold mb-4 td_heading_color">
                                    <i class="fas fa-list-ol td_accent_color me-2"></i>Application Process
                                </h4>
                                <div class="row g-4">
                                    <div class="col-md-3">
                                        <div class="process-step text-center">
                                            <div class="step-number mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold td_accent_bg" style="width: 60px; height: 60px; color: white; font-size: 1.5rem;">1</div>
                                            <h6 class="fw-bold">Submit Application</h6>
                                            <p class="small text-muted mb-0">Complete online form</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="process-step text-center">
                                            <div class="step-number mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold td_accent_bg" style="width: 60px; height: 60px; color: white; font-size: 1.5rem;">2</div>
                                            <h6 class="fw-bold">Document Review</h6>
                                            <p class="small text-muted mb-0">Submit transcripts</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="process-step text-center">
                                            <div class="step-number mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold td_accent_bg" style="width: 60px; height: 60px; color: white; font-size: 1.5rem;">3</div>
                                            <h6 class="fw-bold">Evaluation</h6>
                                            <p class="small text-muted mb-0">Application reviewed</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="process-step text-center">
                                            <div class="step-number mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold td_accent_bg" style="width: 60px; height: 60px; color: white; font-size: 1.5rem;">4</div>
                                            <h6 class="fw-bold">Decision</h6>
                                            <p class="small text-muted mb-0">Receive admission</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CTA Section --}}
                            <div class="text-center mt-5">
                                <h4 class="mb-4 fw-bold td_heading_color">Ready to Start Your Journey?</h4>
                                <a href="{{ $registrationUrl ?? '/students-registrations' }}" class="btn td_accent_bg text-white btn-lg px-5 py-3 rounded-pill me-3">
                                    <i class="fas fa-paper-plane me-2"></i>Apply Now
                                </a>
                                <button class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill">
                                    <i class="fas fa-download me-2"></i>Download Application Guide
                                </button>
                            </div>
                        </div>
                        @else
                        <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 text-center">
                            <i class="fas fa-clipboard-check text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                            <h4 class="text-muted">Admissions information is not available at this time.</h4>
                            <p class="text-muted">Please contact our admissions office for requirements and application details.</p>
                            <button class="btn btn-primary btn-lg mt-3 rounded-pill px-5">
                                <i class="fas fa-phone me-2"></i>Contact Admissions
                            </button>
                        </div>
                        @endif
                    </div>

                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sidebar-wrapper">
                    {{-- Quick Apply Card --}}
                    <div class="sidebar-card-enhanced bg-white rounded-4 shadow-sm p-4 mb-4">
                        <div class="text-center mb-4">
                        <div class="apply-icon mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 80px; height: 80px; background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                            <i class="fas fa-graduation-cap text-white" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-2 td_heading_color">Start Your Application</h4>
                        <p class="text-muted small mb-0">Take the first step towards your future</p>
                    </div>

                    @if(isset($program['tutionFee']['totalEstimatedFees']))
                    <div class="price-badge text-center p-3 mb-4 rounded-3" style="background: linear-gradient(135deg, var(--light-bg, #f5f7fa) 0%, var(--light-bg-alt, #c3cfe2) 100%);">
                        <p class="mb-1 small text-uppercase fw-semibold" style="letter-spacing: 1px; color: #666;">Program Investment</p>
                        <h3 class="mb-0 fw-bold td_accent_color" style="font-size: 2rem;">
                            ${{ number_format($program['tutionFee']['totalEstimatedFees']) }}
                        </h3>
                    </div>
                    @endif

                    <a href="{{ $registrationUrl ?? '/students-registrations' }}" class="btn td_accent_bg text-white btn-lg w-100 mb-3 py-3 rounded-pill" id="apply-now">
                        <i class="fas fa-paper-plane me-2"></i>Apply Now
                    </a>
                    <button class="btn btn-outline-primary w-100 py-3 rounded-pill">
                        <i class="fas fa-download me-2"></i>Download Brochure
                    </button>

                    <hr class="my-4">

                    <div class="quick-info">
                        <h6 class="fw-bold mb-3 td_heading_color">
                            <i class="fas fa-info-circle td_accent_color me-2"></i>Quick Info
                        </h6>
                        <ul class="list-unstyled mb-0">
                            @if(isset($program['admissionAndEligibility']['courseDuration']))
                            <li class="mb-3 d-flex">
                                <i class="fas fa-clock td_accent_color me-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Duration</small>
                                    <strong>{{ $program['admissionAndEligibility']['courseDuration'] }}</strong>
                                </div>
                            </li>
                            @endif
                            @if(isset($program['admissionAndEligibility']['coursesOffered']))
                            <li class="mb-3 d-flex">
                                <i class="fas fa-book td_accent_color me-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Courses</small>
                                    <strong>{{ $program['admissionAndEligibility']['coursesOffered'] }} Total</strong>
                                </div>
                            </li>
                            @endif
                            @if(isset($program['admissionAndEligibility']['creditHours']))
                            <li class="mb-3 d-flex">
                                <i class="fas fa-certificate td_accent_color me-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Credits</small>
                                    <strong>{{ $program['admissionAndEligibility']['creditHours'] }}</strong>
                                </div>
                            </li>
                            @endif
                            <li class="d-flex">
                                <i class="fas fa-calendar-alt td_accent_color me-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Start Date</small>
                                    <strong>Rolling Admissions</strong>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Contact Admissions Card --}}
                <div class="sidebar-card-enhanced rounded-4 p-4 mb-4 text-white" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                    <div class="text-center">
                        <i class="fas fa-headset mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mb-3">Need Help?</h5>
                        <p class="mb-4 small" style="opacity: 0.9;">Our admissions counselors are here to guide you through every step of the application process.</p>
                        <button class="btn btn-light w-100 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-phone me-2"></i>Contact Admissions
                        </button>
                        <button class="btn btn-outline-light w-100 mt-3 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-envelope me-2"></i>Email Us
                        </button>
                    </div>
                </div>

                {{-- Share Program Card --}}
                <div class="sidebar-card-enhanced bg-white rounded-4 shadow-sm p-4">
                    <h6 class="fw-bold mb-3 td_heading_color">
                        <i class="fas fa-share-alt td_accent_color me-2"></i>Share This Program
                    </h6>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary flex-fill" title="Share on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </button>
                        <button class="btn btn-outline-info flex-fill" title="Share on Twitter">
                            <i class="fab fa-twitter"></i>
                        </button>
                        <button class="btn btn-outline-success flex-fill" title="Share on WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </button>
                        <button class="btn btn-outline-secondary flex-fill" title="Copy Link">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Course Detail Modals --}}
@if(!empty($program['courses']))
    @foreach($program['courses'] as $courseGroup)
        @foreach($courseGroup['courses'] ?? [] as $course)
            @if(!empty($course['courseDetail']))
            <div class="modal fade" id="courseDetailModal-{{ $loop->parent->index }}-{{ $loop->index }}" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header border-0 p-4" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                            <div>
                                <span class="badge bg-white td_accent_color mb-2">{{ $course['courseCode'] ?? 'COURSE' }}</span>
                                <h4 class="modal-title text-white fw-bold mb-0">{{ $course['courseName'] ?? 'Course Details' }}</h4>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                            <div class="course-detail-content">
                                {!! $course['courseDetail'] ?? '' !!}
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-4 bg-light">
                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn td_accent_bg text-white rounded-pill px-4">
                                <i class="fas fa-download me-2"></i>Download Syllabus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    @endforeach
@endif

<style>
/* Hero Section Enhancements */
.program-hero-enhanced {
    min-height: 500px;
}

.hero-shapes .shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.08;
    background: white;
}

.hero-shapes .shape-1 {
    width: 400px;
    height: 400px;
    top: -150px;
    right: -100px;
    animation: float 25s ease-in-out infinite;
}

.hero-shapes .shape-2 {
    width: 250px;
    height: 250px;
    bottom: -80px;
    left: 10%;
    animation: float 20s ease-in-out infinite reverse;
}

.hero-shapes .shape-3 {
    width: 180px;
    height: 180px;
    top: 40%;
    left: -90px;
    animation: float 22s ease-in-out infinite;
}

.hero-shapes .shape-4 {
    width: 150px;
    height: 150px;
    top: 20%;
    right: 15%;
    animation: float 18s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-30px) rotate(10deg); }
}

/* Stat Cards */
.stat-card-enhanced {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.stat-card-enhanced:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 15px 40px rgba(var(--accent-color-rgb, 102, 126, 234), 0.3) !important;
}

/* Tab Navigation */
.tab-navigation-section {
    transition: all 0.3s ease;
}

.nav-pills .nav-link {
    color: #666;
    border-radius: 0;
    border-bottom: 3px solid transparent;
    transition: all 0.3s ease;
}

.nav-pills .nav-link:hover {
    color: var(--accent-color, #667eea);
    background: #f8f9fa;
}

.nav-pills .nav-link.active {
    background: transparent;
    color: var(--accent-color, #667eea);
    border-bottom-color: var(--accent-color, #667eea);
    font-weight: 600;
}

/* Content Cards */
.content-card-enhanced {
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.content-card-enhanced:hover {
    border-color: var(--accent-color, #667eea);
    box-shadow: 0 10px 40px rgba(var(--accent-color-rgb, 102, 126, 234), 0.15) !important;
}

/* Module Section */
.module-section {
    position: relative;
}

.module-header {
    transition: all 0.3s ease;
}

.module-header:hover {
    transform: translateX(5px);
}

/* Course Items */
.course-item {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.course-item .fa-chevron-down {
    transition: transform 0.3s ease;
}

.course-item [aria-expanded="true"] .fa-chevron-down {
    transform: rotate(180deg);
}

/* Sidebar Wrapper */
.sidebar-wrapper {
    position: sticky;
    top: 120px;
    z-index: 100;
}

/* Sidebar Cards */
.sidebar-card-enhanced {
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
}

.sidebar-card-enhanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12) !important;
    z-index: 2;
}

/* Animations */
@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.03); }
}

/* Breadcrumb */
.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.6);
}

.breadcrumb-item a:hover {
    text-decoration: underline !important;
}

/* Table Styling */
.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Responsive */
@media (max-width: 991px) {
    .sticky-top,
    .sidebar-wrapper {
        position: relative !important;
        top: 0 !important;
    }

    .program-hero-enhanced {
        padding: 80px 0 60px;
    }

    .display-3 {
        font-size: 2.5rem !important;
    }
}

@media (max-width: 767px) {
    .nav-pills .nav-link {
        font-size: 0.85rem;
        padding: 0.75rem 0.5rem !important;
    }

    .module-number {
        font-size: 2rem !important;
    }
}

/* Print Styles */
@media print {
    .tab-navigation-section,
    .sidebar-card-enhanced,
    .btn {
        display: none !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manual tab switching (vanilla JS implementation since Bootstrap JS isn't loaded)
    const triggerTabList = document.querySelectorAll('#programTabs button[data-bs-toggle="tab"]');

    triggerTabList.forEach(triggerEl => {
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault();

            // Get target tab pane
            const targetId = this.getAttribute('data-bs-target');
            const targetPane = document.querySelector(targetId);

            if (!targetPane) return;

            // Remove active class from all tabs
            triggerTabList.forEach(tab => {
                tab.classList.remove('active');
                tab.setAttribute('aria-selected', 'false');
            });

            // Add active class to clicked tab
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');

            // Hide all tab panes
            const allPanes = document.querySelectorAll('#programTabsContent .tab-pane');
            allPanes.forEach(pane => {
                pane.classList.remove('show', 'active');
            });

            // Show target pane
            targetPane.classList.add('show', 'active');

            // Smooth scroll to content area when tab is clicked
            setTimeout(() => {
                const tabNavigationSection = document.querySelector('.tab-navigation-section');
                if (tabNavigationSection) {
                    const offsetTop = tabNavigationSection.offsetTop;
                    window.scrollTo({
                        top: offsetTop - 20,
                        behavior: 'smooth'
                    });
                }
            }, 100);
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');

            // Handle tuition link - switch to tuition tab
            if (targetId === '#tuition') {
                e.preventDefault();
                const tuitionTab = document.querySelector('#tuition-tab');
                if (tuitionTab) {
                    tuitionTab.click(); // Trigger the tab click
                }
            }
            // Handle apply now link
            else if (targetId === '#apply-now') {
                e.preventDefault();
                const applyButton = document.querySelector('#apply-now');
                if (applyButton) {
                    applyButton.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }
        });
    });
});
</script>
@endsection
