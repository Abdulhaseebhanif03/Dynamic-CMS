{{-- Pricing Table Section - Multi-column Pricing Plans --}}
@php
    // Accept both $section and $data
    $data = $section ?? $data ?? [];
    $subtitle = $data['subtitle'] ?? 'PRICING PLANS';
    $title = $data['title'] ?? 'Choose Your Perfect Plan';
    $description = $data['description'] ?? 'Select the plan that best fits your needs';
    $plans = $data['plans'] ?? [];
    $billingToggle = $data['billing_toggle'] ?? false;
    $columns = $data['columns'] ?? 3;
@endphp

<section class="td_pricing_section td_style_1" style="{{ $styles ?? '' }}">
    <div class="td_height_112 td_height_lg_75"></div>
    <div class="container">
        <div class="td_section_heading td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
            <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
                {{ $subtitle }}
            </p>
            <h2 class="td_section_title td_fs_48 td_mb_15">
                {{ $title }}
            </h2>
            <p class="td_section_subtitle td_fs_18 td_mb_0">
                {{ $description }}
            </p>
        </div>

        @if($billingToggle)
            <div class="td_billing_toggle td_mt_35 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                <label class="td_toggle_label">
                    <span class="td_toggle_text" data-billing="monthly">Monthly</span>
                    <input type="checkbox" class="td_toggle_input" id="billingToggle">
                    <span class="td_toggle_slider"></span>
                    <span class="td_toggle_text" data-billing="yearly">Yearly <span class="td_save_badge">Save 20%</span></span>
                </label>
            </div>
        @endif

        <div class="td_height_50 td_height_lg_50"></div>

        <div class="row g-4 justify-content-center">
            @forelse($plans as $index => $plan)
                <div class="col-lg-{{ 12 / $columns }} col-md-6">
                    <div class="td_pricing_card td_style_1 {{ !empty($plan['featured']) ? 'td_featured' : '' }} wow fadeInUp"
                         data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">

                        @if(!empty($plan['featured']))
                            <div class="td_featured_badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                Most Popular
                            </div>
                        @endif

                        <div class="td_pricing_header">
                            @if(!empty($plan['icon']))
                                <div class="td_plan_icon td_accent_color td_mb_20">
                                    @if(str_starts_with($plan['icon'], 'fa-'))
                                        <i class="fas {{ $plan['icon'] }} td_fs_36"></i>
                                    @else
                                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="40" height="40" rx="8" fill="currentColor" opacity="0.1"/>
                                            <path d="M20 10L25 20H15L20 10ZM20 25L25 35H15L20 25Z" fill="currentColor"/>
                                        </svg>
                                    @endif
                                </div>
                            @endif

                            <h3 class="td_plan_name td_fs_24 td_semibold td_mb_10">
                                {{ $plan['name'] ?? 'Plan Name' }}
                            </h3>

                            @if(!empty($plan['description']))
                                <p class="td_plan_description td_fs_14 td_opacity_7 td_mb_25">
                                    {{ $plan['description'] }}
                                </p>
                            @endif

                            <div class="td_pricing_amount">
                                <span class="td_currency td_fs_24">{{ $plan['currency'] ?? '$' }}</span>
                                <span class="td_price td_fs_56 td_bold" data-monthly="{{ $plan['price_monthly'] ?? $plan['price'] ?? '0' }}" data-yearly="{{ $plan['price_yearly'] ?? '0' }}">
                                    {{ $plan['price'] ?? '0' }}
                                </span>
                                <span class="td_period td_fs_16 td_opacity_7">/{{ $plan['period'] ?? 'month' }}</span>
                            </div>
                        </div>

                        <div class="td_pricing_body">
                            @if(!empty($plan['features']))
                                <ul class="td_features_list td_mp_0">
                                    @foreach($plan['features'] as $feature)
                                        <li class="td_feature_item {{ !empty($feature['included']) || empty($feature['included']) === false || $feature['included'] !== false ? 'td_included' : 'td_excluded' }}">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                @if(empty($feature['included']) || $feature['included'] === false)
                                                    <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                @else
                                                    <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                @endif
                                            </svg>
                                            <span>{{ is_array($feature) ? ($feature['text'] ?? '') : $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="td_pricing_footer">
                            <a href="{{ $plan['button_link'] ?? '#' }}"
                               class="td_btn td_style_1 td_radius_10 td_medium td_w_100">
                                <span class="td_btn_in {{ !empty($plan['featured']) ? 'td_white_color td_accent_bg' : 'td_heading_color td_accent_color_border' }}">
                                    <span>{{ $plan['button_text'] ?? 'Get Started' }}</span>
                                    <svg width="19" height="12" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18.5303 6.53033C18.8232 6.23744 18.8232 5.76256 18.5303 5.46967L13.7574 0.696699C13.4645 0.403806 12.9896 0.403806 12.6967 0.696699C12.4038 0.989593 12.4038 1.46447 12.6967 1.75736L16.9393 6L12.6967 10.2426C12.4038 10.5355 12.4038 11.0104 12.6967 11.3033C12.9896 11.5962 13.4645 11.5962 13.7574 11.3033L18.5303 6.53033ZM0 6.75H18V5.25H0V6.75Z" fill="currentColor"/>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                @for($i = 0; $i < 3; $i++)
                    <div class="col-lg-4 col-md-6">
                        <div class="td_pricing_card td_style_1 td_placeholder">
                            <div class="td_placeholder_icon td_mb_20"></div>
                            <div class="td_placeholder_line td_mb_10" style="width: 50%; margin-left: auto; margin-right: auto;"></div>
                            <div class="td_placeholder_line td_large td_mb_25"></div>
                            <div class="td_placeholder_line td_mb_10"></div>
                            <div class="td_placeholder_line td_mb_10"></div>
                            <div class="td_placeholder_line td_mb_10"></div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
    <div class="td_height_120 td_height_lg_80"></div>
</section>

<style>
.td_pricing_section {
    background: var(--td-light-bg, #f8fafc);
}

.td_billing_toggle {
    display: flex;
    justify-content: center;
}

.td_toggle_label {
    display: inline-flex;
    align-items: center;
    gap: 15px;
    cursor: pointer;
    user-select: none;
}

.td_toggle_text {
    font-size: 16px;
    font-weight: 600;
    color: var(--td-body-color, #64748b);
    transition: color 0.3s ease;
}

.td_toggle_text[data-billing="yearly"] {
    display: flex;
    align-items: center;
    gap: 8px;
}

.td_save_badge {
    background: var(--td-accent-color, #f59e0b);
    color: white;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.td_toggle_input {
    display: none;
}

.td_toggle_slider {
    position: relative;
    width: 50px;
    height: 26px;
    background: #e2e8f0;
    border-radius: 13px;
    transition: background 0.3s ease;
}

.td_toggle_slider::before {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: white;
    top: 3px;
    left: 3px;
    transition: transform 0.3s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.td_toggle_input:checked + .td_toggle_slider {
    background: var(--td-accent-color, #f59e0b);
}

.td_toggle_input:checked + .td_toggle_slider::before {
    transform: translateX(24px);
}

.td_pricing_card {
    background: white;
    border-radius: 20px;
    padding: 40px 30px;
    height: 100%;
    display: flex;
    flex-direction: column;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
    position: relative;
}

.td_pricing_card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.1);
}

.td_pricing_card.td_featured {
    border-color: var(--td-accent-color, #f59e0b);
    box-shadow: 0 10px 40px rgba(245,158,11,0.15);
}

.td_featured_badge {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--td-accent-color, #f59e0b);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.td_pricing_header {
    text-align: center;
    padding-bottom: 30px;
    border-bottom: 1px solid #e2e8f0;
}

.td_plan_icon {
    display: flex;
    justify-content: center;
}

.td_pricing_amount {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    gap: 5px;
}

.td_price {
    color: var(--td-heading-color, #1e293b);
    line-height: 1;
}

.td_currency,
.td_period {
    color: var(--td-body-color, #64748b);
}

.td_pricing_body {
    flex: 1;
    padding: 30px 0;
}

.td_features_list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.td_feature_item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    font-size: 15px;
    color: var(--td-body-color, #475569);
}

.td_feature_item svg {
    flex-shrink: 0;
}

.td_feature_item.td_included svg {
    stroke: var(--td-success-color, #10b981);
}

.td_feature_item.td_excluded {
    opacity: 0.4;
}

.td_feature_item.td_excluded svg {
    stroke: #ef4444;
}

.td_pricing_footer {
    padding-top: 20px;
}

.td_w_100 {
    width: 100%;
}

/* Placeholder styles */
.td_pricing_card.td_placeholder {
    animation: pulse 1.5s ease-in-out infinite;
}

.td_placeholder_icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: #e2e8f0;
    margin: 0 auto 20px;
}

.td_placeholder_line {
    height: 14px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 10px;
}

.td_placeholder_line.td_large {
    height: 50px;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 991px) {
    .td_pricing_card {
        padding: 30px 25px;
    }
}
</style>

<script>
// Billing toggle script
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('billingToggle');
    if (!toggle) return;

    toggle.addEventListener('change', function() {
        const prices = document.querySelectorAll('.td_price');
        const periods = document.querySelectorAll('.td_period');

        prices.forEach(price => {
            const monthly = price.getAttribute('data-monthly');
            const yearly = price.getAttribute('data-yearly');

            if (this.checked) {
                price.textContent = yearly || monthly;
            } else {
                price.textContent = monthly;
            }
        });

        periods.forEach(period => {
            period.textContent = this.checked ? '/year' : '/month';
        });
    });
});
</script>
