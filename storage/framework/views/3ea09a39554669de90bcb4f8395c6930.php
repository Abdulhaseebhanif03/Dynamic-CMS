<?php
    $fontsData = $fonts ?? [];
    $default = $fontsData['default'] ?? [];
    $themes = $fontsData['themes'] ?? [];
    $fallback = $fontsData['fallback'] ?? 'sans-serif';
    $weights = $fontsData['weights'] ?? [];
    $sizes = $fontsData['sizes'] ?? [];
    $lineHeights = $fontsData['line_heights'] ?? [];
?>

<style>
    :root {
        /* Font Families */
        --body-font: "<?php echo e($default['primary'] ?? 'inherit'); ?>", <?php echo e($fallback); ?>;
        --heading-font: "<?php echo e($default['secondary'] ?? 'inherit'); ?>", <?php echo e($fallback); ?>;

        /* Font Weights */
        --font-normal: <?php echo e($weights['normal'] ?? 400); ?>;
        --font-medium: <?php echo e($weights['medium'] ?? 500); ?>;
        --font-semibold: <?php echo e($weights['semibold'] ?? 600); ?>;
        --font-bold: <?php echo e($weights['bold'] ?? 700); ?>;

        /* Font Sizes */
        --text-xs: <?php echo e($sizes['xs'] ?? '12px'); ?>;
        --text-sm: <?php echo e($sizes['sm'] ?? '13px'); ?>;
        --text-base: <?php echo e($sizes['base'] ?? '14px'); ?>;
        --text-md: <?php echo e($sizes['md'] ?? '15px'); ?>;
        --text-lg: <?php echo e($sizes['lg'] ?? '16px'); ?>;
        --text-xl: <?php echo e($sizes['xl'] ?? '18px'); ?>;
        --text-2xl: <?php echo e($sizes['2xl'] ?? '20px'); ?>;
        --text-3xl: <?php echo e($sizes['3xl'] ?? '24px'); ?>;
        --text-4xl: <?php echo e($sizes['4xl'] ?? '28px'); ?>;
        --text-5xl: <?php echo e($sizes['5xl'] ?? '32px'); ?>;
        --text-6xl: <?php echo e($sizes['6xl'] ?? '36px'); ?>;
        --text-7xl: <?php echo e($sizes['7xl'] ?? '40px'); ?>;
        --text-8xl: <?php echo e($sizes['8xl'] ?? '48px'); ?>;
        --text-9xl: <?php echo e($sizes['9xl'] ?? '64px'); ?>;
        --text-display: <?php echo e($sizes['display'] ?? '120px'); ?>;

        /* Line Heights */
        --leading-tight: <?php echo e($lineHeights['tight'] ?? 1); ?>;
        --leading-snug: <?php echo e($lineHeights['snug'] ?? 1.2); ?>;
        --leading-normal: <?php echo e($lineHeights['normal'] ?? 1.3); ?>;
        --leading-relaxed: <?php echo e($lineHeights['relaxed'] ?? 1.4); ?>;
        --leading-loose: <?php echo e($lineHeights['loose'] ?? 1.5); ?>;
        --leading-prose: <?php echo e($lineHeights['prose'] ?? 1.7); ?>;
        --leading-spacious: <?php echo e($lineHeights['spacious'] ?? 1.8); ?>;
        --leading-extra: <?php echo e($lineHeights['extra'] ?? 1.9); ?>;
    }

    <?php $__currentLoopData = $themes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $themeClass => $themeFonts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        html.<?php echo e($themeClass); ?> {
            <?php if(isset($themeFonts['primary'])): ?>
                --body-font: "<?php echo e($themeFonts['primary']); ?>", <?php echo e($fallback); ?>;
            <?php endif; ?>

            <?php if(isset($themeFonts['secondary'])): ?>
                --heading-font: "<?php echo e($themeFonts['secondary']); ?>", <?php echo e($fallback); ?>;
            <?php endif; ?>
        }
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</style>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/global-asset/global-fonts.blade.php ENDPATH**/ ?>