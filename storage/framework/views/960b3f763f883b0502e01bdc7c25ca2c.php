<?php
    // Handle both wrapped and unwrapped data structures
    $about = isset($about['data']) && is_array($about['data']) ? $about['data'] : $about;

    // Ensure nested objects are properly structured (prevent [object Object] string errors)
    if (!is_array($about['images'] ?? null)) {
        $about['images'] = [
            'main_1' => 'assets/img/home_3/about_img_1.jpg',
            'main_2' => 'assets/img/home_3/about_img_2.jpg'
        ];
    }
    if (!is_array($about['animations']['img_1'] ?? null)) {
        $about['animations']['img_1'] = ['duration' => '1s', 'delay' => '0.2s'];
    }
    if (!is_array($about['animations']['img_2'] ?? null)) {
        $about['animations']['img_2'] = ['duration' => '1s', 'delay' => '0.3s'];
    }
?>

<section class="td_shape_section_9">

  <div class="td_shape_position_1 position-absolute">
    <img src="<?php echo e(asset($about['shapes']['shape_1'])); ?>" alt="">
  </div>
  <div class="td_shape_position_2 position-absolute">
    <img src="<?php echo e(asset($about['shapes']['shape_2'])); ?>" alt="">
  </div>

  <div class="td_height_<?php echo e($about['spacing']['top']); ?> td_height_lg_<?php echo e($about['spacing']['top_lg']); ?>"></div>

  <div class="container">
    <div class="row td_gap_y_40 align-items-center">

      
      <div class="col-lg-6">
        <div class="td_image_box td_style_3">

          <div class="td_image_box_img_1 wow fadeInLeft"
               data-wow-duration="<?php echo e($about['animations']['img_1']['duration']); ?>"
               data-wow-delay="<?php echo e($about['animations']['img_1']['delay']); ?>">
            <img src="<?php echo e(asset($about['images']['main_1'])); ?>" class="td_radius_10" alt="">
          </div>

          <div class="td_image_box_img_2 wow fadeInRight"
               data-wow-duration="<?php echo e($about['animations']['img_2']['duration']); ?>"
               data-wow-delay="<?php echo e($about['animations']['img_2']['delay']); ?>">
            <img src="<?php echo e(asset($about['images']['main_2'])); ?>" class="td_radius_10" alt="">
          </div>

          <div class="td_review_box td_heading_bg text-center td_center wow fadeInUp"
               data-wow-duration="<?php echo e($about['animations']['review']['duration']); ?>"
               data-wow-delay="<?php echo e($about['animations']['review']['delay']); ?>">
            <div class="td_review_box_in">
              <img src="<?php echo e(asset($about['review']['image'])); ?>" alt="">
              <h3 class="td_fs_32 td_medium td_white_color"><?php echo e($about['review']['count']); ?></h3>
              <p class="mb-0 td_light td_opacity_7 td_white_color"><?php echo e($about['review']['label']); ?></p>
            </div>
          </div>

          <div class="td_sign_box wow fadeInDown"
               data-wow-duration="<?php echo e($about['animations']['sign']['duration']); ?>"
               data-wow-delay="<?php echo e($about['animations']['sign']['delay']); ?>">

            <div class="td_sign_box_in">
              <img src="<?php echo e(asset($about['signature']['image'])); ?>" alt="">
              <h3 class="td_fs_20 td_semibold mb-0"><?php echo e($about['signature']['name']); ?></h3>
              <p class="mb-0 td_heading_color td_opacity_6"><?php echo e($about['signature']['designation']); ?></p>
            </div>

            
            <?php echo $__env->make('svg.home-v3.about.sign-box-bg', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="td_award_box_icon td_center">
              <img src="<?php echo e(asset($about['signature']['award_icon'])); ?>" alt="">
            </div>
          </div>

        </div>
      </div>

      
      <div class="col-lg-6 wow fadeInRight"
           data-wow-duration="<?php echo e($about['animations']['content']['duration']); ?>"
           data-wow-delay="<?php echo e($about['animations']['content']['delay']); ?>">

        <div class="td_section_heading td_style_1 td_mb_40">
          <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
            <?php echo e($about['heading']['subtitle']); ?>

          </p>
          <h2 class="td_section_title td_fs_48 td_mb_20">
            <?php echo e($about['heading']['title']); ?>

          </h2>
          <p class="td_section_subtitle td_fs_18 mb-0">
            <?php echo e($about['heading']['description']); ?>

          </p>
        </div>

        <div class="td_mb_40 position-relative">
          <?php $__currentLoopData = $about['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="td_iconbox td_style_5">
              <div class="td_iconbox_icon">
                <div class="td_iconbox_icon_in td_center">
                  <img src="<?php echo e(asset($feature['icon'])); ?>" alt="">
                </div>
              </div>
              <div class="td_iconbox_right">
                <h3 class="td_iconbox_title td_fs_32 td_mb_4"><?php echo e($feature['title']); ?></h3>
                <p class="td_iconbox_subtitle mb-0 td_heading_color td_fs_18 td_opacity_7">
                  <?php echo e($feature['description']); ?>

                </p>
              </div>
            </div>

            <?php if(!$loop->last): ?>
              <div class="td_height_30 td_height_lg_30"></div>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <a href="<?php echo e($about['button']['url']); ?>"
           class="td_btn td_style_1 td_radius_30 td_medium td_with_shadow">
          <span class="td_btn_in td_white_color td_accent_bg">
            <span><?php echo e($about['button']['label']); ?></span>
            <?php echo $__env->make('svg.home-v3.about.button-arrow', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </span>
        </a>

      </div>

    </div>
  </div>

  <div class="td_height_<?php echo e($about['spacing']['bottom']); ?> td_height_lg_<?php echo e($about['spacing']['bottom_lg']); ?>"></div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/about.blade.php ENDPATH**/ ?>