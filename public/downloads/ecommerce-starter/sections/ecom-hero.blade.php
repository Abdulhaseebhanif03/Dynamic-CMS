{{-- Ecommerce Hero Section --}}
@php
    $title = $data['title'] ?? 'Discover Amazing Products';
    $subtitle = $data['subtitle'] ?? 'Shop the latest trends with exclusive deals';
    $buttonText = $data['button_text'] ?? 'Shop Now';
    $buttonLink = $data['button_link'] ?? '/shop';
    $secondaryButtonText = $data['secondary_button_text'] ?? 'View Catalog';
    $secondaryButtonLink = $data['secondary_button_link'] ?? '/catalog';
    $backgroundImage = $data['background_image'] ?? '';
    $overlayOpacity = $data['overlay_opacity'] ?? '0.5';
    $alignment = $data['alignment'] ?? 'left';
    $badgeText = $data['badge_text'] ?? '';
    $discountText = $data['discount_text'] ?? '';
@endphp

<section class="ecom-hero-section" style="
    --hero-bg: url('{{ $backgroundImage }}');
    --overlay-opacity: {{ $overlayOpacity }};
    {{ $styles ?? '' }}
">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-7 {{ $alignment === 'center' ? 'mx-auto text-center' : '' }}">
                @if($badgeText)
                    <span class="hero-badge animate-fade-in">
                        <i class="fas fa-fire me-1"></i>{{ $badgeText }}
                    </span>
                @endif

                @if($discountText)
                    <div class="discount-banner animate-slide-up">
                        <span class="discount-text">{{ $discountText }}</span>
                    </div>
                @endif

                <h1 class="hero-title animate-slide-up">{!! $title !!}</h1>
                <p class="hero-subtitle animate-slide-up delay-1">{{ $subtitle }}</p>

                <div class="hero-buttons animate-slide-up delay-2">
                    <a href="{{ $buttonLink }}" class="btn btn-hero-primary">
                        <i class="fas fa-shopping-bag me-2"></i>{{ $buttonText }}
                    </a>
                    @if($secondaryButtonText)
                        <a href="{{ $secondaryButtonLink }}" class="btn btn-hero-secondary">
                            {{ $secondaryButtonText }}
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    @endif
                </div>

                <div class="hero-features animate-fade-in delay-3">
                    <div class="feature-item">
                        <i class="fas fa-truck"></i>
                        <span>Free Shipping</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-undo"></i>
                        <span>Easy Returns</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure Payment</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.ecom-hero-section {
    position: relative;
    background: var(--hero-bg) center/cover no-repeat;
    min-height: 75vh;
    display: flex;
    align-items: center;
    padding: 80px 0;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,0,0,var(--overlay-opacity)) 0%, rgba(0,0,0,calc(var(--overlay-opacity) - 0.2)) 100%);
}

.ecom-hero-section .container {
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-block;
    background: var(--accent-color, #f59e0b);
    color: white;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.discount-banner {
    margin-bottom: 20px;
}

.discount-text {
    background: linear-gradient(90deg, var(--primary-color, #2563eb), var(--secondary-color, #7c3aed));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 24px;
    font-weight: 700;
}

.hero-title {
    font-size: 56px;
    font-weight: 800;
    color: white;
    line-height: 1.2;
    margin-bottom: 20px;
}

.hero-subtitle {
    font-size: 20px;
    color: rgba(255,255,255,0.9);
    margin-bottom: 35px;
    line-height: 1.6;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 40px;
}

.btn-hero-primary {
    background: var(--primary-color, #2563eb);
    color: white;
    padding: 16px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    border: none;
}

.btn-hero-primary:hover {
    background: var(--secondary-color, #7c3aed);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.4);
}

.btn-hero-secondary {
    background: transparent;
    color: white;
    padding: 16px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    border: 2px solid rgba(255,255,255,0.5);
    transition: all 0.3s ease;
}

.btn-hero-secondary:hover {
    background: white;
    color: var(--dark-color, #1e293b);
    border-color: white;
}

.hero-features {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255,255,255,0.9);
    font-size: 14px;
}

.feature-item i {
    color: var(--accent-color, #f59e0b);
    font-size: 18px;
}

/* Animations */
.animate-fade-in {
    animation: fadeIn 0.8s ease forwards;
}

.animate-slide-up {
    animation: slideUp 0.8s ease forwards;
}

.delay-1 { animation-delay: 0.2s; }
.delay-2 { animation-delay: 0.4s; }
.delay-3 { animation-delay: 0.6s; }

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
    .hero-title { font-size: 36px; }
    .hero-subtitle { font-size: 16px; }
    .hero-buttons { justify-content: center; }
    .hero-features { justify-content: center; }
}
</style>
