<?php $__env->startSection('title', 'Appearance Settings'); ?>

<?php $__env->startSection('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&family=Roboto:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .tabs-container {
        background: white;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .nav-tabs {
        border-bottom: 2px solid var(--border-color);
        padding: 0 2rem;
        background: #fafbfc;
    }

    .nav-tabs .nav-link {
        border: none;
        color: #555555;
        padding: 1.25rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-tabs .nav-link:hover {
        color: var(--primary-color);
        background: transparent;
    }

    .nav-tabs .nav-link.active {
        color: var(--primary-color);
        background: white;
        border-bottom: 3px solid var(--primary-color);
    }

    .nav-tabs .nav-link i {
        margin-right: 0.5rem;
    }

    .tab-content {
        padding: 2.5rem;
    }

    .form-section {
        background: #fafbfc;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 1.75rem;
        margin-bottom: 1.5rem;
    }

    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border-color);
    }

    .form-label {
        font-weight: 500;
        color: var(--secondary-color);
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 0.65rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(122, 2, 2, 0.15);
    }

    .color-picker-wrapper {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .color-preview {
        width: 50px;
        height: 50px;
        border-radius: 6px;
        border: 2px solid var(--border-color);
        cursor: pointer;
        transition: transform 0.2s;
    }

    .color-preview:hover {
        transform: scale(1.05);
    }

    input[type="color"] {
        opacity: 0;
        position: absolute;
        pointer-events: none;
    }

    .btn-primary {
        background: var(--primary-color);
        border: none;
        padding: 0.75rem 2rem;
        font-weight: 500;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(122, 2, 2, 0.25);
    }

    .help-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.35rem;
    }

    .logo-preview {
        max-width: 200px;
        max-height: 80px;
        margin-top: 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 0.5rem;
        background: white;
    }

    .row {
        margin-bottom: 1.25rem;
    }

    .row:last-child {
        margin-bottom: 0;
    }

    /* Font Preview Styles */
    .font-preview {
        background: white;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        padding: 1.5rem;
        margin-top: 1rem;
        transition: all 0.3s ease;
    }

    .font-preview:hover {
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(122, 2, 2, 0.15);
    }

    .font-preview-heading {
        font-size: 1.75rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--secondary-color);
    }

    .font-preview-body {
        font-size: 1rem;
        color: #555555;
        line-height: 1.6;
    }

    /* Color Grid */
    .color-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .color-item {
        text-align: center;
    }

    .color-box {
        width: 100%;
        height: 80px;
        border-radius: 8px;
        border: 2px solid var(--border-color);
        margin-bottom: 0.5rem;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }

    .color-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .color-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--secondary-color);
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .color-value {
        font-size: 0.7rem;
        color: #6c757d;
        font-family: 'Courier New', monospace;
    }

    /* Image Upload Area */
    .image-upload-area {
        border: 2px dashed var(--border-color);
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fafbfc;
    }

    .image-upload-area:hover {
        border-color: var(--primary-color);
        background: white;
    }

    .image-upload-area i {
        font-size: 2.5rem;
        color: var(--border-color);
        margin-bottom: 1rem;
        display: block;
    }

    .image-upload-area:hover i {
        color: var(--primary-color);
    }

    .current-logo-preview {
        max-width: 250px;
        max-height: 100px;
        object-fit: contain;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        padding: 1rem;
        background: white;
        display: block;
        margin: 1rem auto;
    }

    /* Social Links */
    .social-link-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        margin-bottom: 0.75rem;
    }

    .social-icon-preview {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    /* Campus Cards */
    .campus-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .campus-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-color: var(--primary-color);
    }

    .campus-card h5 {
        color: var(--secondary-color);
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border-color);
    }

    /* Badge */
    .info-badge {
        display: inline-block;
        background: #e7f3ff;
        color: #004085;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .info-badge i {
        margin-right: 0.35rem;
    }

    /* Accordion Style for Sections */
    .accordion-section {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .accordion-header {
        background: #fafbfc;
        padding: 1rem 1.5rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .accordion-header:hover {
        background: #f0f1f3;
    }

    .accordion-header h4 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--secondary-color);
    }

    .accordion-body {
        padding: 1.5rem;
        display: none;
    }

    .accordion-body.active {
        display: block;
    }

    /* Icon Grid */
    .icon-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .icon-item {
        text-align: center;
        padding: 1rem;
        background: white;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .icon-item:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .icon-item img {
        width: 40px;
        height: 40px;
        object-fit: contain;
        margin-bottom: 0.5rem;
    }

    .icon-item p {
        font-size: 0.7rem;
        margin: 0;
        color: #6c757d;
        word-break: break-word;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1><i class="fas fa-paint-brush me-3"></i>Appearance Settings</h1>
        <p>Customize your website's look and feel</p>
    </div>

    <!-- Active Theme Info -->
    <?php if(isset($activeTheme)): ?>
    <div class="alert" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; margin-bottom: 25px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h5 style="margin: 0 0 5px 0; font-weight: 600;"><i class="fas fa-palette me-2"></i>Active Theme: <?php echo e($activeTheme['name'] ?? 'Default'); ?></h5>
                <p style="margin: 0; opacity: 0.9; font-size: 14px;">
                    Home: <?php echo e($activeTheme['home_version'] ?? 'home-v1'); ?> |
                    Header: <?php echo e($activeTheme['header_version'] ?? 'header-v1'); ?> |
                    Footer: <?php echo e($activeTheme['footer_version'] ?? 'footer-v1'); ?>

                </p>
            </div>
            <a href="/admin/theme-manager" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3); padding: 8px 20px; border-radius: 6px; text-decoration: none;">
                <i class="fas fa-swatchbook me-2"></i>Manage Themes
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Success/Error Messages -->
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- Tabs Container -->
    <div class="tabs-container">
        <ul class="nav nav-tabs" id="appearanceTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="colors-tab" data-bs-toggle="tab" data-bs-target="#colors" type="button">
                    <i class="fas fa-palette"></i>Colors
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="fonts-tab" data-bs-toggle="tab" data-bs-target="#fonts" type="button">
                    <i class="fas fa-font"></i>Fonts
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="logos-tab" data-bs-toggle="tab" data-bs-target="#logos" type="button">
                    <i class="fas fa-image"></i>Logos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="text-tab" data-bs-toggle="tab" data-bs-target="#text" type="button">
                    <i class="fas fa-align-left"></i>Text & Contact
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images" type="button">
                    <i class="fas fa-images"></i>Images & Icons
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero" type="button">
                    <i class="fas fa-bullhorn"></i>Hero Settings
                </button>
            </li>
        </ul>

        <div class="tab-content" id="appearanceTabContent">

            <!-- COLORS TAB -->
            <div class="tab-pane fade show active" id="colors" role="tabpanel">
                <form method="POST" action="/admin/appearance">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="section" value="colors">

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-palette me-2"></i>Brand Colors</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>These colors define your brand identity across the website</p>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Accent Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['base']['accent'] ?? '#c20000'); ?>"
                                             onclick="document.getElementById('accent-color').click()"></div>
                                        <input type="color" id="accent-color" name="accent" value="<?php echo e($data['colors']['base']['accent'] ?? '#c20000'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value">
                                        <input type="text" class="form-control" id="accent-text" value="<?php echo e($data['colors']['base']['accent'] ?? '#c20000'); ?>"
                                               oninput="document.getElementById('accent-color').value = this.value; document.querySelector('#accent-color').previousElementSibling.style.backgroundColor = this.value; document.getElementById('accent-color').name = 'accent';">
                                    </div>
                                    <small class="help-text">Primary brand color (buttons, links, highlights)</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Heading Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['base']['heading'] ?? '#00001b'); ?>"
                                             onclick="document.getElementById('heading-color').click()"></div>
                                        <input type="color" id="heading-color" name="heading" value="<?php echo e($data['colors']['base']['heading'] ?? '#00001b'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value">
                                        <input type="text" class="form-control" id="heading-text" value="<?php echo e($data['colors']['base']['heading'] ?? '#00001b'); ?>"
                                               oninput="document.getElementById('heading-color').value = this.value; document.querySelector('#heading-color').previousElementSibling.style.backgroundColor = this.value; document.getElementById('heading-color').name = 'heading';">
                                    </div>
                                    <small class="help-text">Color for all headings (H1-H6)</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Body Text Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['base']['body'] ?? '#555555'); ?>"
                                             onclick="document.getElementById('body-color').click()"></div>
                                        <input type="color" id="body-color" name="body" value="<?php echo e($data['colors']['base']['body'] ?? '#555555'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value">
                                        <input type="text" class="form-control" id="body-text" value="<?php echo e($data['colors']['base']['body'] ?? '#555555'); ?>"
                                               oninput="document.getElementById('body-color').value = this.value; document.querySelector('#body-color').previousElementSibling.style.backgroundColor = this.value; document.getElementById('body-color').name = 'body';">
                                    </div>
                                    <small class="help-text">Color for paragraph text</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-layer-group me-2"></i>Header Colors</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Background and text colors for header navigation</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Header Background Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['base']['header_bg'] ?? '#ffffff'); ?>"
                                             onclick="document.getElementById('header-bg-color').click()"></div>
                                        <input type="color" id="header-bg-color" name="header_bg" value="<?php echo e($data['colors']['base']['header_bg'] ?? '#ffffff'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value; updateHeaderPreview();">
                                        <input type="text" class="form-control" id="header-bg-text" value="<?php echo e($data['colors']['base']['header_bg'] ?? '#ffffff'); ?>"
                                               oninput="document.getElementById('header-bg-color').value = this.value; document.querySelector('#header-bg-color').previousElementSibling.style.backgroundColor = this.value; updateHeaderPreview();">
                                    </div>
                                    <small class="help-text">Background color for the website header/navigation bar</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Header Menu Text Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['base']['header_text'] ?? '#000000'); ?>"
                                             onclick="document.getElementById('header-text-color').click()"></div>
                                        <input type="color" id="header-text-color" name="header_text" value="<?php echo e($data['colors']['base']['header_text'] ?? '#000000'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value; updateHeaderPreview();">
                                        <input type="text" class="form-control" id="header-text-value" value="<?php echo e($data['colors']['base']['header_text'] ?? '#000000'); ?>"
                                               oninput="document.getElementById('header-text-color').value = this.value; document.querySelector('#header-text-color').previousElementSibling.style.backgroundColor = this.value; updateHeaderPreview();">
                                    </div>
                                    <small class="help-text">Text color for navigation menu items and links</small>
                                </div>
                            </div>
                        </div>

                        <!-- Header Preview -->
                        <div class="mt-3">
                            <h6 class="text-secondary mb-2"><i class="fas fa-eye me-2"></i>Header Preview</h6>
                            <div id="headerPreviewBox" class="rounded p-3 d-flex justify-content-between align-items-center" style="background-color: <?php echo e($data['colors']['base']['header_bg'] ?? '#ffffff'); ?>; border: 1px solid #ddd;">
                                <span id="headerPreviewLogo" style="font-weight: 600; font-size: 1.2rem; color: <?php echo e($data['colors']['base']['header_text'] ?? '#000000'); ?>;">Logo</span>
                                <div id="headerPreviewMenu" style="color: <?php echo e($data['colors']['base']['header_text'] ?? '#000000'); ?>;">
                                    <span class="me-3">Home</span>
                                    <span class="me-3">About</span>
                                    <span class="me-3">Programs</span>
                                    <span>Contact</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-layer-group me-2"></i>Footer Colors</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Background and text colors for website footer</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Footer Background Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['base']['footer_bg'] ?? '#1a1a2e'); ?>"
                                             onclick="document.getElementById('footer-bg-color').click()"></div>
                                        <input type="color" id="footer-bg-color" name="footer_bg" value="<?php echo e($data['colors']['base']['footer_bg'] ?? '#1a1a2e'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value; updateFooterPreview();">
                                        <input type="text" class="form-control" id="footer-bg-text" value="<?php echo e($data['colors']['base']['footer_bg'] ?? '#1a1a2e'); ?>"
                                               oninput="document.getElementById('footer-bg-color').value = this.value; document.querySelector('#footer-bg-color').previousElementSibling.style.backgroundColor = this.value; updateFooterPreview();">
                                    </div>
                                    <small class="help-text">Background color for the website footer section</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Footer Text Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>"
                                             onclick="document.getElementById('footer-text-color').click()"></div>
                                        <input type="color" id="footer-text-color" name="footer_text" value="<?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value; updateFooterPreview();">
                                        <input type="text" class="form-control" id="footer-text-value" value="<?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>"
                                               oninput="document.getElementById('footer-text-color').value = this.value; document.querySelector('#footer-text-color').previousElementSibling.style.backgroundColor = this.value; updateFooterPreview();">
                                    </div>
                                    <small class="help-text">Text color for footer content, links, and menu items</small>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Preview -->
                        <div class="mt-3">
                            <h6 class="text-secondary mb-2"><i class="fas fa-eye me-2"></i>Footer Preview</h6>
                            <div id="footerPreviewBox" class="rounded p-4" style="background-color: <?php echo e($data['colors']['base']['footer_bg'] ?? '#1a1a2e'); ?>;">
                                <div class="row">
                                    <div class="col-4">
                                        <h6 id="footerPreviewTitle1" style="color: <?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>;">Quick Links</h6>
                                        <p id="footerPreviewLinks1" style="color: <?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>; opacity: 0.8; font-size: 0.9rem;">Home | About | Programs</p>
                                    </div>
                                    <div class="col-4">
                                        <h6 id="footerPreviewTitle2" style="color: <?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>;">Contact Us</h6>
                                        <p id="footerPreviewLinks2" style="color: <?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>; opacity: 0.8; font-size: 0.9rem;">info@example.com</p>
                                    </div>
                                    <div class="col-4">
                                        <h6 id="footerPreviewTitle3" style="color: <?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>;">Follow Us</h6>
                                        <p id="footerPreviewLinks3" style="color: <?php echo e($data['colors']['base']['footer_text'] ?? '#ffffff'); ?>; opacity: 0.8; font-size: 0.9rem;">Facebook | Twitter</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-fill-drip me-2"></i>Gradient Colors</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Define gradient colors used across the website for buttons, banners, and decorative elements</p>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-secondary mb-3">Primary Gradient</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Start Color</label>
                                            <div class="color-picker-wrapper">
                                                <div class="color-preview" style="background-color: <?php echo e($data['colors']['gradient']['primary_start'] ?? '#667eea'); ?>"
                                                     onclick="document.getElementById('gradient-primary-start').click()"></div>
                                                <input type="color" id="gradient-primary-start" name="gradient_primary_start" value="<?php echo e($data['colors']['gradient']['primary_start'] ?? '#667eea'); ?>"
                                                       onchange="this.previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                                <input type="text" class="form-control" value="<?php echo e($data['colors']['gradient']['primary_start'] ?? '#667eea'); ?>"
                                                       oninput="document.getElementById('gradient-primary-start').value = this.value; document.querySelector('#gradient-primary-start').previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">End Color</label>
                                            <div class="color-picker-wrapper">
                                                <div class="color-preview" style="background-color: <?php echo e($data['colors']['gradient']['primary_end'] ?? '#764ba2'); ?>"
                                                     onclick="document.getElementById('gradient-primary-end').click()"></div>
                                                <input type="color" id="gradient-primary-end" name="gradient_primary_end" value="<?php echo e($data['colors']['gradient']['primary_end'] ?? '#764ba2'); ?>"
                                                       onchange="this.previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                                <input type="text" class="form-control" value="<?php echo e($data['colors']['gradient']['primary_end'] ?? '#764ba2'); ?>"
                                                       oninput="document.getElementById('gradient-primary-end').value = this.value; document.querySelector('#gradient-primary-end').previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-secondary mb-3">Secondary Gradient</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Start Color</label>
                                            <div class="color-picker-wrapper">
                                                <div class="color-preview" style="background-color: <?php echo e($data['colors']['gradient']['secondary_start'] ?? '#f093fb'); ?>"
                                                     onclick="document.getElementById('gradient-secondary-start').click()"></div>
                                                <input type="color" id="gradient-secondary-start" name="gradient_secondary_start" value="<?php echo e($data['colors']['gradient']['secondary_start'] ?? '#f093fb'); ?>"
                                                       onchange="this.previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                                <input type="text" class="form-control" value="<?php echo e($data['colors']['gradient']['secondary_start'] ?? '#f093fb'); ?>"
                                                       oninput="document.getElementById('gradient-secondary-start').value = this.value; document.querySelector('#gradient-secondary-start').previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">End Color</label>
                                            <div class="color-picker-wrapper">
                                                <div class="color-preview" style="background-color: <?php echo e($data['colors']['gradient']['secondary_end'] ?? '#f5576c'); ?>"
                                                     onclick="document.getElementById('gradient-secondary-end').click()"></div>
                                                <input type="color" id="gradient-secondary-end" name="gradient_secondary_end" value="<?php echo e($data['colors']['gradient']['secondary_end'] ?? '#f5576c'); ?>"
                                                       onchange="this.previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                                <input type="text" class="form-control" value="<?php echo e($data['colors']['gradient']['secondary_end'] ?? '#f5576c'); ?>"
                                                       oninput="document.getElementById('gradient-secondary-end').value = this.value; document.querySelector('#gradient-secondary-end').previousElementSibling.style.backgroundColor = this.value; updateGradientPreview();">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gradient Direction</label>
                            <select name="gradient_direction" id="gradient-direction" class="form-select" style="max-width: 200px;" onchange="updateGradientPreview()">
                                <option value="135deg" <?php echo e(($data['colors']['gradient']['direction'] ?? '135deg') == '135deg' ? 'selected' : ''); ?>>135deg (Diagonal)</option>
                                <option value="90deg" <?php echo e(($data['colors']['gradient']['direction'] ?? '135deg') == '90deg' ? 'selected' : ''); ?>>90deg (Horizontal)</option>
                                <option value="180deg" <?php echo e(($data['colors']['gradient']['direction'] ?? '135deg') == '180deg' ? 'selected' : ''); ?>>180deg (Vertical)</option>
                                <option value="45deg" <?php echo e(($data['colors']['gradient']['direction'] ?? '135deg') == '45deg' ? 'selected' : ''); ?>>45deg (Diagonal Up)</option>
                                <option value="0deg" <?php echo e(($data['colors']['gradient']['direction'] ?? '135deg') == '0deg' ? 'selected' : ''); ?>>0deg (Bottom to Top)</option>
                            </select>
                        </div>

                        <!-- Gradient Preview -->
                        <div class="mt-4">
                            <h6 class="text-secondary mb-3"><i class="fas fa-eye me-2"></i>Gradient Preview</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div id="primaryGradientPreview" class="rounded p-4 text-center text-white" style="background: linear-gradient(<?php echo e($data['colors']['gradient']['direction'] ?? '135deg'); ?>, <?php echo e($data['colors']['gradient']['primary_start'] ?? '#667eea'); ?> 0%, <?php echo e($data['colors']['gradient']['primary_end'] ?? '#764ba2'); ?> 100%);">
                                        <strong>Primary Gradient</strong>
                                        <p class="mb-0 mt-2 small opacity-75">Used for main CTAs and highlights</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div id="secondaryGradientPreview" class="rounded p-4 text-center text-white" style="background: linear-gradient(<?php echo e($data['colors']['gradient']['direction'] ?? '135deg'); ?>, <?php echo e($data['colors']['gradient']['secondary_start'] ?? '#f093fb'); ?> 0%, <?php echo e($data['colors']['gradient']['secondary_end'] ?? '#f5576c'); ?> 100%);">
                                        <strong>Secondary Gradient</strong>
                                        <p class="mb-0 mt-2 small opacity-75">Used for accents and decorations</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-mouse-pointer me-2"></i>Button Styling</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Global button styles applied to all buttons across the website</p>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Button Text Color</label>
                                    <div class="color-picker-wrapper">
                                        <div class="color-preview" style="background-color: <?php echo e($data['colors']['buttons']['text_color'] ?? '#ffffff'); ?>"
                                             onclick="document.getElementById('btn-text-color').click()"></div>
                                        <input type="color" id="btn-text-color" name="btn_text_color" value="<?php echo e($data['colors']['buttons']['text_color'] ?? '#ffffff'); ?>"
                                               onchange="this.previousElementSibling.style.backgroundColor = this.value; updateButtonPreview();">
                                        <input type="text" class="form-control" id="btn-text-value" value="<?php echo e($data['colors']['buttons']['text_color'] ?? '#ffffff'); ?>"
                                               oninput="document.getElementById('btn-text-color').value = this.value; document.querySelector('#btn-text-color').previousElementSibling.style.backgroundColor = this.value; updateButtonPreview();">
                                    </div>
                                    <small class="help-text">Text color inside buttons</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Vertical Padding</label>
                                    <select name="btn_padding_y" id="btn-padding-y" class="form-select" onchange="updateButtonPreview()">
                                        <option value="10px" <?php echo e(($data['colors']['buttons']['padding_y'] ?? '14px') == '10px' ? 'selected' : ''); ?>>Small (10px)</option>
                                        <option value="12px" <?php echo e(($data['colors']['buttons']['padding_y'] ?? '14px') == '12px' ? 'selected' : ''); ?>>Medium (12px)</option>
                                        <option value="14px" <?php echo e(($data['colors']['buttons']['padding_y'] ?? '14px') == '14px' ? 'selected' : ''); ?>>Default (14px)</option>
                                        <option value="16px" <?php echo e(($data['colors']['buttons']['padding_y'] ?? '14px') == '16px' ? 'selected' : ''); ?>>Large (16px)</option>
                                        <option value="18px" <?php echo e(($data['colors']['buttons']['padding_y'] ?? '14px') == '18px' ? 'selected' : ''); ?>>Extra Large (18px)</option>
                                    </select>
                                    <small class="help-text">Top and bottom padding</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Horizontal Padding</label>
                                    <select name="btn_padding_x" id="btn-padding-x" class="form-select" onchange="updateButtonPreview()">
                                        <option value="20px" <?php echo e(($data['colors']['buttons']['padding_x'] ?? '28px') == '20px' ? 'selected' : ''); ?>>Small (20px)</option>
                                        <option value="24px" <?php echo e(($data['colors']['buttons']['padding_x'] ?? '28px') == '24px' ? 'selected' : ''); ?>>Medium (24px)</option>
                                        <option value="28px" <?php echo e(($data['colors']['buttons']['padding_x'] ?? '28px') == '28px' ? 'selected' : ''); ?>>Default (28px)</option>
                                        <option value="32px" <?php echo e(($data['colors']['buttons']['padding_x'] ?? '28px') == '32px' ? 'selected' : ''); ?>>Large (32px)</option>
                                        <option value="40px" <?php echo e(($data['colors']['buttons']['padding_x'] ?? '28px') == '40px' ? 'selected' : ''); ?>>Extra Large (40px)</option>
                                    </select>
                                    <small class="help-text">Left and right padding</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Border Radius</label>
                                    <select name="btn_border_radius" id="btn-border-radius" class="form-select" onchange="updateButtonPreview()">
                                        <option value="0px" <?php echo e(($data['colors']['buttons']['border_radius'] ?? '10px') == '0px' ? 'selected' : ''); ?>>Square (0px)</option>
                                        <option value="4px" <?php echo e(($data['colors']['buttons']['border_radius'] ?? '10px') == '4px' ? 'selected' : ''); ?>>Slight (4px)</option>
                                        <option value="8px" <?php echo e(($data['colors']['buttons']['border_radius'] ?? '10px') == '8px' ? 'selected' : ''); ?>>Medium (8px)</option>
                                        <option value="10px" <?php echo e(($data['colors']['buttons']['border_radius'] ?? '10px') == '10px' ? 'selected' : ''); ?>>Default (10px)</option>
                                        <option value="15px" <?php echo e(($data['colors']['buttons']['border_radius'] ?? '10px') == '15px' ? 'selected' : ''); ?>>Rounded (15px)</option>
                                        <option value="25px" <?php echo e(($data['colors']['buttons']['border_radius'] ?? '10px') == '25px' ? 'selected' : ''); ?>>Pill (25px)</option>
                                        <option value="50px" <?php echo e(($data['colors']['buttons']['border_radius'] ?? '10px') == '50px' ? 'selected' : ''); ?>>Full Pill (50px)</option>
                                    </select>
                                    <small class="help-text">Corner roundness</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Font Size</label>
                                    <select name="btn_font_size" id="btn-font-size" class="form-select" onchange="updateButtonPreview()">
                                        <option value="14px" <?php echo e(($data['colors']['buttons']['font_size'] ?? '16px') == '14px' ? 'selected' : ''); ?>>Small (14px)</option>
                                        <option value="15px" <?php echo e(($data['colors']['buttons']['font_size'] ?? '16px') == '15px' ? 'selected' : ''); ?>>Medium (15px)</option>
                                        <option value="16px" <?php echo e(($data['colors']['buttons']['font_size'] ?? '16px') == '16px' ? 'selected' : ''); ?>>Default (16px)</option>
                                        <option value="17px" <?php echo e(($data['colors']['buttons']['font_size'] ?? '16px') == '17px' ? 'selected' : ''); ?>>Large (17px)</option>
                                        <option value="18px" <?php echo e(($data['colors']['buttons']['font_size'] ?? '16px') == '18px' ? 'selected' : ''); ?>>Extra Large (18px)</option>
                                    </select>
                                    <small class="help-text">Text size in buttons</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Font Weight</label>
                                    <select name="btn_font_weight" id="btn-font-weight" class="form-select" onchange="updateButtonPreview()">
                                        <option value="400" <?php echo e(($data['colors']['buttons']['font_weight'] ?? '500') == '400' ? 'selected' : ''); ?>>Normal (400)</option>
                                        <option value="500" <?php echo e(($data['colors']['buttons']['font_weight'] ?? '500') == '500' ? 'selected' : ''); ?>>Medium (500)</option>
                                        <option value="600" <?php echo e(($data['colors']['buttons']['font_weight'] ?? '500') == '600' ? 'selected' : ''); ?>>Semi Bold (600)</option>
                                        <option value="700" <?php echo e(($data['colors']['buttons']['font_weight'] ?? '500') == '700' ? 'selected' : ''); ?>>Bold (700)</option>
                                    </select>
                                    <small class="help-text">Text thickness</small>
                                </div>
                            </div>
                        </div>

                        <!-- Button Preview -->
                        <div class="mt-4">
                            <h6 class="text-secondary mb-3"><i class="fas fa-eye me-2"></i>Button Preview</h6>
                            <div class="p-4 bg-light rounded d-flex flex-wrap gap-3 align-items-center justify-content-center">
                                <button type="button" id="buttonPreview" class="td_btn td_style_1" style="
                                    background: linear-gradient(<?php echo e($data['colors']['gradient']['direction'] ?? '135deg'); ?>, <?php echo e($data['colors']['gradient']['primary_start'] ?? '#667eea'); ?> 0%, <?php echo e($data['colors']['gradient']['primary_end'] ?? '#764ba2'); ?> 100%);
                                    color: <?php echo e($data['colors']['buttons']['text_color'] ?? '#ffffff'); ?>;
                                    padding: <?php echo e($data['colors']['buttons']['padding_y'] ?? '14px'); ?> <?php echo e($data['colors']['buttons']['padding_x'] ?? '28px'); ?>;
                                    border-radius: <?php echo e($data['colors']['buttons']['border_radius'] ?? '10px'); ?>;
                                    font-size: <?php echo e($data['colors']['buttons']['font_size'] ?? '16px'); ?>;
                                    font-weight: <?php echo e($data['colors']['buttons']['font_weight'] ?? '500'); ?>;
                                    border: none;
                                    cursor: pointer;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                ">
                                    <span>Apply Now</span>
                                    <svg width="16" height="10" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18.5303 6.53033C18.8232 6.23744 18.8232 5.76256 18.5303 5.46967L13.7574 0.696699C13.4645 0.403806 12.9896 0.403806 12.6967 0.696699C12.4038 0.989593 12.4038 1.46447 12.6967 1.75736L16.9393 6L12.6967 10.2426C12.4038 10.5355 12.4038 11.0104 12.6967 11.3033C12.9896 11.5962 13.4645 11.5962 13.7574 11.3033L18.5303 6.53033ZM0 6.75H18V5.25H0V6.75Z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button type="button" id="buttonPreview2" class="td_btn td_style_1" style="
                                    background: linear-gradient(<?php echo e($data['colors']['gradient']['direction'] ?? '135deg'); ?>, <?php echo e($data['colors']['gradient']['primary_start'] ?? '#667eea'); ?> 0%, <?php echo e($data['colors']['gradient']['primary_end'] ?? '#764ba2'); ?> 100%);
                                    color: <?php echo e($data['colors']['buttons']['text_color'] ?? '#ffffff'); ?>;
                                    padding: <?php echo e($data['colors']['buttons']['padding_y'] ?? '14px'); ?> <?php echo e($data['colors']['buttons']['padding_x'] ?? '28px'); ?>;
                                    border-radius: <?php echo e($data['colors']['buttons']['border_radius'] ?? '10px'); ?>;
                                    font-size: <?php echo e($data['colors']['buttons']['font_size'] ?? '16px'); ?>;
                                    font-weight: <?php echo e($data['colors']['buttons']['font_weight'] ?? '500'); ?>;
                                    border: none;
                                    cursor: pointer;
                                ">Learn More</button>
                                <button type="button" id="buttonPreview3" class="td_btn td_style_1" style="
                                    background: linear-gradient(<?php echo e($data['colors']['gradient']['direction'] ?? '135deg'); ?>, <?php echo e($data['colors']['gradient']['primary_start'] ?? '#667eea'); ?> 0%, <?php echo e($data['colors']['gradient']['primary_end'] ?? '#764ba2'); ?> 100%);
                                    color: <?php echo e($data['colors']['buttons']['text_color'] ?? '#ffffff'); ?>;
                                    padding: <?php echo e($data['colors']['buttons']['padding_y'] ?? '14px'); ?> <?php echo e($data['colors']['buttons']['padding_x'] ?? '28px'); ?>;
                                    border-radius: <?php echo e($data['colors']['buttons']['border_radius'] ?? '10px'); ?>;
                                    font-size: <?php echo e($data['colors']['buttons']['font_size'] ?? '16px'); ?>;
                                    font-weight: <?php echo e($data['colors']['buttons']['font_weight'] ?? '500'); ?>;
                                    border: none;
                                    cursor: pointer;
                                ">Contact Us</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-swatchbook me-2"></i>Extended Color Palette</h3>
                        <p class="text-muted mb-3">View all colors from your theme. These are automatically managed through global-colors.json</p>

                        <div class="color-grid">
                            <?php if(isset($data['colors']['base'])): ?>
                                <?php $__currentLoopData = $data['colors']['base']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($key != 'accent' && $key != 'heading' && $key != 'body'): ?>
                                    <div class="color-item">
                                        <div class="color-box" style="background-color: <?php echo e($color); ?>"></div>
                                        <div class="color-label"><?php echo e(str_replace('_', ' ', $key)); ?></div>
                                        <div class="color-value"><?php echo e($color); ?></div>
                                    </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Color Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- FONTS TAB -->
            <div class="tab-pane fade" id="fonts" role="tabpanel">
                <form method="POST" action="/admin/appearance" id="fontForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="section" value="fonts">

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-font me-2"></i>Typography Settings</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Choose fonts that represent your brand personality</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Primary Font (Headings)</label>
                                    <select name="primary_font" id="primaryFont" class="form-select" onchange="updateFontPreview()">
                                        <option value="Fredoka" <?php echo e((($data['fonts']['default']['primary'] ?? 'Fredoka') == 'Fredoka') ? 'selected' : ''); ?>>Fredoka</option>
                                        <option value="Poppins" <?php echo e((($data['fonts']['default']['primary'] ?? '') == 'Poppins') ? 'selected' : ''); ?>>Poppins</option>
                                        <option value="Euclid Circular A" <?php echo e((($data['fonts']['default']['primary'] ?? '') == 'Euclid Circular A') ? 'selected' : ''); ?>>Euclid Circular A</option>
                                        <option value="Adobe Garamond Pro" <?php echo e((($data['fonts']['default']['primary'] ?? '') == 'Adobe Garamond Pro') ? 'selected' : ''); ?>>Adobe Garamond Pro</option>
                                        <option value="Roboto" <?php echo e((($data['fonts']['default']['primary'] ?? '') == 'Roboto') ? 'selected' : ''); ?>>Roboto</option>
                                        <option value="Open Sans" <?php echo e((($data['fonts']['default']['primary'] ?? '') == 'Open Sans') ? 'selected' : ''); ?>>Open Sans</option>
                                        <option value="Montserrat" <?php echo e((($data['fonts']['default']['primary'] ?? '') == 'Montserrat') ? 'selected' : ''); ?>>Montserrat</option>
                                        <option value="Inter" <?php echo e((($data['fonts']['default']['primary'] ?? '') == 'Inter') ? 'selected' : ''); ?>>Inter</option>
                                    </select>
                                    <small class="help-text">Used for headings and important text</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Secondary Font (Body Text)</label>
                                    <select name="secondary_font" id="secondaryFont" class="form-select" onchange="updateFontPreview()">
                                        <option value="Poppins" <?php echo e((($data['fonts']['default']['secondary'] ?? 'Poppins') == 'Poppins') ? 'selected' : ''); ?>>Poppins</option>
                                        <option value="Fredoka" <?php echo e((($data['fonts']['default']['secondary'] ?? '') == 'Fredoka') ? 'selected' : ''); ?>>Fredoka</option>
                                        <option value="Euclid Circular A" <?php echo e((($data['fonts']['default']['secondary'] ?? '') == 'Euclid Circular A') ? 'selected' : ''); ?>>Euclid Circular A</option>
                                        <option value="Adobe Garamond Pro" <?php echo e((($data['fonts']['default']['secondary'] ?? '') == 'Adobe Garamond Pro') ? 'selected' : ''); ?>>Adobe Garamond Pro</option>
                                        <option value="Roboto" <?php echo e((($data['fonts']['default']['secondary'] ?? '') == 'Roboto') ? 'selected' : ''); ?>>Roboto</option>
                                        <option value="Open Sans" <?php echo e((($data['fonts']['default']['secondary'] ?? '') == 'Open Sans') ? 'selected' : ''); ?>>Open Sans</option>
                                        <option value="Montserrat" <?php echo e((($data['fonts']['default']['secondary'] ?? '') == 'Montserrat') ? 'selected' : ''); ?>>Montserrat</option>
                                        <option value="Inter" <?php echo e((($data['fonts']['default']['secondary'] ?? '') == 'Inter') ? 'selected' : ''); ?>>Inter</option>
                                    </select>
                                    <small class="help-text">Used for body text and paragraphs</small>
                                </div>
                            </div>
                        </div>

                        <!-- Font Preview -->
                        <div class="font-preview">
                            <div class="font-preview-heading" id="headingPreview" style="font-family: <?php echo e($data['fonts']['default']['primary'] ?? 'Fredoka'); ?>, sans-serif;">
                                Transform Your Learning Experience
                            </div>
                            <div class="font-preview-body" id="bodyPreview" style="font-family: <?php echo e($data['fonts']['default']['secondary'] ?? 'Poppins'); ?>, sans-serif;">
                                Discover world-class education with our comprehensive courses designed by industry experts. Join thousands of students who are already transforming their careers through quality online learning.
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-text-height me-2"></i>Font Specifications</h3>
                        <p class="text-muted mb-3">Current font settings from global-fonts.json</p>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Font Weights</label>
                                    <div class="p-3 bg-white border rounded">
                                        <?php if(isset($data['fonts']['weights'])): ?>
                                            <?php $__currentLoopData = $data['fonts']['weights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $weight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-capitalize"><?php echo e($name); ?>:</span>
                                                    <strong><?php echo e($weight); ?></strong>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Font Sizes</label>
                                    <div class="p-3 bg-white border rounded" style="max-height: 200px; overflow-y: auto;">
                                        <?php if(isset($data['fonts']['sizes'])): ?>
                                            <?php $__currentLoopData = array_slice($data['fonts']['sizes'], 0, 8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-capitalize"><?php echo e($name); ?>:</span>
                                                    <strong><?php echo e($size); ?></strong>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Line Heights</label>
                                    <div class="p-3 bg-white border rounded">
                                        <?php if(isset($data['fonts']['line_heights'])): ?>
                                            <?php $__currentLoopData = $data['fonts']['line_heights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $height): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-capitalize"><?php echo e($name); ?>:</span>
                                                    <strong><?php echo e($height); ?></strong>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Font Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- LOGOS TAB -->
            <div class="tab-pane fade" id="logos" role="tabpanel">
                <form method="POST" action="/admin/appearance">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="section" value="logos">

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-image me-2"></i>Header Logo</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Logo displayed in the website header and navigation</p>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Logo Path</label>
                                    <div class="input-group">
                                        <input type="text" name="header_logo" id="headerLogoPath" class="form-control"
                                               value="<?php echo e($data['logos']['header']['default'] ?? 'assets/img/logo_v6.svg'); ?>"
                                               placeholder="assets/img/logo.svg"
                                               oninput="updateLogoPreview('headerLogoPath', 'headerLogoPreview')">
                                        <button type="button" class="btn btn-outline-primary" onclick="openMediaBrowser('headerLogoPath', 'headerLogoPreview')">
                                            <i class="fas fa-folder-open"></i> Browse Media
                                        </button>
                                    </div>
                                    <small class="help-text">Select from media library or enter path manually</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Preview</label>
                                <img src="/<?php echo e($data['logos']['header']['default'] ?? 'assets/img/logo_v6.svg'); ?>"
                                     alt="Header Logo" class="current-logo-preview" id="headerLogoPreview"
                                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%2280%22%3E%3Crect width=%22200%22 height=%2280%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22%3ENo Image%3C/text%3E%3C/svg%3E'">
                            </div>
                        </div>

                        <div class="mt-3">
                            <h6 class="mb-2 text-secondary">Available Logo Variants:</h6>
                            <div class="d-flex flex-wrap gap-3">
                                <?php if(isset($data['logos']['header'])): ?>
                                    <?php $__currentLoopData = $data['logos']['header']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($path)): ?>
                                        <div class="p-2 border rounded text-center" style="cursor: pointer;"
                                             onclick="document.getElementById('headerLogoPath').value='<?php echo e($path); ?>'; document.getElementById('headerLogoPreview').src='/<?php echo e($path); ?>';">
                                            <img src="/<?php echo e($path); ?>" alt="<?php echo e($key); ?>" style="max-width: 100px; max-height: 40px; object-fit: contain;">
                                            <small class="d-block mt-1 text-muted"><?php echo e($key); ?></small>
                                        </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-image me-2"></i>Footer Logo</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Logo displayed in the website footer</p>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Logo Path</label>
                                    <div class="input-group">
                                        <input type="text" name="footer_logo" id="footerLogoPath" class="form-control"
                                               value="<?php echo e($data['logos']['footer']['default'] ?? 'assets/img/footer_logo.svg'); ?>"
                                               placeholder="assets/img/footer_logo.svg"
                                               oninput="updateLogoPreview('footerLogoPath', 'footerLogoPreview')">
                                        <button type="button" class="btn btn-outline-primary" onclick="openMediaBrowser('footerLogoPath', 'footerLogoPreview')">
                                            <i class="fas fa-folder-open"></i> Browse Media
                                        </button>
                                    </div>
                                    <small class="help-text">Select from media library or enter path manually</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Preview</label>
                                <img src="/<?php echo e($data['logos']['footer']['default'] ?? 'assets/img/footer_logo.svg'); ?>"
                                     alt="Footer Logo" class="current-logo-preview" id="footerLogoPreview"
                                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%2280%22%3E%3Crect width=%22200%22 height=%2280%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22%3ENo Image%3C/text%3E%3C/svg%3E'">
                            </div>
                        </div>

                        <div class="mt-3">
                            <h6 class="mb-2 text-secondary">Available Logo Variants:</h6>
                            <div class="d-flex flex-wrap gap-3">
                                <?php if(isset($data['logos']['footer'])): ?>
                                    <?php $__currentLoopData = $data['logos']['footer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($path)): ?>
                                        <div class="p-2 border rounded text-center" style="cursor: pointer;"
                                             onclick="document.getElementById('footerLogoPath').value='<?php echo e($path); ?>'; document.getElementById('footerLogoPreview').src='/<?php echo e($path); ?>';">
                                            <img src="/<?php echo e($path); ?>" alt="<?php echo e($key); ?>" style="max-width: 100px; max-height: 40px; object-fit: contain;">
                                            <small class="d-block mt-1 text-muted"><?php echo e($key); ?></small>
                                        </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Logo Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- TEXT & CONTACT TAB -->
            <div class="tab-pane fade" id="text" role="tabpanel">
                <form method="POST" action="/admin/appearance">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="section" value="text">

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-phone me-2"></i>Contact Information</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Primary contact details displayed across the website</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-phone me-1"></i> Primary Phone</label>
                                    <input type="text" name="phone_primary" class="form-control"
                                           value="<?php echo e($data['text']['contact']['phone']['primary'] ?? ''); ?>"
                                           placeholder="+23 (000) 68 603" required>
                                    <small class="help-text">Displayed in header and contact sections</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-phone me-1"></i> Secondary Phone</label>
                                    <input type="text" name="phone_secondary" class="form-control"
                                           value="<?php echo e($data['text']['contact']['phone']['secondary'] ?? ''); ?>"
                                           placeholder="990 66789 7682">
                                    <small class="help-text">Alternative contact number</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-envelope me-1"></i> Primary Email</label>
                                    <input type="email" name="email_primary" class="form-control"
                                           value="<?php echo e($data['text']['contact']['email']['primary'] ?? ''); ?>"
                                           placeholder="info@educve.com" required>
                                    <small class="help-text">Main contact email address</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-envelope me-1"></i> Support Email</label>
                                    <input type="email" name="email_support" class="form-control"
                                           value="<?php echo e($data['text']['contact']['email']['support'] ?? ''); ?>"
                                           placeholder="support@educve.com">
                                    <small class="help-text">Support and inquiry email</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-map-marker-alt me-1"></i> Primary Address</label>
                            <textarea name="address_primary" class="form-control" rows="2" required><?php echo e($data['text']['contact']['address']['primary'] ?? ''); ?></textarea>
                            <small class="help-text">Main office address</small>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-share-alt me-2"></i>Social Media Links</h3>
                        <p class="text-muted mb-3">Social media links are managed in global-text.json under contact.socials</p>

                        <div class="row">
                            <?php if(isset($data['text']['contact']['socials'])): ?>
                                <?php $__currentLoopData = array_slice($data['text']['contact']['socials'], 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-6">
                                    <div class="social-link-item">
                                        <div class="social-icon-preview">
                                            <i class="<?php echo e($social['icon'] ?? 'fa-brands fa-link'); ?>"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <small class="text-muted d-block"><?php echo e($social['icon'] ?? 'Social Link'); ?></small>
                                            <strong class="text-truncate d-block" style="max-width: 250px;"><?php echo e($social['url'] ?? '#'); ?></strong>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-mouse-pointer me-2"></i>Header CTA Button</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>Call-to-action button in website header</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Button Label</label>
                                    <input type="text" name="cta_label" class="form-control"
                                           value="<?php echo e($data['text']['header']['cta_button']['label'] ?? 'Apply Now'); ?>" required>
                                    <small class="help-text">Text shown on the button</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Button URL</label>
                                    <input type="text" name="cta_url" class="form-control"
                                           value="<?php echo e($data['text']['header']['cta_button']['url'] ?? '/students-registrations'); ?>" required>
                                    <small class="help-text">Link destination when clicked</small>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Preview -->
                        <div class="mt-3 text-center p-3 bg-light border rounded">
                            <p class="text-muted mb-2">Preview:</p>
                            <a href="#" class="btn btn-primary" style="background: var(--primary-color); border: none;">
                                <?php echo e($data['text']['header']['cta_button']['label'] ?? 'Apply Now'); ?>

                            </a>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-info-circle me-2"></i>Footer Content</h3>

                        <div class="mb-3">
                            <label class="form-label">About Text</label>
                            <textarea name="footer_about_text" class="form-control" rows="3" required><?php echo e($data['text']['footer']['about']['text'] ?? ''); ?></textarea>
                            <small class="help-text">Short description shown in footer about section</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subscribe Title</label>
                            <input type="text" name="footer_subscribe_title" class="form-control"
                                   value="<?php echo e($data['text']['footer']['subscribe']['title'] ?? 'Subscribe Now'); ?>">
                            <small class="help-text">Newsletter subscription section title</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Copyright Text</label>
                            <input type="text" name="footer_copyright" class="form-control"
                                   value="<?php echo e($data['text']['footer']['bottom']['copyright'] ?? ''); ?>" required>
                            <small class="help-text">Copyright notice at bottom of page</small>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-building me-2"></i>Campus Locations</h3>
                        <p class="text-muted mb-3">Multiple campus locations from global-text.json</p>

                        <?php if(isset($data['text']['contact']['campuses'])): ?>
                            <?php $__currentLoopData = $data['text']['contact']['campuses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="campus-card">
                                <h5><i class="fas fa-map-marker-alt me-2"></i><?php echo e($campus['name'] ?? 'Campus'); ?></h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Address:</strong><br><?php echo e($campus['address'] ?? 'N/A'); ?></p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="mb-2"><strong>Phone:</strong><br><?php echo e($campus['phone'] ?? 'N/A'); ?></p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="mb-2"><strong>Email:</strong><br><?php echo e($campus['email'] ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Text & Contact Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- IMAGES & ICONS TAB -->
            <div class="tab-pane fade" id="images" role="tabpanel">
                <div class="form-section">
                    <h3 class="form-section-title"><i class="fas fa-images me-2"></i>Image Management</h3>
                    <p class="info-badge"><i class="fas fa-info-circle"></i>All images are managed through global-images.json file</p>

                    <div class="alert alert-info">
                        <i class="fas fa-lightbulb me-2"></i>
                        <strong>Note:</strong> Images are organized hierarchically by page and component. To modify images, edit the global-images.json file directly or use the file path inputs throughout the admin panel.
                    </div>

                    <!-- Common Icons Section -->
                    <div class="accordion-section">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4><i class="fas fa-icons me-2"></i>Common Icons</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="accordion-body">
                            <p class="text-muted">Icons used across multiple pages</p>
                            <div class="icon-grid">
                                <?php if(isset($data['global_images']['icons']['common'])): ?>
                                    <?php $__currentLoopData = $data['global_images']['icons']['common']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="icon-item">
                                        <img src="/<?php echo e($path); ?>" alt="<?php echo e($name); ?>"
                                             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22%3E%3Crect width=%2240%22 height=%2240%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2210%22%3E?%3C/text%3E%3C/svg%3E'">
                                        <p><?php echo e(str_replace('_', ' ', $name)); ?></p>
                                        <small class="text-muted d-block" style="font-size: 0.6rem; word-break: break-all;"><?php echo e($path); ?></small>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Avatars Section -->
                    <div class="accordion-section">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4><i class="fas fa-user-circle me-2"></i>Avatars & Profile Images</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="accordion-body">
                            <p class="text-muted">User avatars and profile images</p>
                            <div class="icon-grid">
                                <?php if(isset($data['global_images']['avatars']['common'])): ?>
                                    <?php $__currentLoopData = $data['global_images']['avatars']['common']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="icon-item">
                                        <img src="/<?php echo e($path); ?>" alt="Avatar <?php echo e($index + 1); ?>" style="border-radius: 50%;"
                                             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22%3E%3Ccircle cx=%2220%22 cy=%2220%22 r=%2220%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22%3E?%3C/text%3E%3C/svg%3E'">
                                        <p>Avatar <?php echo e($index + 1); ?></p>
                                        <small class="text-muted d-block" style="font-size: 0.6rem; word-break: break-all;"><?php echo e($path); ?></small>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Category Images -->
                    <div class="accordion-section">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4><i class="fas fa-folder-open me-2"></i>Category & Section Images</h4>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="accordion-body">
                            <p class="text-muted">Images organized by category and section</p>

                            <?php
                                $imageCategories = ['home_v1', 'home_v2', 'about', 'courses', 'blog'];
                            ?>

                            <?php $__currentLoopData = $imageCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(isset($data['global_images'][$category])): ?>
                                <div class="mb-4">
                                    <h6 class="text-uppercase text-secondary mb-3 pb-2 border-bottom">
                                        <i class="fas fa-folder me-2"></i><?php echo e(str_replace('_', ' ', $category)); ?>

                                    </h6>
                                    <div class="row">
                                        <?php
                                            $categoryImages = $data['global_images'][$category];
                                            $displayCount = 0;
                                            $maxDisplay = 8;
                                        ?>

                                        <?php $__currentLoopData = $categoryImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section => $images): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if(is_array($images) && $displayCount < $maxDisplay): ?>
                                                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($displayCount < $maxDisplay && !empty($path) && is_string($path)): ?>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="icon-item">
                                                            <img src="/<?php echo e($path); ?>" alt="<?php echo e($section); ?>" style="width: 80px; height: 60px;"
                                                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2280%22 height=%2260%22%3E%3Crect width=%2280%22 height=%2260%22 fill=%22%23f0f0f0%22/%3E%3C/svg%3E'">
                                                            <p><?php echo e(str_replace('_', ' ', $section)); ?></p>
                                                            <small class="text-muted d-block" style="font-size: 0.6rem; word-break: break-all;"><?php echo e($path); ?></small>
                                                        </div>
                                                    </div>
                                                    <?php $displayCount++; ?>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <?php if($displayCount >= $maxDisplay): ?>
                                        <p class="text-muted text-center">
                                            <small>Showing first <?php echo e($maxDisplay); ?> images. Edit global-images.json to view all.</small>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- JSON File Reference -->
                    <div class="mt-4 p-3 bg-light border rounded">
                        <h6 class="mb-2"><i class="fas fa-file-code me-2"></i>JSON File Location</h6>
                        <p class="mb-1"><strong>Path:</strong> <code>storage/app/content/global-json/global-images.json</code></p>
                        <p class="mb-0 text-muted">
                            <small>To add or modify images, edit this JSON file directly and ensure image files are placed in the public directory.</small>
                        </p>
                    </div>
                </div>
            </div>

            <!-- HERO SETTINGS TAB -->
            <div class="tab-pane fade" id="hero" role="tabpanel">
                <form method="POST" action="/admin/appearance">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="section" value="hero">

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-bullhorn me-2"></i>Global Hero Section Settings</h3>
                        <p class="info-badge"><i class="fas fa-info-circle"></i>These settings apply globally to all hero sections across the website</p>

                        <div class="mb-4">
                            <label class="form-label">Hero Heading Text</label>
                            <input type="text" name="hero_heading" class="form-control form-control-lg"
                                   value="<?php echo e($data['text']['hero']['heading'] ?? 'Transform Your Future With Quality Education'); ?>"
                                   placeholder="Enter main hero heading" required>
                            <small class="help-text">Main heading displayed in hero sections (H1)</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Hero Subheading Text</label>
                            <textarea name="hero_subheading" class="form-control" rows="2"
                                      placeholder="Enter subheading text"><?php echo e($data['text']['hero']['subheading'] ?? 'Discover world-class programs designed to help you succeed in your career'); ?></textarea>
                            <small class="help-text">Supporting text displayed below the main heading</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Badge/Label Text</label>
                                    <input type="text" name="hero_badge_text" class="form-control"
                                           value="<?php echo e($data['text']['hero']['badge_text'] ?? 'Welcome to EduCVE'); ?>"
                                           placeholder="e.g., Welcome to EduCVE">
                                    <small class="help-text">Small badge text shown above the heading</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Overlay Opacity</label>
                                    <select name="hero_overlay_opacity" class="form-select">
                                        <option value="0.3" <?php echo e(($data['text']['hero']['overlay_opacity'] ?? '0.5') == '0.3' ? 'selected' : ''); ?>>Light (0.3)</option>
                                        <option value="0.4" <?php echo e(($data['text']['hero']['overlay_opacity'] ?? '0.5') == '0.4' ? 'selected' : ''); ?>>Medium-Light (0.4)</option>
                                        <option value="0.5" <?php echo e(($data['text']['hero']['overlay_opacity'] ?? '0.5') == '0.5' ? 'selected' : ''); ?>>Medium (0.5)</option>
                                        <option value="0.6" <?php echo e(($data['text']['hero']['overlay_opacity'] ?? '0.5') == '0.6' ? 'selected' : ''); ?>>Medium-Dark (0.6)</option>
                                        <option value="0.7" <?php echo e(($data['text']['hero']['overlay_opacity'] ?? '0.5') == '0.7' ? 'selected' : ''); ?>>Dark (0.7)</option>
                                    </select>
                                    <small class="help-text">Background overlay darkness level</small>
                                </div>
                            </div>
                        </div>

                        <!-- Hero Preview -->
                        <div class="mt-4">
                            <h6 class="text-secondary mb-3"><i class="fas fa-eye me-2"></i>Preview</h6>
                            <div class="hero-preview-box" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('/assets/img/hero_bg.jpg'); background-size: cover; background-position: center; border-radius: 10px; padding: 60px 40px; text-align: center;">
                                <span class="badge bg-primary mb-3" id="previewBadge"><?php echo e($data['text']['hero']['badge_text'] ?? 'Welcome to EduCVE'); ?></span>
                                <h2 class="text-white mb-3" id="previewHeading" style="font-size: 2rem;"><?php echo e($data['text']['hero']['heading'] ?? 'Transform Your Future With Quality Education'); ?></h2>
                                <p class="text-white-50" id="previewSubheading"><?php echo e($data['text']['hero']['subheading'] ?? 'Discover world-class programs designed to help you succeed in your career'); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title"><i class="fas fa-info-circle me-2"></i>Usage Information</h3>
                        <div class="alert alert-info mb-0">
                            <p class="mb-2"><strong>Where these settings apply:</strong></p>
                            <ul class="mb-0">
                                <li>Homepage hero sections</li>
                                <li>Department page hero banners</li>
                                <li>Program page headers</li>
                                <li>Any page using the hero-standard or hero-slider components</li>
                            </ul>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Hero Settings
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Media Browser Modal -->
    <div class="modal fade" id="mediaBrowserModal" tabindex="-1" aria-labelledby="mediaBrowserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mediaBrowserModalLabel"><i class="fas fa-images me-2"></i>Select from Media Library</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" id="mediaSearchInput" placeholder="Search images...">
                        </div>
                    </div>
                    <div id="mediaGridContainer" style="max-height: 400px; overflow-y: auto;">
                        <div class="text-center py-5">
                            <i class="fas fa-spinner fa-spin fa-2x text-muted"></i>
                            <p class="mt-2 text-muted">Loading media library...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Font Preview Update
    function updateFontPreview() {
        const primaryFont = document.getElementById('primaryFont').value;
        const secondaryFont = document.getElementById('secondaryFont').value;

        document.getElementById('headingPreview').style.fontFamily = primaryFont + ', sans-serif';
        document.getElementById('bodyPreview').style.fontFamily = secondaryFont + ', sans-serif';
    }

    // Logo Preview Update
    function updateLogoPreview(inputId, previewId) {
        const path = document.getElementById(inputId).value;
        const preview = document.getElementById(previewId);
        preview.src = '/' + path;
    }

    // Header Preview Update
    function updateHeaderPreview() {
        const bgColor = document.getElementById('header-bg-color')?.value || '#ffffff';
        const textColor = document.getElementById('header-text-color')?.value || '#000000';

        const previewBox = document.getElementById('headerPreviewBox');
        const previewLogo = document.getElementById('headerPreviewLogo');
        const previewMenu = document.getElementById('headerPreviewMenu');

        if (previewBox) previewBox.style.backgroundColor = bgColor;
        if (previewLogo) previewLogo.style.color = textColor;
        if (previewMenu) previewMenu.style.color = textColor;
    }

    // Footer Preview Update
    function updateFooterPreview() {
        const bgColor = document.getElementById('footer-bg-color')?.value || '#1a1a2e';
        const textColor = document.getElementById('footer-text-color')?.value || '#ffffff';

        const previewBox = document.getElementById('footerPreviewBox');
        if (previewBox) previewBox.style.backgroundColor = bgColor;

        // Update all footer preview text elements
        for (let i = 1; i <= 3; i++) {
            const title = document.getElementById(`footerPreviewTitle${i}`);
            const links = document.getElementById(`footerPreviewLinks${i}`);
            if (title) title.style.color = textColor;
            if (links) links.style.color = textColor;
        }
    }

    // Button Preview Update
    function updateButtonPreview() {
        const textColor = document.getElementById('btn-text-color')?.value || '#ffffff';
        const paddingY = document.getElementById('btn-padding-y')?.value || '14px';
        const paddingX = document.getElementById('btn-padding-x')?.value || '28px';
        const borderRadius = document.getElementById('btn-border-radius')?.value || '10px';
        const fontSize = document.getElementById('btn-font-size')?.value || '16px';
        const fontWeight = document.getElementById('btn-font-weight')?.value || '500';

        // Get gradient colors for button background
        const primaryStart = document.getElementById('gradient-primary-start')?.value || '#667eea';
        const primaryEnd = document.getElementById('gradient-primary-end')?.value || '#764ba2';
        const direction = document.getElementById('gradient-direction')?.value || '135deg';

        const buttons = ['buttonPreview', 'buttonPreview2', 'buttonPreview3'];
        buttons.forEach(btnId => {
            const btn = document.getElementById(btnId);
            if (btn) {
                btn.style.color = textColor;
                btn.style.padding = `${paddingY} ${paddingX}`;
                btn.style.borderRadius = borderRadius;
                btn.style.fontSize = fontSize;
                btn.style.fontWeight = fontWeight;
                btn.style.background = `linear-gradient(${direction}, ${primaryStart} 0%, ${primaryEnd} 100%)`;
            }
        });
    }

    // Gradient Preview Update
    function updateGradientPreview() {
        const primaryStart = document.getElementById('gradient-primary-start')?.value || '#667eea';
        const primaryEnd = document.getElementById('gradient-primary-end')?.value || '#764ba2';
        const secondaryStart = document.getElementById('gradient-secondary-start')?.value || '#f093fb';
        const secondaryEnd = document.getElementById('gradient-secondary-end')?.value || '#f5576c';
        const direction = document.getElementById('gradient-direction')?.value || '135deg';

        const primaryPreview = document.getElementById('primaryGradientPreview');
        const secondaryPreview = document.getElementById('secondaryGradientPreview');

        if (primaryPreview) {
            primaryPreview.style.background = `linear-gradient(${direction}, ${primaryStart} 0%, ${primaryEnd} 100%)`;
        }
        if (secondaryPreview) {
            secondaryPreview.style.background = `linear-gradient(${direction}, ${secondaryStart} 0%, ${secondaryEnd} 100%)`;

        // Also update button preview when gradient changes
        updateButtonPreview();
        }
    }

    // Accordion Toggle
    function toggleAccordion(header) {
        const body = header.nextElementSibling;
        const icon = header.querySelector('i.fa-chevron-down, i.fa-chevron-up');

        // Close all other accordions
        document.querySelectorAll('.accordion-body').forEach(b => {
            if (b !== body) {
                b.classList.remove('active');
            }
        });

        document.querySelectorAll('.accordion-header i.fa-chevron-up').forEach(i => {
            if (i !== icon) {
                i.classList.remove('fa-chevron-up');
                i.classList.add('fa-chevron-down');
            }
        });

        // Toggle current accordion
        body.classList.toggle('active');

        if (body.classList.contains('active')) {
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }

    // Auto-save indicator
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
            button.disabled = true;

            // Re-enable after 3 seconds (in case of slow response)
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 3000);
        });
    });

    // Initialize tooltips if Bootstrap tooltips are available
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Smooth scroll to top on tab change
    document.querySelectorAll('.nav-link').forEach(tab => {
        tab.addEventListener('click', function() {
            setTimeout(() => {
                const mainContent = document.querySelector('.admin-content');
                if (mainContent) {
                    mainContent.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }, 100);
        });
    });

    // Color input sync
    document.querySelectorAll('input[type="color"]').forEach(colorInput => {
        colorInput.addEventListener('change', function() {
            const textInput = this.parentElement.querySelector('input[type="text"]');
            if (textInput) {
                textInput.value = this.value;
            }
        });
    });

    // Success message auto-hide
    (function() {
        const appearanceAlerts = document.querySelectorAll('.tabs-container ~ .alert, .page-header ~ .alert');
        appearanceAlerts.forEach(alertEl => {
            setTimeout(() => {
                alertEl.style.opacity = '0';
                alertEl.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    alertEl.style.display = 'none';
                }, 500);
            }, 5000);
        });
    })();

    // Media Browser Functionality
    let currentMediaInputId = null;
    let currentMediaPreviewId = null;
    let mediaData = [];

    function openMediaBrowser(inputId, previewId) {
        currentMediaInputId = inputId;
        currentMediaPreviewId = previewId;

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('mediaBrowserModal'));
        modal.show();

        // Load media if not already loaded
        loadMediaLibrary();
    }

    function loadMediaLibrary() {
        const container = document.getElementById('mediaGridContainer');
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-2x text-muted"></i>
                <p class="mt-2 text-muted">Loading media library...</p>
            </div>
        `;

        fetch('/admin/media-library/json')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.media) {
                    mediaData = data.media;
                    renderMediaGrid(mediaData);
                } else {
                    container.innerHTML = '<div class="alert alert-warning">No images found in media library.</div>';
                }
            })
            .catch(error => {
                console.error('Error loading media:', error);
                container.innerHTML = '<div class="alert alert-danger">Failed to load media library.</div>';
            });
    }

    function renderMediaGrid(images) {
        const container = document.getElementById('mediaGridContainer');

        if (!images || images.length === 0) {
            container.innerHTML = '<div class="alert alert-info">No images found.</div>';
            return;
        }

        let html = '<div class="row g-3">';
        images.forEach(img => {
            html += `
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="media-item" onclick="selectMediaItem('${img.path}')" style="cursor: pointer; border: 2px solid transparent; border-radius: 8px; padding: 8px; transition: all 0.2s;">
                        <img src="/${img.path}" alt="${img.name}"
                             style="width: 100%; height: 80px; object-fit: cover; border-radius: 6px;"
                             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%2280%22%3E%3Crect width=%22100%22 height=%2280%22 fill=%22%23f0f0f0%22/%3E%3C/svg%3E'">
                        <p class="small text-muted text-truncate mt-1 mb-0" title="${img.name}">${img.name}</p>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        container.innerHTML = html;

        // Add hover effect
        document.querySelectorAll('.media-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                item.style.borderColor = 'var(--primary-color)';
                item.style.background = '#f8f9fa';
            });
            item.addEventListener('mouseleave', () => {
                item.style.borderColor = 'transparent';
                item.style.background = 'transparent';
            });
        });
    }

    function selectMediaItem(path) {
        if (currentMediaInputId) {
            document.getElementById(currentMediaInputId).value = path;
        }
        if (currentMediaPreviewId) {
            document.getElementById(currentMediaPreviewId).src = '/' + path;
        }

        // Close modal
        const modalEl = document.getElementById('mediaBrowserModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }
    }

    // Media search functionality
    document.getElementById('mediaSearchInput')?.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const filteredMedia = mediaData.filter(img =>
            img.name.toLowerCase().includes(searchTerm) ||
            img.path.toLowerCase().includes(searchTerm)
        );
        renderMediaGrid(filteredMedia);
    });

    // Hero Preview Live Update
    document.querySelector('input[name="hero_heading"]')?.addEventListener('input', function() {
        const preview = document.getElementById('previewHeading');
        if (preview) preview.textContent = this.value;
    });

    document.querySelector('textarea[name="hero_subheading"]')?.addEventListener('input', function() {
        const preview = document.getElementById('previewSubheading');
        if (preview) preview.textContent = this.value;
    });

    document.querySelector('input[name="hero_badge_text"]')?.addEventListener('input', function() {
        const preview = document.getElementById('previewBadge');
        if (preview) preview.textContent = this.value;
    });

    document.querySelector('select[name="hero_overlay_opacity"]')?.addEventListener('change', function() {
        const heroBox = document.querySelector('.hero-preview-box');
        if (heroBox) {
            const opacity = this.value;
            heroBox.style.background = `linear-gradient(rgba(0,0,0,${opacity}), rgba(0,0,0,${opacity})), url('/assets/img/hero_bg.jpg')`;
            heroBox.style.backgroundSize = 'cover';
            heroBox.style.backgroundPosition = 'center';
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/admin/appearance.blade.php ENDPATH**/ ?>