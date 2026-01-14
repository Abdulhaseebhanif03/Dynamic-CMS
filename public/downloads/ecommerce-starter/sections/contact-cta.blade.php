{{-- Contact CTA Section --}}
@php
    $title = $data['title'] ?? 'Have Questions?';
    $subtitle = $data['subtitle'] ?? 'Our team is here to help you with any questions or concerns';
    $buttonText = $data['button_text'] ?? 'Contact Us';
    $buttonLink = $data['button_link'] ?? '/contact';
    $phone = $data['phone'] ?? '';
    $email = $data['email'] ?? '';
    $style = $data['style'] ?? 'gradient'; // gradient, solid, outline
    $contacts = $data['contacts'] ?? [];
@endphp

<section class="contact-cta-section style-{{ $style }}" style="{{ $styles ?? '' }}">
    <div class="container">
        <div class="cta-wrapper">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2 class="cta-title">{{ $title }}</h2>
                    <p class="cta-subtitle">{{ $subtitle }}</p>

                    <div class="contact-methods">
                        @if($phone)
                            <a href="tel:{{ $phone }}" class="contact-method">
                                <i class="fas fa-phone-alt"></i>
                                <span>{{ $phone }}</span>
                            </a>
                        @endif
                        @if($email)
                            <a href="mailto:{{ $email }}" class="contact-method">
                                <i class="fas fa-envelope"></i>
                                <span>{{ $email }}</span>
                            </a>
                        @endif
                        @foreach($contacts as $contact)
                            <a href="{{ $contact['link'] ?? '#' }}" class="contact-method">
                                <i class="{{ $contact['icon'] ?? 'fas fa-info-circle' }}"></i>
                                <span>{{ $contact['text'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ $buttonLink }}" class="btn btn-cta">
                        {{ $buttonText }}
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <div class="cta-support-hours">
                        <i class="fas fa-clock me-1"></i>
                        Available 24/7
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.contact-cta-section {
    padding: 60px 0;
}

.contact-cta-section.style-gradient {
    background: linear-gradient(135deg, var(--primary-color, #2563eb) 0%, var(--secondary-color, #7c3aed) 100%);
}

.contact-cta-section.style-solid {
    background: var(--dark-color, #1e293b);
}

.contact-cta-section.style-outline {
    background: white;
}

.contact-cta-section.style-outline .cta-wrapper {
    border: 2px solid var(--primary-color, #2563eb);
    border-radius: 20px;
    padding: 40px;
}

.cta-title {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 10px;
}

.style-gradient .cta-title,
.style-solid .cta-title {
    color: white;
}

.style-outline .cta-title {
    color: var(--dark-color, #1e293b);
}

.cta-subtitle {
    font-size: 18px;
    margin-bottom: 20px;
}

.style-gradient .cta-subtitle,
.style-solid .cta-subtitle {
    color: rgba(255, 255, 255, 0.85);
}

.style-outline .cta-subtitle {
    color: #64748b;
}

.contact-methods {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

.contact-method {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.style-gradient .contact-method,
.style-solid .contact-method {
    color: white;
}

.style-outline .contact-method {
    color: var(--dark-color, #1e293b);
}

.contact-method i {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.style-gradient .contact-method i,
.style-solid .contact-method i {
    background: rgba(255, 255, 255, 0.2);
}

.style-outline .contact-method i {
    background: rgba(37, 99, 235, 0.1);
    color: var(--primary-color, #2563eb);
}

.contact-method:hover {
    transform: translateY(-2px);
}

.style-gradient .contact-method:hover,
.style-solid .contact-method:hover {
    color: white;
}

.style-outline .contact-method:hover {
    color: var(--primary-color, #2563eb);
}

.btn-cta {
    padding: 18px 40px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    margin-bottom: 15px;
}

.style-gradient .btn-cta,
.style-solid .btn-cta {
    background: white;
    color: var(--primary-color, #2563eb);
}

.style-outline .btn-cta {
    background: var(--primary-color, #2563eb);
    color: white;
}

.btn-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.style-gradient .btn-cta:hover,
.style-solid .btn-cta:hover {
    background: var(--accent-color, #f59e0b);
    color: white;
}

.style-outline .btn-cta:hover {
    background: var(--secondary-color, #7c3aed);
    color: white;
}

.cta-support-hours {
    font-size: 14px;
}

.style-gradient .cta-support-hours,
.style-solid .cta-support-hours {
    color: rgba(255, 255, 255, 0.7);
}

.style-outline .cta-support-hours {
    color: #64748b;
}

@media (max-width: 992px) {
    .cta-title { font-size: 28px; }
    .text-lg-end { text-align: left !important; margin-top: 30px; }
}
</style>
