{{-- Special Offers / Deal Section --}}
@php
    $title = $data['title'] ?? 'Deal of the Day';
    $subtitle = $data['subtitle'] ?? 'Don\'t miss this amazing deal';
    $productName = $data['product_name'] ?? 'Premium Product';
    $productDescription = $data['product_description'] ?? 'Get this amazing product at an unbeatable price. Limited time offer!';
    $originalPrice = $data['original_price'] ?? 199.99;
    $salePrice = $data['sale_price'] ?? 99.99;
    $productImage = $data['product_image'] ?? '';
    $buttonText = $data['button_text'] ?? 'Shop Now';
    $buttonLink = $data['button_link'] ?? '#';
    $endDate = $data['end_date'] ?? '';
    $features = $data['features'] ?? [];
@endphp

<section class="special-offers-section" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="deal-wrapper">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="deal-image">
                        <div class="discount-badge">
                            <span class="discount-percent">{{ round((($originalPrice - $salePrice) / $originalPrice) * 100) }}%</span>
                            <span class="discount-label">OFF</span>
                        </div>
                        <img src="{{ $productImage }}" alt="{{ $productName }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="deal-content">
                        <span class="deal-tag">
                            <i class="fas fa-bolt me-1"></i>{{ $title }}
                        </span>
                        <h2 class="deal-title">{{ $productName }}</h2>
                        <p class="deal-description">{{ $productDescription }}</p>

                        @if(count($features) > 0)
                            <ul class="deal-features">
                                @foreach($features as $feature)
                                    <li><i class="fas fa-check-circle"></i>{{ is_array($feature) ? ($feature['text'] ?? '') : $feature }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="deal-price">
                            <span class="original">${{ number_format($originalPrice, 2) }}</span>
                            <span class="sale">${{ number_format($salePrice, 2) }}</span>
                        </div>

                        @if($endDate)
                            <div class="deal-countdown" data-end="{{ $endDate }}">
                                <div class="countdown-item">
                                    <span class="countdown-value" id="days">00</span>
                                    <span class="countdown-label">Days</span>
                                </div>
                                <div class="countdown-item">
                                    <span class="countdown-value" id="hours">00</span>
                                    <span class="countdown-label">Hours</span>
                                </div>
                                <div class="countdown-item">
                                    <span class="countdown-value" id="minutes">00</span>
                                    <span class="countdown-label">Mins</span>
                                </div>
                                <div class="countdown-item">
                                    <span class="countdown-value" id="seconds">00</span>
                                    <span class="countdown-label">Secs</span>
                                </div>
                            </div>
                        @endif

                        <a href="{{ $buttonLink }}" class="btn btn-deal">
                            <i class="fas fa-shopping-cart me-2"></i>{{ $buttonText }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.special-offers-section {
    padding: 80px 0;
    background: linear-gradient(135deg, var(--primary-color, #2563eb) 0%, var(--secondary-color, #7c3aed) 100%);
}

.deal-wrapper {
    background: white;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0,0,0,0.2);
}

.deal-image {
    position: relative;
    padding: 40px;
    background: #f8fafc;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.deal-image img {
    max-width: 100%;
    max-height: 400px;
    object-fit: contain;
    transition: transform 0.5s ease;
}

.deal-image:hover img {
    transform: scale(1.05);
}

.discount-badge {
    position: absolute;
    top: 30px;
    left: 30px;
    width: 80px;
    height: 80px;
    background: #ef4444;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    box-shadow: 0 5px 20px rgba(239,68,68,0.4);
}

.discount-percent {
    font-size: 24px;
    font-weight: 800;
    line-height: 1;
}

.discount-label {
    font-size: 12px;
    font-weight: 600;
}

.deal-content {
    padding: 50px;
}

.deal-tag {
    display: inline-block;
    background: linear-gradient(90deg, var(--primary-color, #2563eb), var(--secondary-color, #7c3aed));
    color: white;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
}

.deal-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
    margin-bottom: 15px;
}

.deal-description {
    font-size: 16px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 25px;
}

.deal-features {
    list-style: none;
    padding: 0;
    margin: 0 0 25px 0;
}

.deal-features li {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    color: #475569;
}

.deal-features li i {
    color: var(--success-color, #10b981);
    font-size: 16px;
}

.deal-price {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.deal-price .original {
    font-size: 24px;
    color: #94a3b8;
    text-decoration: line-through;
}

.deal-price .sale {
    font-size: 42px;
    font-weight: 800;
    color: #ef4444;
}

.deal-countdown {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
}

.countdown-item {
    text-align: center;
    background: #f1f5f9;
    padding: 15px 20px;
    border-radius: 12px;
    min-width: 70px;
}

.countdown-value {
    display: block;
    font-size: 28px;
    font-weight: 700;
    color: var(--dark-color, #1e293b);
    line-height: 1;
}

.countdown-label {
    font-size: 12px;
    color: #64748b;
    text-transform: uppercase;
    margin-top: 5px;
}

.btn-deal {
    background: var(--primary-color, #2563eb);
    color: white;
    padding: 18px 40px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    border: none;
    transition: all 0.3s ease;
}

.btn-deal:hover {
    background: var(--secondary-color, #7c3aed);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(37,99,235,0.3);
}

@media (max-width: 992px) {
    .deal-content { padding: 30px; }
    .deal-title { font-size: 28px; }
    .deal-price .sale { font-size: 32px; }
}

@media (max-width: 576px) {
    .deal-countdown { flex-wrap: wrap; }
    .countdown-item { min-width: calc(50% - 10px); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const countdown = document.querySelector('.deal-countdown');
    if (countdown) {
        const endDate = new Date(countdown.dataset.end).getTime();

        const timer = setInterval(function() {
            const now = new Date().getTime();
            const distance = endDate - now;

            if (distance < 0) {
                clearInterval(timer);
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = days.toString().padStart(2, '0');
            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
        }, 1000);
    }
});
</script>
