{{-- Product Grid Section (Tab-based) --}}
@php
    $title = $data['title'] ?? 'Our Products';
    $subtitle = $data['subtitle'] ?? 'Browse our collection';
    $tabs = $data['tabs'] ?? [
        ['name' => 'All', 'filter' => 'all'],
        ['name' => 'New Arrivals', 'filter' => 'new'],
        ['name' => 'Best Sellers', 'filter' => 'bestseller'],
        ['name' => 'On Sale', 'filter' => 'sale'],
    ];
    $products = $data['products'] ?? [];
    $columns = $data['columns'] ?? 4;
    $showLoadMore = $data['show_load_more'] ?? true;
    $loadMoreLink = $data['load_more_link'] ?? '#';
@endphp

<section class="product-grid-section" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">{{ $title }}</h2>
            <p class="section-subtitle">{{ $subtitle }}</p>
        </div>

        @if(count($tabs) > 0)
            <div class="product-tabs">
                @foreach($tabs as $index => $tab)
                    <button class="tab-btn {{ $index === 0 ? 'active' : '' }}" data-filter="{{ $tab['filter'] ?? 'all' }}">
                        {{ $tab['name'] }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="products-grid">
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-xl-{{ 12 / $columns }} col-lg-4 col-md-6 product-item" data-category="{{ $product['category_filter'] ?? 'all' }}">
                        <div class="product-card">
                            <div class="product-image">
                                @if(isset($product['badge']))
                                    <span class="product-badge {{ $product['badge_type'] ?? 'new' }}">
                                        {{ $product['badge'] }}
                                    </span>
                                @endif
                                @if(isset($product['discount_percent']))
                                    <span class="discount-tag">-{{ $product['discount_percent'] }}%</span>
                                @endif
                                <img src="{{ $product['image'] ?? '' }}" alt="{{ $product['name'] ?? 'Product' }}" loading="lazy">
                                <div class="product-overlay">
                                    <div class="overlay-actions">
                                        <button class="action-btn quick-view" title="Quick View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ $product['link'] ?? '#' }}" class="action-btn add-cart" title="Add to Cart">
                                            <i class="fas fa-shopping-cart"></i>
                                        </a>
                                        <button class="action-btn wishlist" title="Add to Wishlist">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="product-details">
                                @if(isset($product['category']))
                                    <span class="product-category">{{ $product['category'] }}</span>
                                @endif
                                <h3 class="product-name">
                                    <a href="{{ $product['link'] ?? '#' }}">{{ $product['name'] ?? 'Product Name' }}</a>
                                </h3>
                                @if(isset($product['rating']))
                                    <div class="product-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $product['rating'] ? 'filled' : '' }}"></i>
                                        @endfor
                                        <span class="rating-count">({{ $product['reviews'] ?? 0 }})</span>
                                    </div>
                                @endif
                                <div class="product-price">
                                    @if(isset($product['sale_price']))
                                        <span class="old-price">${{ number_format($product['price'] ?? 0, 2) }}</span>
                                        <span class="current-price">${{ number_format($product['sale_price'], 2) }}</span>
                                    @else
                                        <span class="current-price">${{ number_format($product['price'] ?? 0, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    @for($i = 0; $i < 8; $i++)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="product-card placeholder-card">
                                <div class="product-image">
                                    <div class="placeholder-img"></div>
                                </div>
                                <div class="product-details">
                                    <div class="placeholder-line"></div>
                                    <div class="placeholder-line short"></div>
                                </div>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>
        </div>

        @if($showLoadMore)
            <div class="text-center mt-5">
                <a href="{{ $loadMoreLink }}" class="btn btn-load-more">
                    <i class="fas fa-sync-alt me-2"></i>Load More Products
                </a>
            </div>
        @endif
    </div>
</section>

<style>
.product-grid-section {
    padding: 80px 0;
    background: white;
}

.product-grid-section .section-header {
    margin-bottom: 30px;
}

.product-grid-section .section-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
    margin-bottom: 10px;
}

.product-grid-section .section-subtitle {
    font-size: 16px;
    color: #64748b;
}

.product-tabs {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.tab-btn {
    background: transparent;
    border: 2px solid #e2e8f0;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 500;
    color: #64748b;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-btn:hover,
.tab-btn.active {
    background: var(--primary-color, #2563eb);
    border-color: var(--primary-color, #2563eb);
    color: white;
}

.product-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
}

.product-image {
    position: relative;
    height: 260px;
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
    top: 12px;
    left: 12px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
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

.product-badge.bestseller {
    background: var(--accent-color, #f59e0b);
    color: white;
}

.discount-tag {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #ef4444;
    color: white;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
}

.product-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.overlay-actions {
    display: flex;
    gap: 10px;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.product-card:hover .overlay-actions {
    transform: translateY(0);
}

.action-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: white;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--dark-color, #1e293b);
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.action-btn:hover {
    background: var(--primary-color, #2563eb);
    color: white;
    transform: scale(1.1);
}

.product-details {
    padding: 20px;
}

.product-category {
    font-size: 12px;
    color: var(--primary-color, #2563eb);
    text-transform: uppercase;
    font-weight: 500;
}

.product-name {
    font-size: 15px;
    font-weight: 600;
    margin: 8px 0;
    line-height: 1.4;
}

.product-name a {
    color: var(--dark-color, #1e293b);
    text-decoration: none;
}

.product-name a:hover {
    color: var(--primary-color, #2563eb);
}

.product-rating {
    margin-bottom: 10px;
}

.product-rating .fa-star {
    font-size: 12px;
    color: #e2e8f0;
}

.product-rating .fa-star.filled {
    color: var(--accent-color, #f59e0b);
}

.rating-count {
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
    font-size: 18px;
    font-weight: 700;
    color: var(--primary-color, #2563eb);
}

.old-price {
    font-size: 14px;
    color: #94a3b8;
    text-decoration: line-through;
}

.btn-load-more {
    background: transparent;
    border: 2px solid var(--primary-color, #2563eb);
    color: var(--primary-color, #2563eb);
    padding: 15px 35px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-load-more:hover {
    background: var(--primary-color, #2563eb);
    color: white;
}

/* Placeholder styles */
.placeholder-card .placeholder-img {
    width: 100%;
    height: 260px;
    background: linear-gradient(90deg, #e2e8f0 0%, #f1f5f9 50%, #e2e8f0 100%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
}

.placeholder-line {
    height: 14px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 10px;
}

.placeholder-line.short {
    width: 60%;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

@media (max-width: 768px) {
    .product-grid-section .section-title { font-size: 28px; }
    .product-image { height: 200px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.product-tabs .tab-btn');
    const products = document.querySelectorAll('.product-item');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active tab
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;

            // Filter products
            products.forEach(product => {
                if (filter === 'all' || product.dataset.category === filter) {
                    product.style.display = '';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    });
});
</script>
