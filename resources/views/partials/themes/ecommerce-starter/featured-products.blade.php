{{-- Featured Products Section --}}
@php
    $title = $data['title'] ?? 'Featured Products';
    $subtitle = $data['subtitle'] ?? 'Handpicked products just for you';
    $products = $data['products'] ?? [];
    $columns = $data['columns'] ?? 4;
    $showBadge = $data['show_badge'] ?? true;
    $showRating = $data['show_rating'] ?? true;
    $viewAllLink = $data['view_all_link'] ?? '/products';
    $viewAllText = $data['view_all_text'] ?? 'View All Products';
@endphp

<section class="featured-products-section" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2 class="section-title">{{ $title }}</h2>
                <p class="section-subtitle">{{ $subtitle }}</p>
            </div>
            @if($viewAllLink)
                <a href="{{ $viewAllLink }}" class="btn btn-outline-view-all">
                    {{ $viewAllText }} <i class="fas fa-arrow-right ms-2"></i>
                </a>
            @endif
        </div>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-xl-{{ 12 / $columns }} col-lg-4 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            @if($showBadge && isset($product['badge']))
                                <span class="product-badge {{ $product['badge_type'] ?? 'new' }}">
                                    {{ $product['badge'] }}
                                </span>
                            @endif
                            <img src="{{ $product['image'] ?? '' }}" alt="{{ $product['name'] ?? 'Product' }}" loading="lazy">
                            <div class="product-actions">
                                <button class="action-btn" title="Quick View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn" title="Add to Wishlist">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="action-btn" title="Compare">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                            </div>
                            <a href="{{ $product['link'] ?? '#' }}" class="add-to-cart-btn">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </a>
                        </div>
                        <div class="product-info">
                            @if(isset($product['category']))
                                <span class="product-category">{{ $product['category'] }}</span>
                            @endif
                            <h3 class="product-name">
                                <a href="{{ $product['link'] ?? '#' }}">{{ $product['name'] ?? 'Product Name' }}</a>
                            </h3>
                            @if($showRating && isset($product['rating']))
                                <div class="product-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $product['rating'] ? 'filled' : '' }}"></i>
                                    @endfor
                                    @if(isset($product['reviews']))
                                        <span class="review-count">({{ $product['reviews'] }})</span>
                                    @endif
                                </div>
                            @endif
                            <div class="product-price">
                                @if(isset($product['sale_price']))
                                    <span class="original-price">${{ number_format($product['price'] ?? 0, 2) }}</span>
                                    <span class="sale-price">${{ number_format($product['sale_price'], 2) }}</span>
                                @else
                                    <span class="current-price">${{ number_format($product['price'] ?? 0, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                @for($i = 0; $i < 4; $i++)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="product-card placeholder-product">
                            <div class="product-image">
                                <div class="placeholder-img"></div>
                            </div>
                            <div class="product-info">
                                <div class="placeholder-text"></div>
                                <div class="placeholder-text short"></div>
                            </div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
</section>

<style>
.featured-products-section {
    padding: 80px 0;
    background: white;
}

.section-header {
    margin-bottom: 40px;
    gap: 20px;
}

.section-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
    margin-bottom: 10px;
}

.section-subtitle {
    font-size: 16px;
    color: #64748b;
    margin-bottom: 0;
}

.btn-outline-view-all {
    border: 2px solid var(--primary-color, #2563eb);
    color: var(--primary-color, #2563eb);
    padding: 12px 25px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-view-all:hover {
    background: var(--primary-color, #2563eb);
    color: white;
}

.product-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.product-image {
    position: relative;
    height: 280px;
    overflow: hidden;
    background: #f8fafc;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.08);
}

.product-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    z-index: 2;
}

.product-badge.new {
    background: var(--primary-color, #2563eb);
    color: white;
}

.product-badge.sale {
    background: #ef4444;
    color: white;
}

.product-badge.hot {
    background: var(--accent-color, #f59e0b);
    color: white;
}

.product-actions {
    position: absolute;
    top: 15px;
    right: 15px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transform: translateX(20px);
    transition: all 0.3s ease;
}

.product-card:hover .product-actions {
    opacity: 1;
    transform: translateX(0);
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.action-btn:hover {
    background: var(--primary-color, #2563eb);
    color: white;
}

.add-to-cart-btn {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: var(--primary-color, #2563eb);
    color: white;
    text-align: center;
    padding: 14px;
    font-weight: 600;
    text-decoration: none;
    transform: translateY(100%);
    transition: all 0.3s ease;
}

.product-card:hover .add-to-cart-btn {
    transform: translateY(0);
}

.add-to-cart-btn:hover {
    background: var(--secondary-color, #7c3aed);
    color: white;
}

.product-info {
    padding: 20px;
}

.product-category {
    font-size: 12px;
    color: var(--primary-color, #2563eb);
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.product-name {
    font-size: 16px;
    font-weight: 600;
    margin: 8px 0;
    line-height: 1.4;
}

.product-name a {
    color: var(--dark-color, #1e293b);
    text-decoration: none;
    transition: color 0.3s ease;
}

.product-name a:hover {
    color: var(--primary-color, #2563eb);
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 3px;
    margin-bottom: 10px;
}

.product-rating .fa-star {
    font-size: 12px;
    color: #e2e8f0;
}

.product-rating .fa-star.filled {
    color: var(--accent-color, #f59e0b);
}

.review-count {
    font-size: 12px;
    color: #94a3b8;
    margin-left: 5px;
}

.product-price {
    display: flex;
    align-items: center;
    gap: 10px;
}

.current-price {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
}

.sale-price {
    font-size: 20px;
    font-weight: 700;
    color: #ef4444;
}

.original-price {
    font-size: 16px;
    color: #94a3b8;
    text-decoration: line-through;
}

/* Placeholder styles */
.placeholder-product .placeholder-img {
    width: 100%;
    height: 280px;
    background: linear-gradient(90deg, #e2e8f0 0%, #f1f5f9 50%, #e2e8f0 100%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
}

.placeholder-text {
    height: 16px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 10px;
}

.placeholder-text.short {
    width: 60%;
}

@media (max-width: 768px) {
    .section-title { font-size: 28px; }
    .product-image { height: 220px; }
}
</style>
