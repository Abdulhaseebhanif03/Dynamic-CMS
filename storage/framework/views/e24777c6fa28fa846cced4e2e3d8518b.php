<?php ($category = isset($category['data']) && is_array($category['data']) ? $category['data'] : $category); ?>

<section class="td_gray_bg_5">

  <div class="td_height_<?php echo e($category['spacing']['top']); ?> td_height_lg_<?php echo e($category['spacing']['top_lg']); ?>"></div>

  <div class="container">

    
    <div class="td_section_heading td_style_1 text-center wow fadeInUp"
         data-wow-duration="1s"
         data-wow-delay="0.2s">

      <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
        <?php echo e($category['heading']['subtitle']); ?>

      </p>

      <h2 class="td_section_title td_fs_48 mb-0">
        <?php echo e($category['heading']['title']); ?>

      </h2>
    </div>

    <div class="td_height_<?php echo e($category['spacing']['between']); ?> td_height_lg_<?php echo e($category['spacing']['between_lg']); ?>"></div>

    
    <div class="row td_gap_y_24">

      <?php $__currentLoopData = $category['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-xxl-3 col-lg-4 col-md-6 wow fadeInUp"
             data-wow-duration="1s"
             data-wow-delay="<?php echo e($item['delay']); ?>s">

          <a href="<?php echo e($item['url']); ?>"
             class="td_iconbox td_style_3 td_fs_18 td_semibold td_radius_10 td_white_bg td_heading_color">

            <span class="td_iconbox_icon">
              <img src="<?php echo e(asset($item['icon'])); ?>" alt="">
            </span>

            <span class="td_iconbox_title">
              <?php echo e($item['title']); ?>

            </span>

          </a>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
  </div>

  <div class="td_height_<?php echo e($category['spacing']['bottom']); ?> td_height_lg_<?php echo e($category['spacing']['bottom_lg']); ?>"></div>

</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/category.blade.php ENDPATH**/ ?>