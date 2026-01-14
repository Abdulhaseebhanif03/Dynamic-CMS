{{-- Header Background Animations & Effects --}}
@php
    $effectsPath = storage_path('app/content/global-json/header-effects.json');
    $effects = [];
    if (file_exists($effectsPath)) {
        $effects = json_decode(file_get_contents($effectsPath), true) ?? [];
    }
    $enabled = $effects['enabled'] ?? true;
@endphp

@if($enabled)
<style>
    /* ========================================
       HEADER NAVIGATION SPACING FIXES
    ======================================== */
    .td_site_header {
        position: relative;
        /* REMOVED overflow: hidden - it was cutting off dropdowns */
        transition: background 0.5s ease;
    }

    /* Gradient background on hover */
    .td_site_header:hover {
        background: linear-gradient(135deg,
            {{ $effects['gradient_colors']['start'] ?? '#667eea' }}20 0%,
            {{ $effects['gradient_colors']['end'] ?? '#764ba2' }}20 100%);
    }

    /* Main Header Spacing */
    .td_main_header {
        position: relative;
        z-index: 10;
    }

    /* Navigation List Spacing Fix */
    .td_nav_list {
        display: flex;
        align-items: center;
        gap: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .td_nav_list > li {
        margin: 0 !important;
        padding: 0 20px !important;
    }

    .td_nav_list > li > a {
        display: block;
        padding: 30px 0 !important;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    /* Dropdown Menu Spacing Fix */
    .td_nav_list > li.menu-item-has-children > ul {
        min-width: 240px;
        padding: 15px 0 !important;
        margin: 0 !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        border-radius: 12px;
        border: none;
    }

    .td_nav_list > li.menu-item-has-children > ul > li {
        margin: 0 !important;
        padding: 0 !important;
    }

    .td_nav_list > li.menu-item-has-children > ul > li > a {
        padding: 10px 25px !important;
        display: block;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .td_nav_list > li.menu-item-has-children > ul > li > a:hover {
        background: linear-gradient(135deg,
            {{ $effects['gradient_colors']['start'] ?? '#667eea' }}15 0%,
            {{ $effects['gradient_colors']['end'] ?? '#764ba2' }}15 100%);
        padding-left: 30px !important;
        color: {{ $effects['gradient_colors']['start'] ?? '#667eea' }};
    }

    /* Mega Menu Two Columns Spacing Fix */
    .td_mega_menu .td_mega_wrapper.td_two_columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        padding: 20px !important;
        min-width: 500px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.12);
        border-radius: 16px;
    }

    .td_mega_wrapper.td_two_columns > li {
        margin: 0 !important;
        padding: 0 !important;
    }

    .td_mega_wrapper.td_two_columns > li > ul {
        padding: 0 !important;
        margin: 0 !important;
    }

    .td_mega_wrapper.td_two_columns > li > ul > li {
        margin: 0 !important;
        padding: 0 !important;
        list-style: none;
    }

    .td_mega_wrapper.td_two_columns > li > ul > li > a {
        padding: 10px 20px !important;
        display: block;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .td_mega_wrapper.td_two_columns > li > ul > li > a:hover {
        background: linear-gradient(135deg,
            {{ $effects['gradient_colors']['start'] ?? '#667eea' }} 0%,
            {{ $effects['gradient_colors']['end'] ?? '#764ba2' }} 100%);
        color: white !important;
        transform: translateX(5px);
    }

    /* ========================================
       ANIMATED BACKGROUND EFFECTS
    ======================================== */
    .header-animation-canvas {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;  /* Behind content */
        pointer-events: none;
        opacity: 0;  /* Hidden by default */
        transition: opacity 0.5s ease;
    }

    /* Show animations on header hover or when dropdown is open */
    .td_site_header:hover .header-animation-canvas,
    .td_site_header .menu-item-has-children:hover ~ .header-animation-canvas,
    .td_site_header .menu-item-has-children.active .header-animation-canvas {
        opacity: 1;
    }

    /* Floating Particles Animation */
    @if($effects['animation_type'] === 'particles')
    .header-particles {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .particle {
        position: absolute;
        background: {{ $effects['particle_color'] ?? '#667eea' }};
        border-radius: 50%;
        opacity: 0.3;
        animation: float-particle linear infinite;
    }

    @keyframes float-particle {
        0% {
            transform: translateY(100vh) scale(0);
            opacity: 0;
        }
        10% {
            opacity: 0.3;
        }
        90% {
            opacity: 0.3;
        }
        100% {
            transform: translateY(-100px) scale(1);
            opacity: 0;
        }
    }
    @endif

    /* Wave Animation */
    @if($effects['wave_animation'] ?? true)
    .header-waves {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 80px;
        overflow: hidden;
    }

    .wave {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 200%;
        height: 100%;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120'%3E%3Cpath d='M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z' opacity='.25' fill='%23fff'/%3E%3Cpath d='M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z' opacity='.5' fill='%23fff'/%3E%3Cpath d='M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z' fill='%23fff'/%3E%3C/svg%3E") repeat-x;
        background-size: 1200px 80px;
        animation: wave-animation 15s linear infinite;
    }

    .wave:nth-child(2) {
        bottom: 10px;
        opacity: 0.5;
        animation: wave-animation 25s linear infinite reverse;
    }

    @keyframes wave-animation {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    @endif

    /* Gradient Overlay */
    @if($effects['gradient_overlay'] ?? true)
    .header-gradient-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg,
            {{ $effects['gradient_colors']['start'] ?? '#667eea' }}88 0%,
            {{ $effects['gradient_colors']['end'] ?? '#764ba2' }}88 100%);
        z-index: 0;
    }
    @endif

    /* Blur Effect */
    @if($effects['blur_effect'] ?? false)
    .header-blur-effect {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80%;
        height: 80%;
        background: radial-gradient(circle,
            {{ $effects['gradient_colors']['start'] ?? '#667eea' }}40 0%,
            transparent 70%);
        filter: blur(60px);
        z-index: 0;
    }
    @endif

    /* Geometric Shapes Animation */
    .header-shapes {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    .shape {
        position: absolute;
        opacity: 0.1;
        animation: float-shape 20s ease-in-out infinite;
    }

    .shape-1 {
        top: 10%;
        left: 10%;
        animation-delay: 0s;
    }

    .shape-2 {
        top: 60%;
        right: 15%;
        animation-delay: 5s;
    }

    .shape-3 {
        bottom: 20%;
        left: 20%;
        animation-delay: 10s;
    }

    @keyframes float-shape {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-30px) rotate(180deg); }
    }
</style>

{{-- Animated Background Elements --}}
<div class="header-animation-canvas">
    {{-- Gradient Overlay --}}
    @if($effects['gradient_overlay'] ?? true)
        <div class="header-gradient-overlay"></div>
    @endif

    {{-- Blur Effect --}}
    @if($effects['blur_effect'] ?? false)
        <div class="header-blur-effect"></div>
    @endif

    {{-- Particles --}}
    @if($effects['animation_type'] === 'particles')
        <div class="header-particles" id="headerParticles"></div>
    @endif

    {{-- Geometric Shapes --}}
    <div class="header-shapes">
        <svg class="shape shape-1" width="100" height="100" viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="40" fill="{{ $effects['particle_color'] ?? '#667eea' }}" />
        </svg>
        <svg class="shape shape-2" width="80" height="80" viewBox="0 0 100 100">
            <rect x="10" y="10" width="80" height="80" fill="{{ $effects['particle_color'] ?? '#667eea' }}" />
        </svg>
        <svg class="shape shape-3" width="90" height="90" viewBox="0 0 100 100">
            <polygon points="50,10 90,90 10,90" fill="{{ $effects['particle_color'] ?? '#667eea' }}" />
        </svg>
    </div>

    {{-- Wave Animation --}}
    @if($effects['wave_animation'] ?? true)
        <div class="header-waves">
            <div class="wave"></div>
            <div class="wave"></div>
        </div>
    @endif
</div>

{{-- JavaScript for Particle Animation --}}
@if($effects['animation_type'] === 'particles')
<script>
(function() {
    const particleContainer = document.getElementById('headerParticles');
    if (!particleContainer) return;

    const particleCount = {{ $effects['particle_count'] ?? 50 }};
    const particleColor = '{{ $effects['particle_color'] ?? '#667eea' }}';

    function createParticle() {
        const particle = document.createElement('div');
        particle.className = 'particle';

        const size = Math.random() * 8 + 2;
        const startX = Math.random() * 100;
        const duration = Math.random() * 10 + 10;
        const delay = Math.random() * 5;

        particle.style.width = size + 'px';
        particle.style.height = size + 'px';
        particle.style.left = startX + '%';
        particle.style.animationDuration = duration + 's';
        particle.style.animationDelay = delay + 's';

        particleContainer.appendChild(particle);

        // Remove and recreate after animation
        setTimeout(() => {
            particle.remove();
            createParticle();
        }, (duration + delay) * 1000);
    }

    // Create initial particles
    for (let i = 0; i < particleCount; i++) {
        setTimeout(() => createParticle(), i * 100);
    }
})();
</script>
@endif
@endif
