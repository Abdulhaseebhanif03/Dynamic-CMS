<?php if(!empty($hero)): ?>
<section
  class="td_page_heading td_center td_bg_filed td_heading_bg text-left td_hobble"
  data-src="<?php echo e(asset($hero['bg'] ?? 'assets/img/others/page_heading_bg.jpg')); ?>"
>
  <div class="container">
    <div class="td_page_heading_in">
      <h1 class="td_heading_color td_fs_48 td_mb_10">
        <?php echo $hero['title'] ?? ''; ?>

      </h1>

      <p class="td_fs_18 td_opacity_8 td_heading_color">
        <?php echo e($hero['text'] ?? ''); ?>

      </p>
    </div>
  </div>

  <div class="td_page_heading_shape_1 position-absolute td_hover_layer_3"></div>
  <div class="td_page_heading_shape_2 position-absolute td_hover_layer_5"></div>

  <?php if(!empty($hero['shapes'])): ?>
  <div class="td_page_heading_shape_3 position-absolute">
    <img src="<?php echo e(asset($hero['shapes']['shape_3'] ?? '')); ?>" alt="">
  </div>
  <div class="td_page_heading_shape_4 position-absolute">
    <img src="<?php echo e(asset($hero['shapes']['shape_4'] ?? '')); ?>" alt="">
  </div>
  <div class="td_page_heading_shape_5 position-absolute">
    <img src="<?php echo e(asset($hero['shapes']['shape_5'] ?? '')); ?>" alt="">
  </div>
  <?php endif; ?>

  <div class="td_page_heading_shape_6 position-absolute td_hover_layer_3"></div>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/department/hero.blade.php ENDPATH**/ ?>