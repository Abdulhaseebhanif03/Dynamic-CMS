<?php
  $section = isset($testimonial['data']) && is_array($testimonial['data']) ? $testimonial['data'] : ($testimonial ?? null);
?>

<?php if($section): ?>
<section class="<?php echo e($section['section_classes']); ?>">

  
  <?php $__currentLoopData = $section['shapes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shape): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="<?php echo e($shape['class']); ?> position-absolute">
      <img src="<?php echo e(asset($shape['src'])); ?>" alt="">
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  <div class="td_height_112 td_height_lg_75"></div>

  <div class="container">

    
    <div class="td_section_heading td_style_1 text-center wow fadeInUp"
         data-wow-duration="1s"
         data-wow-delay="0.2s">

      <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
        <i></i>
        <?php echo e($section['subtitle']); ?>

        <i></i>
      </p>

      <h2 class="td_section_title td_fs_48 mb-0">
        <?php echo $section['title']; ?>

      </h2>

      <p class="td_section_subtitle td_fs_18 mb-0">
        <?php echo $section['description']; ?>

      </p>
    </div>

    <div class="td_height_50 td_height_lg_50"></div>

    
    <div class="td_slider td_style_1 td_slider_gap_24 td_remove_overflow wow fadeInUp"
         data-wow-duration="1s"
         data-wow-delay="0.3s">

      <div class="td_slider_container"
           data-autoplay="<?php echo e($section['slider']['autoplay']); ?>"
           data-loop="<?php echo e($section['slider']['loop']); ?>"
           data-speed="<?php echo e($section['slider']['speed']); ?>"
           data-center="0"
           data-variable-width="0"
           data-slides-per-view="responsive"
           data-xs-slides="<?php echo e($section['slider']['slides']['xs']); ?>"
           data-sm-slides="<?php echo e($section['slider']['slides']['sm']); ?>"
           data-md-slides="<?php echo e($section['slider']['slides']['md']); ?>"
           data-lg-slides="<?php echo e($section['slider']['slides']['lg']); ?>"
           data-add-slides="<?php echo e($section['slider']['slides']['add']); ?>">

        <div class="td_slider_wrapper">

          <?php $__currentLoopData = $section['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="td_slide">
              <div class="td_testimonial td_style_1 td_type_1 td_white_bg td_radius_5">

                
                <span class="td_quote_icon td_accent_color">
                  <?php if ($__env->exists('svg.home-v2.testimonial.quote')) echo $__env->make('svg.home-v2.testimonial.quote', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </span>

                <div class="td_testimonial_meta td_mb_24">
                  <img src="<?php echo e(asset($item['avatar'])); ?>" alt="">
                  <div class="td_testimonial_meta_right">
                    <h3 class="td_fs_24 td_semibold td_mb_2">
                      <?php echo e($item['name']); ?>

                    </h3>
                    <p class="td_fs_14 mb-0 td_heading_color td_opacity_7">
                      <?php echo e($item['designation']); ?>

                    </p>
                  </div>
                </div>

                <blockquote class="td_testimonial_text td_fs_20 td_medium td_heading_color td_mb_24 td_opacity_9">
                  <?php echo e($item['text']); ?>

                </blockquote>

                
                <div class="td_rating" data-rating="<?php echo e($item['rating']); ?>">
                  <?php for($i = 1; $i <= 5; $i++): ?>
                    <i class="fa-regular fa-star"></i>
                  <?php endfor; ?>
                  <div class="td_rating_percentage">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                      <i class="fa-solid fa-star fa-fw"></i>
                    <?php endfor; ?>
                  </div>
                </div>

              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>
      </div>

      <div class="td_height_50 td_height_lg_40"></div>
      <div class="td_pagination td_style_1"></div>
    </div>

  </div>

  <div class="td_height_120 td_height_lg_80"></div>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/testimonial.blade.php ENDPATH**/ ?>