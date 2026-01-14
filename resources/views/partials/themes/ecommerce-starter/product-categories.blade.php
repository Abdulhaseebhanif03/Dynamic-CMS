{{-- Product Categories Section --}}
@php
    $title = $data['title'] ?? 'Shop by Category';
    $subtitle = $data['subtitle'] ?? 'Browse our most popular categories';
    $categories = $data['categories'] ?? [];
    $columns = $data['columns'] ?? 4;
    $showCounts = $data['show_counts'] ?? true;
@endphp

<section class="product-categories-section" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">{{ $title }}</h2>
            <p class="section-subtitle">{{ $subtitle }}</p>
        </div>

        <div class="row g-4">
            @forelse($categories as $category)
                <div class="col-lg-{{ 12 / $columns }} col-md-6 col-sm-6">
                    <a href="{{ $category['link'] ?? '#' }}" class="category-card">
                        <div class="category-image">
                            <img src="{{ $category['image'] ?? '' }}" alt="{{ $category['name'] ?? 'Category' }}" loading="lazy">
                            <div class="category-overlay"></div>
                        </div>
                        <div class="category-content">
                            <h3 class="category-name">{{ $category['name'] ?? 'Category Name' }}</h3>
                            @if($showCounts && isset($category['count']))
                                <span class="category-count">{{ $category['count'] }} Products</span>
                            @endif
                            <span class="category-cta">
                                Shop Now <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                </div>
            @empty
                @for($i = 0; $i < 4; $i++)
                    <div class="col-lg-3 col-md-6">
                        <div class="category-card placeholder-card">
                            <div class="category-image">
                                <div class="placeholder-image"></div>
                            </div>
                            <div class="category-content">
                                <h3 class="category-name">Category {{ $i + 1 }}</h3>
                                <span class="category-count">0 Products</span>
                            </div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
</section>

<style>
.product-categories-section {
    padding: 80px 0;
    background: var(--light-color, #f8fafc);
}

.section-header {
    margin-bottom: 50px;
}

.section-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
    margin-bottom: 15px;
}

.section-subtitle {
    font-size: 18px;
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
}

.category-card {
    display: block;
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    text-decoration: none;
    height: 280px;
    transition: all 0.4s ease;
}

.category-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.category-image {
    position: absolute;
    inset: 0;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.1);
}

.category-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 50%, transparent 100%);
}

.category-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 25px;
    color: white;
    z-index: 2;
}

.category-name {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 5px;
    color: white;
}

.category-count {
    display: block;
    font-size: 14px;
    color: rgba(255,255,255,0.8);
    margin-bottom: 10px;
}

.category-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 500;
    color: var(--accent-color, #f59e0b);
    opacity: 0;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

.category-card:hover .category-cta {
    opacity: 1;
    transform: translateY(0);
}

.category-cta i {
    transition: transform 0.3s ease;
}

.category-card:hover .category-cta i {
    transform: translateX(5px);
}

.placeholder-card {
    background: #e2e8f0;
}

.placeholder-image {
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, #e2e8f0 0%, #f1f5f9 50%, #e2e8f0 100%);
    animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

@media (max-width: 768px) {
    .category-card { height: 220px; }
    .section-title { font-size: 28px; }
}
</style>
