<?php ($about = isset($about['data']) && is_array($about['data']) ? $about['data'] : $about); ?>

<section>
  <div class="td_height_<?php echo e($about['spacing']['top']); ?> td_height_lg_<?php echo e($about['spacing']['top_lg']); ?>"></div>

  <div class="container">
    <div class="row td_gap_y_40">

      
      <div class="col-lg-6">
        <div class="td_image_box td_style_2">

          <div class="td_image_box_img_1 wow fadeInLeft"
               data-wow-duration="<?php echo e($about['animations']['left']['duration']); ?>"
               data-wow-delay="<?php echo e($about['animations']['left']['delay']); ?>">
            <img src="<?php echo e(asset($about['images']['main'])); ?>" alt="">
          </div>

          <div class="td_image_box_img_2 wow fadeInUp"
               data-wow-duration="<?php echo e($about['animations']['right']['duration']); ?>"
               data-wow-delay="<?php echo e($about['animations']['right']['delay']); ?>">
            <img src="<?php echo e(asset($about['images']['secondary'])); ?>"
                 alt=""
                 class="td_image_box_img_2_thumb">

            <?php echo $__env->make('svg.home-v2.about.image-overlay-icon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>

          
          <div class="td_award_box wow fadeInDown"
               data-wow-duration="<?php echo e($about['animations']['award']['duration']); ?>"
               data-wow-delay="<?php echo e($about['animations']['award']['delay']); ?>">

            <div class="td_award_box_icon td_center">
              <img src="<?php echo e(asset($about['award']['icon'])); ?>" alt="">
            </div>

            <div class="td_award_box_in">
              <p class="td_fs_24 td_semibold td_white_color td_center td_accent_bg">
                <?php echo e($about['award']['count']); ?>

              </p>
              <h3 class="td_fs_14 td_semibold mb-0">
                <?php echo e($about['award']['title']); ?>

              </h3>
            </div>
          </div>

          <div class="td_image_box_shape_1"></div>

          
          <div class="td_image_box_shape_2">
            <a href="<?php echo e($about['video']['url']); ?>"
               class="td_player_btn_wrap td_video_open td_medium td_heading_color">
              <span class="td_player_btn td_center">
                <span></span>
              </span>
            </a>
          </div>

          
          <div class="td_image_box_shape_3 td_accent_color">
            <?php echo $__env->make('svg.home-v2.about.image-box-shape-3', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>

        </div>
      </div>

      
      <div class="col-lg-6 wow fadeInRight"
           data-wow-duration="<?php echo e($about['animations']['content']['duration']); ?>"
           data-wow-delay="<?php echo e($about['animations']['content']['delay']); ?>">

        <div class="td_section_heading td_style_1 td_mb_40">
          <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
            <i></i><?php echo e($about['heading']['subtitle']); ?><i></i>
          </p>

          <h2 class="td_section_title td_fs_48 td_mb_24">
            <?php echo e($about['heading']['title']); ?>

          </h2>

          <p class="td_section_subtitle td_fs_18 mb-0">
            <?php echo e($about['heading']['description']); ?>

          </p>
        </div>

        
        <div class="td_mb_40 position-relative">
          <ul class="td_list td_style_2 td_fs_24 td_medium td_heading_color td_mp_0">
            <?php $__currentLoopData = $about['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li>
                <?php echo $__env->make('svg.home-v2.about.check-icon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo e($feature); ?>

              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>

          <div class="td_list_2_shape">
            <?php echo $__env->make('svg.home-v2.about.list-bg-shape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>

        
        <a href="<?php echo e($about['button']['url']); ?>"
           class="td_btn td_style_1 td_radius_30 td_medium td_with_shadow">
          <span class="td_btn_in td_white_color td_accent_bg">
            <span><?php echo e($about['button']['label']); ?></span>
            <?php echo $__env->make('svg.home-v2.about.button-arrow', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </span>
        </a>

      </div>

    </div>
  </div>

  <div class="td_height_<?php echo e($about['spacing']['bottom']); ?> td_height_lg_<?php echo e($about['spacing']['bottom_lg']); ?>"></div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/about.blade.php ENDPATH**/ ?>