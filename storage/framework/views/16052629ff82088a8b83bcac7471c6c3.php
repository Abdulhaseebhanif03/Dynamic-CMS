<?php
  $section = isset($why_choose_us['data']) && is_array($why_choose_us['data']) ? $why_choose_us['data'] : ($why_choose_us ?? null);
?>

<?php if($section): ?>
<section class="<?php echo e($section['section_classes']); ?>">

  
  <?php $__currentLoopData = $section['shapes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shape): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="<?php echo e($shape['class']); ?>">
      <?php if(!empty($shape['src'])): ?>
        <img src="<?php echo e(asset($shape['src'])); ?>" alt="">
      <?php endif; ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  <div class="td_height_112 td_height_lg_75"></div>

  <div class="container">
    <div class="row align-items-center td_gap_y_40">

      
      <div class="col-xl-6">
        <div class="td_image_box td_style_1">

          <img src="<?php echo e(asset($section['image_box']['image'])); ?>"
               alt=""
               class="td_image_box_thumb wow fadeInUp"
               data-wow-duration="1s"
               data-wow-delay="0.2s">

          <div class="td_avatars_wrap td_type_2 wow fadeInLeft"
               data-wow-duration="1s"
               data-wow-delay="0.2s">

            <h3 class="mb-0 td_fs_24 td_semibold">
              <?php echo e($section['image_box']['students']['title']); ?>

            </h3>

            <div class="td_avatars">
              <?php $__currentLoopData = $section['image_box']['students']['avatars']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $avatar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                  <img src="<?php echo e(asset($avatar)); ?>" alt="">
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <div class="td_avatar_end td_fs_18 td_medium td_center">
                <?php echo e($section['image_box']['students']['end_text']); ?>

              </div>
            </div>
          </div>

          <a href="<?php echo e($section['image_box']['video_url']); ?>"
             class="td_player_btn_wrap_3 td_video_open td_center wow fadeInRight"
             data-wow-duration="1s"
             data-wow-delay="0.2s">

            <span class="td_player_btn td_center">
              <span></span>
            </span>
          </a>

        </div>
      </div>

      
      <div class="col-xl-6 wow fadeInRight"
           data-wow-duration="1s"
           data-wow-delay="0.4s">

        <div class="td_section_heading td_style_1">
          <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
            <i></i>
            <?php echo e($section['subtitle']); ?>

            <i></i>
          </p>

          <h2 class="td_section_title td_fs_36 mb-0">
            <?php echo e($section['title']); ?>

          </h2>

          <p class="td_section_subtitle td_fs_18 mb-0">
            <?php echo e($section['description']); ?>

          </p>
        </div>

        <div class="td_height_40 td_height_lg_40"></div>

        
        <ul class="td_list td_style_1 td_mp_0 td_semibold td_heading_color">
          <?php $__currentLoopData = $section['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li>
              <i class="td_list_icon td_center">
                <?php if ($__env->exists('svg.home-v2.why-choose-us.check')) echo $__env->make('svg.home-v2.why-choose-us.check', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </i>
              <?php echo e($feature); ?>

            </li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <div class="td_height_40 td_height_lg_40"></div>

        
        <a href="<?php echo e($section['button']['url']); ?>"
           class="td_btn td_style_1 td_radius_30 td_medium">

          <span class="td_btn_in td_white_color td_accent_bg">
            <span><?php echo e($section['button']['text']); ?></span>
            <?php if ($__env->exists('svg.home-v2.why-choose-us.' . $section['button']['icon'])) echo $__env->make('svg.home-v2.why-choose-us.' . $section['button']['icon'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </span>
        </a>

      </div>
    </div>
  </div>

  <div class="td_height_112 td_height_lg_75"></div>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/why-choose-us.blade.php ENDPATH**/ ?>