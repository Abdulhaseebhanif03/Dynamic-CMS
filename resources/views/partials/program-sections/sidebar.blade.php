{{-- Program Sidebar Section --}}
@php
    $showQuickApply = $settings['show_quick_apply'] ?? true;
    $showContactCard = $settings['show_contact_card'] ?? true;
    $showShareCard = $settings['show_share_card'] ?? true;
    $showDownloadCard = $settings['show_download_card'] ?? true;
    $quickApplyTitle = $content['quick_apply_title'] ?? 'Ready to Apply?';
    $quickApplyDescription = $content['quick_apply_description'] ?? 'Take the first step towards your future career.';
    $quickApplyCta = $content['quick_apply_cta'] ?? ['label' => 'Start Application', 'url' => '/students-registrations'];
    $contactTitle = $content['contact_title'] ?? 'Need Help?';
    $contactDescription = $content['contact_description'] ?? 'Our admissions team is here to help you.';
    $contactPhone = $content['contact_phone'] ?? '';
    $contactEmail = $content['contact_email'] ?? '';
    $shareTitle = $content['share_title'] ?? 'Share This Program';
    $downloadTitle = $content['download_title'] ?? 'Download Resources';
    $downloadItems = $content['download_items'] ?? [
        ['label' => 'Program Brochure', 'icon' => 'fas fa-file-pdf', 'url' => '#'],
        ['label' => 'Course Catalog', 'icon' => 'fas fa-book', 'url' => '#'],
    ];
    $registrationUrl = $registrationUrl ?? '/students-registrations';
@endphp

<div class="program-sidebar">
    {{-- Quick Apply Card --}}
    @if($showQuickApply)
    <div class="sidebar-card quick-apply-card bg-gradient rounded-4 p-4 mb-4 text-white position-relative overflow-hidden" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
        <div class="position-relative z-index-1">
            <h4 class="fw-bold mb-3">
                <i class="fas fa-rocket me-2"></i>{{ $quickApplyTitle }}
            </h4>
            <p class="mb-4 opacity-90">{{ $quickApplyDescription }}</p>
            <a href="{{ $quickApplyCta['url'] ?? $registrationUrl }}" class="btn btn-light btn-lg w-100 fw-bold rounded-pill">
                <i class="{{ $quickApplyCta['icon'] ?? 'fas fa-paper-plane' }} me-2"></i>{{ $quickApplyCta['label'] }}
            </a>
        </div>
        {{-- Decorative Elements --}}
        <div class="position-absolute" style="top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        <div class="position-absolute" style="bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
    </div>
    @endif

    {{-- Contact Card --}}
    @if($showContactCard)
    <div class="sidebar-card contact-card bg-white rounded-4 shadow-sm p-4 mb-4 border">
        <h5 class="fw-bold mb-3 td_heading_color">
            <i class="fas fa-headset td_accent_color me-2"></i>{{ $contactTitle }}
        </h5>
        <p class="text-muted mb-4">{{ $contactDescription }}</p>

        <div class="contact-options">
            @if($contactPhone)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" class="d-flex align-items-center p-3 rounded-3 mb-3 text-decoration-none" style="background: var(--light-bg, #f5f7fa); transition: all 0.3s ease;">
                <div class="icon-circle d-flex align-items-center justify-content-center rounded-circle me-3 td_accent_bg" style="width: 45px; height: 45px;">
                    <i class="fas fa-phone text-white"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Call Us</small>
                    <span class="fw-bold td_heading_color">{{ $contactPhone }}</span>
                </div>
            </a>
            @endif

            @if($contactEmail)
            <a href="mailto:{{ $contactEmail }}" class="d-flex align-items-center p-3 rounded-3 text-decoration-none" style="background: var(--light-bg, #f5f7fa); transition: all 0.3s ease;">
                <div class="icon-circle d-flex align-items-center justify-content-center rounded-circle me-3 td_accent_bg" style="width: 45px; height: 45px;">
                    <i class="fas fa-envelope text-white"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Email Us</small>
                    <span class="fw-bold td_heading_color">{{ $contactEmail }}</span>
                </div>
            </a>
            @endif
        </div>
    </div>
    @endif

    {{-- Share Card --}}
    @if($showShareCard)
    <div class="sidebar-card share-card bg-white rounded-4 shadow-sm p-4 mb-4 border">
        <h5 class="fw-bold mb-3 td_heading_color">
            <i class="fas fa-share-alt td_accent_color me-2"></i>{{ $shareTitle }}
        </h5>
        <div class="share-buttons d-flex gap-2 flex-wrap">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-outline-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;" title="Share on Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($program['majorName'] ?? 'Check out this program') }}" target="_blank" class="btn btn-outline-info rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;" title="Share on Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($program['majorName'] ?? 'Program Details') }}" target="_blank" class="btn btn-outline-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;" title="Share on LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="https://wa.me/?text={{ urlencode(($program['majorName'] ?? 'Check out this program') . ' - ' . request()->url()) }}" target="_blank" class="btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;" title="Share on WhatsApp">
                <i class="fab fa-whatsapp"></i>
            </a>
            <button type="button" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center copy-link-btn" style="width: 45px; height: 45px;" title="Copy Link" data-url="{{ request()->url() }}">
                <i class="fas fa-link"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- Download Resources Card --}}
    @if($showDownloadCard && !empty($downloadItems))
    <div class="sidebar-card download-card bg-white rounded-4 shadow-sm p-4 border">
        <h5 class="fw-bold mb-3 td_heading_color">
            <i class="fas fa-download td_accent_color me-2"></i>{{ $downloadTitle }}
        </h5>
        <div class="download-list">
            @foreach($downloadItems as $item)
            <a href="{{ $item['url'] ?? '#' }}" class="d-flex align-items-center p-3 rounded-3 mb-2 text-decoration-none download-item" style="background: var(--light-bg, #f5f7fa); transition: all 0.3s ease;">
                <div class="icon-circle d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 40px; height: 40px; background: rgba(var(--accent-color-rgb, 102, 126, 234), 0.1);">
                    <i class="{{ $item['icon'] ?? 'fas fa-file' }} td_accent_color"></i>
                </div>
                <span class="fw-medium td_heading_color">{{ $item['label'] }}</span>
                <i class="fas fa-arrow-down ms-auto text-muted"></i>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
.program-sidebar .sidebar-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.program-sidebar .contact-options a:hover,
.program-sidebar .download-item:hover {
    background: var(--light-bg-alt, #e8eaef) !important;
    transform: translateX(5px);
}
.program-sidebar .share-buttons .btn:hover {
    transform: scale(1.1);
}
.program-sidebar .copy-link-btn.copied {
    background-color: var(--accent-color, #667eea) !important;
    border-color: var(--accent-color, #667eea) !important;
    color: white !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Copy link functionality
    document.querySelectorAll('.copy-link-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var url = this.getAttribute('data-url');
            navigator.clipboard.writeText(url).then(function() {
                btn.classList.add('copied');
                btn.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(function() {
                    btn.classList.remove('copied');
                    btn.innerHTML = '<i class="fas fa-link"></i>';
                }, 2000);
            });
        });
    });
});
</script>
