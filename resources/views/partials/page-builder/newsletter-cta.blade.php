{{-- Newsletter CTA Section - Email Subscription --}}
@php
    $data = $section ?? $data ?? [];
    $title = $data['title'] ?? 'Stay Updated with Our Newsletter';
    $description = $data['description'] ?? 'Subscribe to get the latest news, updates, and special offers';
    $buttonText = $data['button_text'] ?? 'Subscribe Now';
    $placeholderText = $data['placeholder_text'] ?? 'Enter your email address';
    $privacyText = $data['privacy_text'] ?? 'We respect your privacy. Unsubscribe at any time.';
    $backgroundImage = $data['background_image'] ?? '';
    $style = $data['style'] ?? 'gradient'; // gradient, solid, image
    $discountText = $data['discount_text'] ?? '';
@endphp

<section class="td_newsletter_section td_style_1 td_newsletter_{{ $style }}"
    style="{{ $styles ?? '' }} {{ $backgroundImage ? 'background-image: url(' . asset($backgroundImage) . ');' : '' }}">
    <div class="td_newsletter_overlay"></div>
    <div class="container">
        <div class="td_newsletter_content">
            <div class="row align-items-center">
                <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
                    @if($discountText)
                        <div class="td_discount_badge td_mb_15">
                            <span class="td_badge_icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="currentColor"/>
                                </svg>
                            </span>
                            {{ $discountText }}
                        </div>
                    @endif

                    <h2 class="td_newsletter_title td_fs_48 td_white_color td_mb_15">
                        {{ $title }}
                    </h2>
                    <p class="td_newsletter_description td_fs_18 td_white_color td_opacity_8 td_mb_0">
                        {{ $description }}
                    </p>
                </div>

                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s">
                    <div class="td_newsletter_form_wrap">
                        <form action="{{ url('/newsletter/subscribe') }}" method="POST" class="td_newsletter_form">
                            @csrf
                            <div class="td_form_group">
                                <input
                                    type="email"
                                    name="email"
                                    placeholder="{{ $placeholderText }}"
                                    required
                                    class="td_form_control"
                                >
                                <button type="submit" class="td_btn td_style_1 td_radius_10">
                                    <span class="td_btn_in td_white_color td_accent_bg">
                                        <span>{{ $buttonText }}</span>
                                        <svg width="19" height="12" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M18.5303 6.53033C18.8232 6.23744 18.8232 5.76256 18.5303 5.46967L13.7574 0.696699C13.4645 0.403806 12.9896 0.403806 12.6967 0.696699C12.4038 0.989593 12.4038 1.46447 12.6967 1.75736L16.9393 6L12.6967 10.2426C12.4038 10.5355 12.4038 11.0104 12.6967 11.3033C12.9896 11.5962 13.4645 11.5962 13.7574 11.3033L18.5303 6.53033ZM0 6.75H18V5.25H0V6.75Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                            @if($privacyText)
                                <p class="td_privacy_text td_fs_14 td_white_color td_opacity_7 td_mt_10 td_mb_0">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="margin-right: 5px; vertical-align: middle;">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                                    </svg>
                                    {{ $privacyText }}
                                </p>
                            @endif
                        </form>

                        <div class="td_newsletter_features td_mt_25">
                            <div class="td_feature_item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                </svg>
                                <span>Weekly Updates</span>
                            </div>
                            <div class="td_feature_item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                </svg>
                                <span>Exclusive Offers</span>
                            </div>
                            <div class="td_feature_item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                </svg>
                                <span>No Spam</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="td_newsletter_shapes">
        <div class="td_shape td_shape_1"></div>
        <div class="td_shape td_shape_2"></div>
        <div class="td_shape td_shape_3"></div>
    </div>
</section>

<style>
.td_newsletter_section {
    position: relative;
    padding: 80px 0;
    overflow: hidden;
}

.td_newsletter_gradient {
    background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
}

.td_newsletter_solid {
    background: var(--td-accent-color, #f59e0b);
}

.td_newsletter_image {
    background-size: cover;
    background-position: center;
}

.td_newsletter_overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(var(--gradient-direction, 135deg), color-mix(in srgb, var(--gradient-primary-start, #667eea) 90%, transparent), color-mix(in srgb, var(--gradient-primary-end, #764ba2) 85%, transparent));
    z-index: 1;
}

.td_newsletter_section .container {
    position: relative;
    z-index: 2;
}

.td_discount_badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding: 10px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    color: white;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.td_badge_icon {
    display: flex;
    color: var(--td-accent-color, #f59e0b);
}

.td_newsletter_title {
    line-height: 1.2;
}

.td_newsletter_form_wrap {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 35px;
    border: 1px solid rgba(255,255,255,0.15);
}

.td_form_group {
    display: flex;
    gap: 10px;
    align-items: stretch;
}

.td_form_control {
    flex: 1;
    padding: 18px 25px;
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 12px;
    background: rgba(255,255,255,0.95);
    font-size: 16px;
    color: var(--td-heading-color, #1e293b);
    transition: all 0.3s ease;
}

.td_form_control:focus {
    outline: none;
    border-color: white;
    background: white;
}

.td_form_control::placeholder {
    color: #94a3b8;
}

.td_form_group .td_btn {
    flex-shrink: 0;
    white-space: nowrap;
}

.td_newsletter_features {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.td_feature_item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: white;
    font-size: 14px;
}

.td_feature_item svg {
    fill: var(--td-accent-color, #f59e0b);
}

/* Animated shapes */
.td_newsletter_shapes {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
}

.td_shape {
    position: absolute;
    opacity: 0.1;
}

.td_shape_1 {
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, white 0%, transparent 70%);
    top: -100px;
    right: -50px;
    animation: float 6s ease-in-out infinite;
}

.td_shape_2 {
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, white 0%, transparent 70%);
    bottom: -50px;
    left: 10%;
    animation: float 8s ease-in-out infinite reverse;
}

.td_shape_3 {
    width: 150px;
    height: 150px;
    background: radial-gradient(circle, white 0%, transparent 70%);
    top: 50%;
    left: -50px;
    animation: float 7s ease-in-out infinite;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(-20px) rotate(10deg);
    }
}

@media (max-width: 991px) {
    .td_newsletter_section {
        padding: 60px 0;
    }

    .td_newsletter_title {
        font-size: 36px;
        margin-bottom: 15px;
    }

    .td_newsletter_form_wrap {
        margin-top: 30px;
        padding: 25px;
    }

    .td_form_group {
        flex-direction: column;
    }
}

@media (max-width: 767px) {
    .td_newsletter_title {
        font-size: 28px;
    }

    .td_newsletter_features {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
