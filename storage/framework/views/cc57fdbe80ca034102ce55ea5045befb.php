<?php ($section = isset($cta_brands['data']) && is_array($cta_brands['data']) ? $cta_brands['data'] : $cta_brands); ?>

<section class="td_heading_bg td_shape_section_6">

  
  <?php $__currentLoopData = $section['background_shapes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shape): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="<?php echo e($shape); ?> position-absolute"></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  
  <div class="td_half_white_bg">
    <div class="container">
      <div class="row td_gap_y_30">

        <?php $__currentLoopData = $section['cards']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col-lg-6 wow fadeInUp"
               data-wow-duration="1s"
               data-wow-delay="<?php echo e($card['delay']); ?>s">

            <div class="td_card td_style_4 td_accent_bg">

              <div class="td_card_left">
                <h3 class="td_fs_32 td_mb_16 td_white_color">
                  <?php echo $card['title_html']; ?>

                </h3>

                <p class="td_fs_18 td_white_color td_opacity_9 td_mb_30">
                  <?php echo e($card['subtitle']); ?>

                </p>

                <a href="<?php echo e($card['button']['url']); ?>"
                   class="td_btn td_style_1 td_type_3 td_radius_30 td_medium td_with_shadow">
                  <span class="td_btn_in td_white_color td_accent_bg">
                    <span><?php echo e($card['button']['text']); ?></span>
                    <?php echo $__env->make('svg.home-v2.brand.button-arrow', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  </span>
                </a>
              </div>

              <div class="td_card_thumb">
                <img src="<?php echo e(asset($card['image'])); ?>" alt="">
              </div>

              <div class="td_card_1">
                <img src="<?php echo e(asset($section['card_shapes']['shape_1'])); ?>" alt="">
              </div>

              <div class="td_card_2">
                <img src="<?php echo e(asset($section['card_shapes']['shape_2'])); ?>" alt="">
              </div>

            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>
    </div>
  </div>

  
  <div class="container">
    <div class="td_height_<?php echo e($section['spacing']['before_brands']); ?>"></div>

    <h2 class="td_fs_32 td_semibold td_opacity_9 td_mb_50 text-center td_white_color wow fadeInUp"
        data-wow-duration="1s"
        data-wow-delay="<?php echo e($section['brands']['title_delay']); ?>s">
      <?php echo nl2br(e($section['brands']['title'])); ?>

    </h2>

    <div class="td_slider td_style_1 td_slider_gap_24 td_remove_overflow wow fadeInUp"
         data-wow-duration="1s"
         data-wow-delay="<?php echo e($section['brands']['slider_delay']); ?>s">

<div class="td_slider_container"
     data-autoplay="<?php echo e($section['brands']['slider']['autoplay']); ?>"
     data-loop="<?php echo e($section['brands']['slider']['loop']); ?>"
     data-speed="<?php echo e($section['brands']['slider']['speed']); ?>"
     data-center="0"
     data-variable-width="0"
     data-slides-per-view="responsive"
     data-xs-slides="<?php echo e($section['brands']['slider']['xs']); ?>"
     data-sm-slides="<?php echo e($section['brands']['slider']['sm']); ?>"
     data-md-slides="<?php echo e($section['brands']['slider']['md']); ?>"
     data-lg-slides="<?php echo e($section['brands']['slider']['lg']); ?>"
     data-add-slides="<?php echo e($section['brands']['slider']['lg']); ?>">


        <div class="td_slider_wrapper">
          <?php $__currentLoopData = $section['brands']['logos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $logo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="td_slide">
              <div class="td_brand td_style_1">
                <img src="<?php echo e(asset($logo)); ?>" alt="">
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

      </div>
    </div>
  </div>

  <div class="td_height_<?php echo e($section['spacing']['bottom']); ?>"></div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/brand.blade.php ENDPATH**/ ?>