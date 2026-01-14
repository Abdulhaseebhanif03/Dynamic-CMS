{{-- Testimonials Section --}}
@php
    $title = $data['title'] ?? 'What Our Customers Say';
    $subtitle = $data['subtitle'] ?? 'Real reviews from real customers';
    $testimonials = $data['testimonials'] ?? [];
    $columns = $data['columns'] ?? 3;
    $showRating = $data['show_rating'] ?? true;
    $style = $data['style'] ?? 'cards'; // cards, minimal, featured
@endphp

<section class="testimonials-section style-{{ $style }}" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">{{ $title }}</h2>
            <p class="section-subtitle">{{ $subtitle }}</p>
        </div>

        <div class="row g-4">
            @forelse($testimonials as $testimonial)
                <div class="col-lg-{{ 12 / $columns }} col-md-6">
                    <div class="testimonial-card">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        @if($showRating && isset($testimonial['rating']))
                            <div class="testimonial-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $testimonial['rating'] ? 'filled' : '' }}"></i>
                                @endfor
                            </div>
                        @endif
                        <p class="testimonial-text">{{ $testimonial['text'] ?? '' }}</p>
                        <div class="testimonial-author">
                            @if(isset($testimonial['avatar']))
                                <img src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] ?? '' }}" class="author-avatar">
                            @else
                                <div class="author-avatar placeholder-avatar">
                                    {{ substr($testimonial['name'] ?? 'A', 0, 1) }}
                                </div>
                            @endif
                            <div class="author-info">
                                <h4 class="author-name">{{ $testimonial['name'] ?? 'Anonymous' }}</h4>
                                @if(isset($testimonial['role']))
                                    <span class="author-role">{{ $testimonial['role'] }}</span>
                                @endif
                                @if(isset($testimonial['verified']) && $testimonial['verified'])
                                    <span class="verified-badge">
                                        <i class="fas fa-check-circle"></i> Verified Buyer
                                    </span>
                                @endif
                            </div>
                        </div>
                        @if(isset($testimonial['product']))
                            <div class="testimonial-product">
                                <i class="fas fa-shopping-bag me-1"></i>
                                Purchased: {{ $testimonial['product'] }}
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                @for($i = 0; $i < 3; $i++)
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card placeholder-card">
                            <div class="placeholder-text large"></div>
                            <div class="placeholder-text"></div>
                            <div class="placeholder-text short"></div>
                            <div class="placeholder-author"></div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
</section>

<style>
.testimonials-section {
    padding: 80px 0;
    background: var(--light-color, #f8fafc);
}

.testimonials-section .section-header {
    margin-bottom: 50px;
}

.testimonials-section .section-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
    margin-bottom: 15px;
}

.testimonials-section .section-subtitle {
    font-size: 18px;
    color: #64748b;
}

.testimonial-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    height: 100%;
    position: relative;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.quote-icon {
    position: absolute;
    top: 20px;
    right: 25px;
    font-size: 40px;
    color: var(--primary-color, #2563eb);
    opacity: 0.1;
}

.testimonial-rating {
    margin-bottom: 15px;
}

.testimonial-rating .fa-star {
    font-size: 14px;
    color: #e2e8f0;
    margin-right: 2px;
}

.testimonial-rating .fa-star.filled {
    color: var(--accent-color, #f59e0b);
}

.testimonial-text {
    font-size: 16px;
    color: #475569;
    line-height: 1.8;
    margin-bottom: 25px;
    font-style: italic;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 15px;
}

.author-avatar {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    object-fit: cover;
}

.placeholder-avatar {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color, #2563eb), var(--secondary-color, #7c3aed));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 600;
}

.author-info {
    flex: 1;
}

.author-name {
    font-size: 16px;
    font-weight: 600;
    color: var(--dark-color, #1e293b);
    margin-bottom: 2px;
}

.author-role {
    font-size: 13px;
    color: #64748b;
    display: block;
}

.verified-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    color: var(--success-color, #10b981);
    margin-top: 3px;
}

.testimonial-product {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #e2e8f0;
    font-size: 13px;
    color: #64748b;
}

/* Featured style variation */
.testimonials-section.style-featured .testimonial-card:first-child {
    grid-column: span 2;
    padding: 50px;
}

.testimonials-section.style-featured .testimonial-card:first-child .testimonial-text {
    font-size: 20px;
}

/* Minimal style variation */
.testimonials-section.style-minimal .testimonial-card {
    background: transparent;
    box-shadow: none;
    text-align: center;
    padding: 20px;
}

.testimonials-section.style-minimal .testimonial-author {
    flex-direction: column;
    text-align: center;
}

.testimonials-section.style-minimal .quote-icon {
    position: static;
    opacity: 0.3;
    margin-bottom: 15px;
}

/* Placeholder styles */
.placeholder-card .placeholder-text {
    height: 14px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 10px;
}

.placeholder-card .placeholder-text.large {
    height: 60px;
}

.placeholder-card .placeholder-text.short {
    width: 60%;
}

.placeholder-card .placeholder-author {
    width: 150px;
    height: 50px;
    background: #e2e8f0;
    border-radius: 25px;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .testimonials-section .section-title { font-size: 28px; }
}
</style>
