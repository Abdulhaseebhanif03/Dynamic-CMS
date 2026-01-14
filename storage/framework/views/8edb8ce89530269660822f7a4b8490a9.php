<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
  <!-- Meta Tags -->
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="ThemeDox">

  <?php
      $seoGlobal = $seo['global'] ?? [];
      $pageTitle = $page_title ?? ($page_meta['title'] ?? 'Home');
      $titleSuffix = $seoGlobal['title_suffix'] ?? '';
      $fullTitle = $titleSuffix ? "{$pageTitle} {$titleSuffix}" : $pageTitle;
  ?>

  <!-- Favicon -->
  <link rel="icon" href="<?php echo e(asset('assets/img/favicon.png')); ?>">

  <!-- Site Title -->
  <title><?php echo e($fullTitle); ?></title>

  
  <?php echo $__env->make('partials.global-asset.global-seo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <!-- CSS -->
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
</head>

<body class="td_theme_2 theme-<?php echo e($theme['slug'] ?? 'default'); ?>">

  
  <?php
      $headerVersion = $theme['header_version'] ?? 'header-v3';
      $headerPartial = 'partials.headers.' . $headerVersion;
  ?>
  <?php echo $__env->make($headerPartial, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  
  <div class="td_preloader">
    <div class="td_preloader_in">
      <span></span>
      <span></span>
    </div>
  </div>

  

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $hero ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.hero', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $rate ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.rate', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $about ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.about', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $category ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.category', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $courses ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.courses', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $certificate ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.certificate', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $testimonial ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.testimonial', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $feature ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.feature', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $funfact ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.funfact', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $pricing ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.pricing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $expert_instructor ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.expert-instructor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $instructor ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.Instructor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $app ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  <?php if (\Illuminate\Support\Facades\Blade::check('sectionVisible', $blog ?? [])): ?>
    <?php echo $__env->make('partials.sections.home-v3.blog', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>

  
  <?php
      $footerVersion = $theme['footer_version'] ?? 'footer-v3';
      $footerPartial = 'partials.footers.' . $footerVersion;
  ?>
  <?php echo $__env->make($footerPartial, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  
  <div class="td_scrollup">
    <i class="fa-solid fa-arrow-up"></i>
  </div>

  
  <script src="<?php echo e(asset('assets/js/jquery-3.7.1.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/jquery.slick.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/odometer.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/gsap.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/jquery-ui.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/wow.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/pages/homes/v3.blade.php ENDPATH**/ ?>