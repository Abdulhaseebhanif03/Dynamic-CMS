@php
    $data = $section ?? $data ?? [];
    $sectionData = $data ?? [];
    $title = $sectionData['title'] ?? 'Ready to Get Started?';
    $description = $sectionData['description'] ?? 'Join thousands of students pursuing their dreams';
    $buttons = $sectionData['buttons'] ?? [];
    $backgroundStyle = $sectionData['background_style'] ?? 'gradient';

    // Background styles
    $bgClass = '';
    $bgStyles = '';

    if ($backgroundStyle === 'gradient') {
        $bgClass = 'bg-gradient-primary';
        $bgStyles = 'background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));';
    } elseif ($backgroundStyle === 'solid') {
        $bgClass = 'bg-primary';
    } elseif ($backgroundStyle === 'image' && !empty($sectionData['background_image'] ?? $sectionData['background'] ?? $sectionData['image'])) {
        $bgImage = $sectionData['background_image'] ?? $sectionData['background'] ?? $sectionData['image'];
        $bgStyles = 'background-image: url(' . asset($bgImage) . '); background-size: cover; background-position: center;';
    }
@endphp

<section class="cta-section py-5 {{ $bgClass }}" style="{{ $bgStyles }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="cta-content text-center text-white">
                    @if(!empty($title))
                        <h2 class="cta-title mb-3" style="font-size: 2.5rem; font-weight: 700;">
                            {{ $title }}
                        </h2>
                    @endif

                    @if(!empty($description))
                        <p class="cta-description mb-4" style="font-size: 1.125rem; opacity: 0.95;">
                            {{ $description }}
                        </p>
                    @endif

                    @if(!empty($buttons))
                        <div class="cta-buttons d-flex flex-wrap justify-content-center gap-3 mt-4">
                            @foreach($buttons as $button)
                                @php
                                    $btnStyle = $button['style'] ?? 'primary';
                                    $btnClass = 'btn btn-lg';

                                    if ($btnStyle === 'primary') {
                                        $btnClass .= ' btn-light text-primary';
                                    } elseif ($btnStyle === 'secondary') {
                                        $btnClass .= ' btn-outline-light';
                                    } else {
                                        $btnClass .= ' btn-light';
                                    }
                                @endphp

                                <a href="{{ $button['url'] ?? '#' }}" class="{{ $btnClass }}" style="min-width: 180px; padding: 12px 32px; font-weight: 600;">
                                    {{ $button['label'] ?? 'Learn More' }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.cta-section {
    position: relative;
    overflow: hidden;
}

.bg-gradient-primary {
    background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
}

.cta-title {
    animation: fadeInUp 0.6s ease;
}

.cta-description {
    animation: fadeInUp 0.8s ease;
}

.cta-buttons {
    animation: fadeInUp 1s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cta-buttons .btn {
    transition: all 0.3s ease;
}

.cta-buttons .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.cta-buttons .btn-light:hover {
    background: white;
}

.cta-buttons .btn-outline-light:hover {
    background: white;
    color: var(--gradient-primary-start, #667eea);
}
</style>
