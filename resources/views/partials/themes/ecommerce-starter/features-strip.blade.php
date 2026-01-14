{{-- Features Strip Section --}}
@php
    $features = $data['features'] ?? [
        ['icon' => 'fas fa-truck', 'title' => 'Free Shipping', 'description' => 'On orders over $50'],
        ['icon' => 'fas fa-undo', 'title' => 'Easy Returns', 'description' => '30-day return policy'],
        ['icon' => 'fas fa-shield-alt', 'title' => 'Secure Payment', 'description' => '100% secure checkout'],
        ['icon' => 'fas fa-headset', 'title' => '24/7 Support', 'description' => 'Dedicated support team'],
    ];
    $columns = $data['columns'] ?? 4;
    $style = $data['style'] ?? 'boxed'; // boxed, minimal, bordered
    $iconStyle = $data['icon_style'] ?? 'circle'; // circle, square, plain
@endphp

<section class="features-strip-section style-{{ $style }}" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="row g-4">
            @foreach($features as $feature)
                <div class="col-lg-{{ 12 / $columns }} col-md-6 col-6">
                    <div class="feature-item icon-{{ $iconStyle }}">
                        <div class="feature-icon">
                            <i class="{{ $feature['icon'] ?? 'fas fa-star' }}"></i>
                        </div>
                        <div class="feature-content">
                            <h4 class="feature-title">{{ $feature['title'] ?? 'Feature' }}</h4>
                            @if(isset($feature['description']))
                                <p class="feature-description">{{ $feature['description'] }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.features-strip-section {
    padding: 40px 0;
    background: white;
}

.features-strip-section.style-boxed {
    background: var(--light-color, #f8fafc);
}

.features-strip-section.style-bordered {
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.style-boxed .feature-item {
    background: white;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
}

.style-boxed .feature-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.feature-icon {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: var(--primary-color, #2563eb);
}

.feature-item.icon-circle .feature-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(37, 99, 235, 0.1);
}

.feature-item.icon-square .feature-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: rgba(37, 99, 235, 0.1);
}

.feature-item.icon-plain .feature-icon {
    font-size: 32px;
}

.feature-content {
    flex: 1;
}

.feature-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--dark-color, #1e293b);
    margin-bottom: 3px;
}

.feature-description {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .feature-item {
        flex-direction: column;
        text-align: center;
        padding: 15px 10px;
    }
    .feature-title {
        font-size: 14px;
    }
    .feature-description {
        font-size: 12px;
    }
    .feature-item.icon-circle .feature-icon,
    .feature-item.icon-square .feature-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }
}
</style>
