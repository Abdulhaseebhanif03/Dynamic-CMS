{{-- Newsletter Section --}}
@php
    $title = $data['title'] ?? 'Subscribe to Our Newsletter';
    $subtitle = $data['subtitle'] ?? 'Get updates about new products and special offers';
    $buttonText = $data['button_text'] ?? 'Subscribe';
    $placeholderText = $data['placeholder_text'] ?? 'Enter your email address';
    $backgroundImage = $data['background_image'] ?? '';
    $style = $data['style'] ?? 'gradient'; // gradient, image, simple
    $discountText = $data['discount_text'] ?? '';
    $privacyText = $data['privacy_text'] ?? 'We respect your privacy. Unsubscribe at any time.';
@endphp

<section class="newsletter-section style-{{ $style }}" style="
    @if($style === 'image' && $backgroundImage)
        --bg-image: url('{{ $backgroundImage }}');
    @endif
    {{ $styles ?? '' }}
">
    @if($style === 'image')
        <div class="newsletter-overlay"></div>
    @endif
    <div class="container">
        <div class="newsletter-wrapper">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-8 text-center">
                    @if($discountText)
                        <span class="discount-badge">
                            <i class="fas fa-gift me-1"></i>{{ $discountText }}
                        </span>
                    @endif
                    <h2 class="newsletter-title">{{ $title }}</h2>
                    <p class="newsletter-subtitle">{{ $subtitle }}</p>

                    <form class="newsletter-form" action="#" method="POST">
                        @csrf
                        <div class="form-group">
                            <input type="email" name="email" placeholder="{{ $placeholderText }}" required>
                            <button type="submit" class="btn-subscribe">
                                {{ $buttonText }}
                                <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>

                    @if($privacyText)
                        <p class="privacy-text">
                            <i class="fas fa-lock me-1"></i>{{ $privacyText }}
                        </p>
                    @endif

                    <div class="newsletter-features">
                        <div class="feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Exclusive Deals</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Early Access</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-check-circle"></i>
                            <span>No Spam</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.newsletter-section {
    padding: 80px 0;
    position: relative;
}

.newsletter-section.style-gradient {
    background: linear-gradient(135deg, var(--primary-color, #2563eb) 0%, var(--secondary-color, #7c3aed) 100%);
}

.newsletter-section.style-image {
    background: var(--bg-image) center/cover no-repeat;
}

.newsletter-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
}

.newsletter-section.style-simple {
    background: var(--light-color, #f8fafc);
}

.newsletter-section .container {
    position: relative;
    z-index: 2;
}

.discount-badge {
    display: inline-block;
    background: var(--accent-color, #f59e0b);
    color: white;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
}

.newsletter-title {
    font-size: 40px;
    font-weight: 700;
    margin-bottom: 15px;
}

.newsletter-section.style-gradient .newsletter-title,
.newsletter-section.style-image .newsletter-title {
    color: white;
}

.newsletter-section.style-simple .newsletter-title {
    color: var(--dark-color, #1e293b);
}

.newsletter-subtitle {
    font-size: 18px;
    margin-bottom: 35px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.newsletter-section.style-gradient .newsletter-subtitle,
.newsletter-section.style-image .newsletter-subtitle {
    color: rgba(255, 255, 255, 0.9);
}

.newsletter-section.style-simple .newsletter-subtitle {
    color: #64748b;
}

.newsletter-form {
    max-width: 550px;
    margin: 0 auto 20px;
}

.newsletter-form .form-group {
    display: flex;
    background: white;
    border-radius: 50px;
    padding: 8px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

.newsletter-form input {
    flex: 1;
    border: none;
    padding: 15px 25px;
    font-size: 16px;
    background: transparent;
    outline: none;
}

.newsletter-form input::placeholder {
    color: #94a3b8;
}

.btn-subscribe {
    background: var(--primary-color, #2563eb);
    color: white;
    border: none;
    padding: 15px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-section.style-simple .btn-subscribe {
    background: var(--primary-color, #2563eb);
}

.btn-subscribe:hover {
    background: var(--secondary-color, #7c3aed);
    transform: scale(1.02);
}

.privacy-text {
    font-size: 13px;
    margin-bottom: 25px;
}

.newsletter-section.style-gradient .privacy-text,
.newsletter-section.style-image .privacy-text {
    color: rgba(255, 255, 255, 0.7);
}

.newsletter-section.style-simple .privacy-text {
    color: #94a3b8;
}

.newsletter-features {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.newsletter-features .feature {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.newsletter-section.style-gradient .feature,
.newsletter-section.style-image .feature {
    color: rgba(255, 255, 255, 0.9);
}

.newsletter-section.style-simple .feature {
    color: #475569;
}

.newsletter-features .feature i {
    color: var(--success-color, #10b981);
}

@media (max-width: 768px) {
    .newsletter-title { font-size: 28px; }
    .newsletter-form .form-group {
        flex-direction: column;
        border-radius: 15px;
        gap: 10px;
    }
    .btn-subscribe {
        width: 100%;
        border-radius: 50px;
    }
}
</style>
