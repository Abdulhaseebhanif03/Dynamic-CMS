{{-- Program Tuition Section --}}
@php
    $title = $content['title'] ?? 'Tuition & Fees Breakdown';
    $totalLabel = $content['total_label'] ?? 'Total Program Investment';
    $totalSubtitle = $content['total_subtitle'] ?? 'Complete program cost including all fees';
    $breakdownTitle = $content['breakdown_title'] ?? 'Detailed Cost Breakdown';
    $showTotalHighlight = $settings['show_total_highlight'] ?? true;
    $showFeeBreakdown = $settings['show_fee_breakdown'] ?? true;
    $showFinancialAid = $settings['show_financial_aid'] ?? true;
    $financialAid = $content['financial_aid'] ?? [];
    $emptyMessage = $content['empty_message'] ?? 'Tuition information is not available at this time.';
    $emptyCta = $content['empty_cta'] ?? 'Please contact our admissions office for current tuition rates and fees.';
    $registrationUrl = $registrationUrl ?? '/students-registrations';
    $sectionId = $section['id'] ?? 'tuition';
    $isFirst = isset($firstTabId) && $firstTabId === $sectionId;
@endphp

<div class="tab-pane fade {{ $isFirst ? 'show active' : '' }}" id="{{ $sectionId }}" role="tabpanel">
    @if(isset($program['tutionFee']))
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
        <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
            <i class="fas fa-dollar-sign text-success me-2"></i>{{ $title }}
        </h2>

        {{-- Total Cost Highlight --}}
        @if($showTotalHighlight)
        <div class="total-cost-card p-5 rounded-4 mb-5 text-center" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
            <p class="text-white mb-2 text-uppercase" style="letter-spacing: 2px; font-size: 0.9rem; opacity: 0.9;">{{ $totalLabel }}</p>
            <h2 class="display-3 fw-bold text-white mb-3">${{ number_format($program['tutionFee']['totalEstimatedFees'] ?? 0) }}</h2>
            <p class="text-white mb-4" style="opacity: 0.9;">{{ $totalSubtitle }}</p>
            <a href="{{ $registrationUrl }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill">
                <i class="fas fa-paper-plane me-2"></i>Apply Now
            </a>
        </div>
        @endif

        {{-- Detailed Fee Breakdown --}}
        @if($showFeeBreakdown)
        <h4 class="h5 mb-4 fw-bold td_heading_color">
            <i class="fas fa-list-ul td_accent_color me-2"></i>{{ $breakdownTitle }}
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
        @endif

        {{-- Financial Aid Info --}}
        @if($showFinancialAid)
        <div class="financial-aid-card mt-5 p-4 rounded-4" style="background: linear-gradient(135deg, var(--light-bg, #f5f7fa) 0%, var(--light-bg-alt, #c3cfe2) 100%);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-2 td_heading_color">
                        <i class="fas fa-hand-holding-usd text-success me-2"></i>{{ $financialAid['title'] ?? 'Financial Aid Available' }}
                    </h5>
                    <p class="mb-0 text-muted">{{ $financialAid['description'] ?? 'Multiple financing options and scholarships are available to help you achieve your educational goals.' }}</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ $financialAid['cta_url'] ?? '/financial-aid' }}" class="btn td_accent_bg text-white btn-lg rounded-pill px-4">
                        <i class="fas fa-info-circle me-2"></i>{{ $financialAid['cta_label'] ?? 'Learn More' }}
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
    @else
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 text-center">
        <i class="fas fa-dollar-sign text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
        <h4 class="text-muted">{{ $emptyMessage }}</h4>
        <p class="text-muted">{{ $emptyCta }}</p>
        <button class="btn btn-primary btn-lg mt-3 rounded-pill px-5">
            <i class="fas fa-phone me-2"></i>Contact Admissions
        </button>
    </div>
    @endif
</div>
