{{-- About Store Section --}}
@php
    $title = $data['title'] ?? 'About Our Store';
    $subtitle = $data['subtitle'] ?? 'Your trusted shopping destination';
    $description = $data['description'] ?? 'We are committed to providing the best products and shopping experience for our customers. With years of experience in the industry, we understand what our customers need.';
    $image = $data['image'] ?? '';
    $buttonText = $data['button_text'] ?? 'Learn More';
    $buttonLink = $data['button_link'] ?? '/about';
    $stats = $data['stats'] ?? [
        ['value' => '10K+', 'label' => 'Happy Customers'],
        ['value' => '500+', 'label' => 'Products'],
        ['value' => '24/7', 'label' => 'Support'],
        ['value' => '99%', 'label' => 'Satisfaction'],
    ];
    $features = $data['features'] ?? [];
    $layout = $data['layout'] ?? 'image-right'; // image-right, image-left
@endphp

<section class="about-store-section" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="row align-items-center g-5 {{ $layout === 'image-left' ? 'flex-row-reverse' : '' }}">
            <div class="col-lg-6">
                <div class="about-content">
                    <span class="about-tag">
                        <i class="fas fa-store me-2"></i>About Us
                    </span>
                    <h2 class="about-title">{{ $title }}</h2>
                    <p class="about-subtitle">{{ $subtitle }}</p>
                    <p class="about-description">{!! $description !!}</p>

                    @if(count($features) > 0)
                        <ul class="about-features">
                            @foreach($features as $feature)
                                <li>
                                    <i class="{{ $feature['icon'] ?? 'fas fa-check-circle' }}"></i>
                                    <span>{{ $feature['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if($buttonText)
                        <a href="{{ $buttonLink }}" class="btn btn-about">
                            {{ $buttonText }}
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-image-wrapper">
                    @if($image)
                        <img src="{{ $image }}" alt="{{ $title }}" class="about-image" loading="lazy">
                    @else
                        <div class="placeholder-image">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif
                    <div class="floating-badge">
                        <span class="badge-value">{{ $stats[0]['value'] ?? '10K+' }}</span>
                        <span class="badge-label">{{ $stats[0]['label'] ?? 'Customers' }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if(count($stats) > 0)
            <div class="stats-row">
                @foreach($stats as $stat)
                    <div class="stat-item">
                        <span class="stat-value">{{ $stat['value'] }}</span>
                        <span class="stat-label">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<style>
.about-store-section {
    padding: 80px 0;
    background: white;
}

.about-tag {
    display: inline-block;
    background: rgba(37, 99, 235, 0.1);
    color: var(--primary-color, #2563eb);
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 20px;
}

.about-title {
    font-size: 40px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
    margin-bottom: 15px;
    line-height: 1.2;
}

.about-subtitle {
    font-size: 20px;
    color: var(--primary-color, #2563eb);
    font-weight: 500;
    margin-bottom: 20px;
}

.about-description {
    font-size: 16px;
    color: #64748b;
    line-height: 1.8;
    margin-bottom: 25px;
}

.about-features {
    list-style: none;
    padding: 0;
    margin: 0 0 30px 0;
}

.about-features li {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    font-size: 16px;
    color: #475569;
}

.about-features li i {
    color: var(--success-color, #10b981);
    font-size: 18px;
}

.btn-about {
    background: var(--primary-color, #2563eb);
    color: white;
    padding: 15px 35px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-about:hover {
    background: var(--secondary-color, #7c3aed);
    color: white;
    transform: translateX(5px);
}

.about-image-wrapper {
    position: relative;
}

.about-image {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
}

.placeholder-image {
    width: 100%;
    height: 450px;
    background: #f1f5f9;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.placeholder-image i {
    font-size: 80px;
    color: #cbd5e1;
}

.floating-badge {
    position: absolute;
    bottom: -20px;
    left: -20px;
    background: var(--primary-color, #2563eb);
    color: white;
    padding: 25px 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
}

.floating-badge .badge-value {
    display: block;
    font-size: 32px;
    font-weight: 700;
    line-height: 1;
}

.floating-badge .badge-label {
    font-size: 14px;
    opacity: 0.9;
}

.stats-row {
    display: flex;
    justify-content: center;
    gap: 60px;
    margin-top: 60px;
    padding-top: 60px;
    border-top: 1px solid #e2e8f0;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-value {
    display: block;
    font-size: 42px;
    font-weight: 700;
    color: var(--primary-color, #2563eb);
    line-height: 1;
    margin-bottom: 8px;
}

.stat-label {
    font-size: 15px;
    color: #64748b;
}

@media (max-width: 992px) {
    .about-title { font-size: 32px; }
    .floating-badge {
        bottom: auto;
        top: -20px;
        right: 20px;
        left: auto;
    }
}

@media (max-width: 576px) {
    .stats-row { gap: 30px; }
    .stat-value { font-size: 32px; }
}
</style>
