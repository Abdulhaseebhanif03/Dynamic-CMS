{{-- Program Admissions Section --}}
@php
    $title = $content['title'] ?? 'Admissions & Eligibility Requirements';
    $subtitle = $content['subtitle'] ?? 'Review the admission requirements to ensure you meet the criteria for this program.';
    $processTitle = $content['process_title'] ?? 'Application Process';
    $processSteps = $content['process_steps'] ?? [
        ['step' => 1, 'title' => 'Submit Application', 'description' => 'Complete online form'],
        ['step' => 2, 'title' => 'Document Review', 'description' => 'Submit transcripts'],
        ['step' => 3, 'title' => 'Evaluation', 'description' => 'Application reviewed'],
        ['step' => 4, 'title' => 'Decision', 'description' => 'Receive admission'],
    ];
    $ctaTitle = $content['cta_title'] ?? 'Ready to Start Your Journey?';
    $primaryCta = $content['primary_cta'] ?? ['label' => 'Apply Now', 'url' => '/students-registrations'];
    $secondaryCta = $content['secondary_cta'] ?? ['label' => 'Download Application Guide', 'url' => '#'];
    $showRequirementsGrid = $settings['show_requirements_grid'] ?? true;
    $showApplicationProcess = $settings['show_application_process'] ?? true;
    $showCta = $settings['show_cta'] ?? true;
    $emptyMessage = $content['empty_message'] ?? 'Admissions information is not available at this time.';
    $emptyCta = $content['empty_cta'] ?? 'Please contact our admissions office for requirements and application details.';
    $registrationUrl = $registrationUrl ?? '/students-registrations';
    $sectionId = $section['id'] ?? 'admissions';
    $isFirst = isset($firstTabId) && $firstTabId === $sectionId;
@endphp

<div class="tab-pane fade {{ $isFirst ? 'show active' : '' }}" id="{{ $sectionId }}" role="tabpanel">
    @if(isset($program['admissionAndEligibility']))
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
        <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
            <i class="fas fa-user-graduate td_accent_color me-2"></i>{{ $title }}
        </h2>
        <p class="text-muted mb-5">{{ $subtitle }}</p>

        {{-- Requirements Grid --}}
        @if($showRequirementsGrid)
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
        @endif

        {{-- Application Process --}}
        @if($showApplicationProcess)
        <div class="application-process-section p-5 rounded-4 mb-4" style="background: linear-gradient(135deg, var(--light-bg, #f5f7fa) 0%, var(--light-bg-alt, #c3cfe2) 100%);">
            <h4 class="h5 fw-bold mb-4 td_heading_color">
                <i class="fas fa-list-ol td_accent_color me-2"></i>{{ $processTitle }}
            </h4>
            <div class="row g-4">
                @foreach($processSteps as $step)
                <div class="col-md-3">
                    <div class="process-step text-center">
                        <div class="step-number mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold td_accent_bg" style="width: 60px; height: 60px; color: white; font-size: 1.5rem;">{{ $step['step'] }}</div>
                        <h6 class="fw-bold">{{ $step['title'] }}</h6>
                        <p class="small text-muted mb-0">{{ $step['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- CTA Section --}}
        @if($showCta)
        <div class="text-center mt-5">
            <h4 class="mb-4 fw-bold td_heading_color">{{ $ctaTitle }}</h4>
            <a href="{{ $primaryCta['url'] ?? $registrationUrl }}" class="btn td_accent_bg text-white btn-lg px-5 py-3 rounded-pill me-3">
                <i class="{{ $primaryCta['icon'] ?? 'fas fa-paper-plane' }} me-2"></i>{{ $primaryCta['label'] }}
            </a>
            <a href="{{ $secondaryCta['url'] ?? '#' }}" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill">
                <i class="{{ $secondaryCta['icon'] ?? 'fas fa-download' }} me-2"></i>{{ $secondaryCta['label'] }}
            </a>
        </div>
        @endif
    </div>
    @else
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 text-center">
        <i class="fas fa-clipboard-check text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
        <h4 class="text-muted">{{ $emptyMessage }}</h4>
        <p class="text-muted">{{ $emptyCta }}</p>
        <button class="btn btn-primary btn-lg mt-3 rounded-pill px-5">
            <i class="fas fa-phone me-2"></i>Contact Admissions
        </button>
    </div>
    @endif
</div>
