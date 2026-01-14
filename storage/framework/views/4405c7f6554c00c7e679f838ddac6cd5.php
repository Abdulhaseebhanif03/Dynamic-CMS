<?php ($instructor = isset($instructor['data']) && is_array($instructor['data']) ? $instructor['data'] : $instructor); ?>

<section class="td_shape_section_9 td_hobble">

  <?php $__currentLoopData = $instructor['floating_shapes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shape): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="<?php echo e($shape['class']); ?>">
      <img src="<?php echo e(asset($shape['image'])); ?>" alt="">
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  <div class="td_height_<?php echo e($instructor['spacing']['top']); ?>

              td_height_lg_<?php echo e($instructor['spacing']['top_lg']); ?>"></div>

  <div class="container">
    <div class="row td_gap_y_40">

      <div class="col-lg-6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
        <div class="td_image_box td_style_4">

          <div class="td_image_box_img_1">
            <img src="<?php echo e(asset($instructor['image'])); ?>" class="td_radius_10" alt="">
          </div>

          <div class="td_image_box_shape_1 td_accent_color">
            <?php echo $__env->make('svg.home-v3.instructor.shape-1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>

          <div class="td_image_box_shape_2">
            <img src="<?php echo e(asset($instructor['box_shape'])); ?>" alt="">
          </div>

          <div class="td_image_box_shape_3 td_accent_color">
            <?php echo $__env->make('svg.home-v3.instructor.shape-3', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>

          <div class="td_image_box_shape_4 td_accent_color">
            <?php echo $__env->make('svg.home-v3.instructor.shape-4', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>

        </div>
      </div>

      <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s">
        <div class="td_section_heading td_style_1">

          <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
            <?php echo e($instructor['subtitle']); ?>

          </p>

          <h2 class="td_section_title td_fs_48 td_mb_20">
            <?php echo e($instructor['title']); ?>

          </h2>

          <p class="td_section_subtitle td_fs_18 td_mb_36">
            <?php echo e($instructor['description']); ?>

          </p>

          <div class="td_mb_40 td_list_3_wrap">
            <ul class="td_list td_style_3 td_mp_0">
              <?php $__currentLoopData = $instructor['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                  <div class="td_list_icon td_center">
                    <img src="<?php echo e(asset($item['icon'])); ?>" alt="">
                  </div>
                  <div class="td_list_right">
                    <h3 class="td_fs_24 td_semibold td_mb_6"><?php echo e($item['title']); ?></h3>
                    <p class="mb-0 td_heading_color td_opacity_7"><?php echo e($item['text']); ?></p>
                  </div>
                </li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>

            <div class="td_list_3_box td_accent_bg text-center">
              <h2 class="td_fs_64 td_white_color mb-0"><?php echo e($instructor['stat']['count']); ?></h2>
              <p class="mb-0 td_fs_14 td_white_color td_opacity_8"><?php echo e($instructor['stat']['label']); ?></p>
            </div>
          </div>

          <a href="<?php echo e($instructor['cta']['url']); ?>" class="td_btn td_style_1 td_radius_30 td_medium">
            <span class="td_btn_in td_white_color td_accent_bg">
              <span><?php echo e($instructor['cta']['text']); ?></span>
              <?php echo $instructor['cta']['icon']; ?>

            </span>
          </a>

        </div>
      </div>

    </div>
  </div>

  <div class="td_height_<?php echo e($instructor['spacing']['bottom']); ?>

              td_height_lg_<?php echo e($instructor['spacing']['bottom_lg']); ?>"></div>

</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/Instructor.blade.php ENDPATH**/ ?>