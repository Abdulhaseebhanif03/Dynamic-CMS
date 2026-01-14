
<?php
    $seoGlobal = $seo['global'] ?? [];
    $seoRobots = $seo['robots'] ?? [];
    $seoVerification = $seo['verification'] ?? [];
    $seoAnalytics = $seo['analytics'] ?? [];

    // Page-specific or global meta
    $pageTitle = $page_title ?? ($page_meta['title'] ?? 'Home');
    $titleSuffix = $seoGlobal['title_suffix'] ?? '';
    $fullTitle = $titleSuffix ? "{$pageTitle} {$titleSuffix}" : $pageTitle;

    $metaDescription = $page_meta['description'] ?? ($seoGlobal['meta_description'] ?? '');
    $metaKeywords = $page_meta['keywords'] ?? ($seoGlobal['meta_keywords'] ?? '');
    $ogImage = $page_meta['og_image'] ?? ($seoGlobal['og_image'] ?? '');

    // Robots
    $robotsIndex = ($seoRobots['index'] ?? true) ? 'index' : 'noindex';
    $robotsFollow = ($seoRobots['follow'] ?? true) ? 'follow' : 'nofollow';
?>


<?php if($metaDescription): ?>
<meta name="description" content="<?php echo e($metaDescription); ?>">
<?php endif; ?>

<?php if($metaKeywords): ?>
<meta name="keywords" content="<?php echo e($metaKeywords); ?>">
<?php endif; ?>


<meta name="robots" content="<?php echo e($robotsIndex); ?>, <?php echo e($robotsFollow); ?>">


<meta property="og:title" content="<?php echo e($fullTitle); ?>">
<?php if($metaDescription): ?>
<meta property="og:description" content="<?php echo e($metaDescription); ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo e(url()->current()); ?>">
<?php if($ogImage): ?>
<meta property="og:image" content="<?php echo e($ogImage); ?>">
<?php endif; ?>


<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($fullTitle); ?>">
<?php if($metaDescription): ?>
<meta name="twitter:description" content="<?php echo e($metaDescription); ?>">
<?php endif; ?>
<?php if($ogImage): ?>
<meta name="twitter:image" content="<?php echo e($ogImage); ?>">
<?php endif; ?>


<?php if(!empty($seoVerification['google'])): ?>
<meta name="google-site-verification" content="<?php echo e($seoVerification['google']); ?>">
<?php endif; ?>

<?php if(!empty($seoVerification['bing'])): ?>
<meta name="msvalidate.01" content="<?php echo e($seoVerification['bing']); ?>">
<?php endif; ?>


<?php if(!empty($seoAnalytics['google_analytics'])): ?>
<?php
    $gaId = $seoAnalytics['google_analytics'];
    $isGA4 = str_starts_with($gaId, 'G-');
?>
<?php if($isGA4): ?>
<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e($gaId); ?>"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo e($gaId); ?>');
</script>
<?php else: ?>
<!-- Universal Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e($gaId); ?>"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo e($gaId); ?>');
</script>
<?php endif; ?>
<?php endif; ?>


<?php if(!empty($seoAnalytics['facebook_pixel'])): ?>
<!-- Facebook Pixel -->
<script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '<?php echo e($seoAnalytics['facebook_pixel']); ?>');
    fbq('track', 'PageView');
</script>
<noscript>
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?php echo e($seoAnalytics['facebook_pixel']); ?>&ev=PageView&noscript=1"/>
</noscript>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/global-asset/global-seo.blade.php ENDPATH**/ ?>