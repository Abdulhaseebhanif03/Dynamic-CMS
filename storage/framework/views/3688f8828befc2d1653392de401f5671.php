<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="EduCVE">

    <?php
        $seoGlobal = $seo['global'] ?? [];
        $pageTitle = $page_title ?? ($page_meta['title'] ?? 'Department');
        $titleSuffix = $seoGlobal['title_suffix'] ?? '';
        $fullTitle = $titleSuffix ? "{$pageTitle} {$titleSuffix}" : $pageTitle;
    ?>
    <title><?php echo e($fullTitle); ?></title>

    <link rel="icon" href="<?php echo e(asset('assets/img/favicon.png')); ?>">

    
    <?php echo $__env->make('partials.global-asset.global-seo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/fontawesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/slick.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/odometer.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/animate.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/jquery-ui.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">

    
    <?php echo $__env->make('partials.global-style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <?php if(isset($theme['css']) && file_exists(public_path('assets/css/themes/' . $theme['css']))): ?>
        <link rel="stylesheet" href="<?php echo e(asset('assets/css/themes/' . $theme['css'])); ?>">
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="td_theme_2 theme-<?php echo e($theme['slug'] ?? 'default'); ?> department-page">

    
    <?php
        $headerVersion = $theme['header_version'] ?? 'header-v1';
        $headerPartial = 'partials.headers.' . $headerVersion;

        $headerData = [
            'logos' => $logos ?? [],
            'header' => $header ?? [],
            'fonts' => $fonts ?? [],
            'colors' => $colors ?? []
        ];
    ?>
    <?php if(view()->exists($headerPartial)): ?>
        <?php echo $__env->make($headerPartial, $headerData, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    <!-- Preloader -->
    <div class="td_preloader">
        <div class="td_preloader_in">
            <span></span>
            <span></span>
        </div>
    </div>

    
    <main class="department-content">

        
        <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $hero ?? [])): ?>
            <?php echo $__env->make('partials.department.hero', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $featured_programs ?? [])): ?>
            <?php echo $__env->make('partials.department.featured-section', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $about ?? [])): ?>
            <?php echo $__env->make('partials.department.about-section', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $stats ?? [])): ?>
            <?php echo $__env->make('partials.department.stats', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $features ?? [])): ?>
            <?php echo $__env->make('partials.department.unlock', ['unlock' => $features ?? []], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        
        <?php if(!empty($ranking)): ?>
        <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $ranking ?? [])): ?>
            <?php echo $__env->make('partials.department.ranking', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php endif; ?>

    </main>

    
    <?php
        $footerVersion = $theme['footer_version'] ?? 'footer-v1';
        $footerPartial = 'partials.footers.' . $footerVersion;

        $footerData = [
            'logos' => $logos ?? [],
            'footer' => $footer ?? [],
            'fonts' => $fonts ?? [],
            'colors' => $colors ?? [],
            'text' => $text ?? []
        ];
    ?>
    <?php if(view()->exists($footerPartial)): ?>
        <?php echo $__env->make($footerPartial, $footerData, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    <div class="td_scrollup">
        <i class="fa-solid fa-arrow-up"></i>
    </div>

    
    <script src="<?php echo e(asset('assets/js/jquery-3.7.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery-ui.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/wow.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.slick.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/odometer.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/pages/departments/show.blade.php ENDPATH**/ ?>