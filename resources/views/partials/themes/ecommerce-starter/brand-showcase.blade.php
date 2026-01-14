{{-- Brand Showcase Section --}}
@php
    $title = $data['title'] ?? 'Trusted by Top Brands';
    $subtitle = $data['subtitle'] ?? '';
    $brands = $data['brands'] ?? [];
    $style = $data['display_style'] ?? 'grid'; // grid, carousel, marquee
    $grayscale = $data['grayscale'] ?? true;
    $backgroundColor = $data['background_color'] ?? '#f8fafc';
@endphp

<section class="brand-showcase-section" style="background: {{ $backgroundColor }}; {{ $styles ?? '' }}">
    <div class="container">
        @if($title)
            <div class="section-header text-center">
                <h2 class="section-title">{{ $title }}</h2>
                @if($subtitle)
                    <p class="section-subtitle">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        <div class="brands-wrapper {{ $style }} {{ $grayscale ? 'grayscale' : '' }}">
            @forelse($brands as $brand)
                <div class="brand-item">
                    @if(isset($brand['link']))
                        <a href="{{ $brand['link'] }}" target="_blank" rel="noopener">
                            <img src="{{ $brand['logo'] ?? '' }}" alt="{{ $brand['name'] ?? 'Brand' }}" loading="lazy">
                        </a>
                    @else
                        <img src="{{ $brand['logo'] ?? '' }}" alt="{{ $brand['name'] ?? 'Brand' }}" loading="lazy">
                    @endif
                </div>
            @empty
                @for($i = 0; $i < 6; $i++)
                    <div class="brand-item placeholder">
                        <div class="placeholder-logo"></div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
</section>

<style>
.brand-showcase-section {
    padding: 60px 0;
}

.brand-showcase-section .section-header {
    margin-bottom: 40px;
}

.brand-showcase-section .section-title {
    font-size: 28px;
    font-weight: 600;
    color: var(--dark-color, #1e293b);
    margin-bottom: 10px;
}

.brand-showcase-section .section-subtitle {
    font-size: 16px;
    color: #64748b;
}

.brands-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 40px;
}

.brands-wrapper.grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 30px;
}

.brand-item {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    transition: all 0.3s ease;
}

.brand-item img {
    max-width: 140px;
    max-height: 60px;
    object-fit: contain;
    transition: all 0.3s ease;
}

.brands-wrapper.grayscale .brand-item img {
    filter: grayscale(100%);
    opacity: 0.6;
}

.brands-wrapper.grayscale .brand-item:hover img {
    filter: grayscale(0%);
    opacity: 1;
}

.brand-item:hover img {
    transform: scale(1.1);
}

.brand-item.placeholder {
    background: #e2e8f0;
    border-radius: 10px;
    min-height: 80px;
}

.placeholder-logo {
    width: 100px;
    height: 40px;
    background: linear-gradient(90deg, #e2e8f0 0%, #f1f5f9 50%, #e2e8f0 100%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
    border-radius: 4px;
}

/* Marquee style */
.brands-wrapper.marquee {
    overflow: hidden;
    position: relative;
}

.brands-wrapper.marquee::before,
.brands-wrapper.marquee::after {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 100px;
    z-index: 2;
}

.brands-wrapper.marquee::before {
    left: 0;
    background: linear-gradient(to right, var(--light-color, #f8fafc), transparent);
}

.brands-wrapper.marquee::after {
    right: 0;
    background: linear-gradient(to left, var(--light-color, #f8fafc), transparent);
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

@media (max-width: 992px) {
    .brands-wrapper.grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 768px) {
    .brands-wrapper.grid {
        grid-template-columns: repeat(3, 1fr);
    }
    .brand-item img {
        max-width: 100px;
    }
}

@media (max-width: 576px) {
    .brands-wrapper.grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
