<?php
  $section = isset($rate['data']) && is_array($rate['data']) ? $rate['data'] : ($rate ?? null);
?>

<?php if($section): ?>
<section class="<?php echo e($section['section_classes']); ?> wow fadeInUp"
         data-wow-duration="1s"
         data-wow-delay="0.2s">

  
  <div class="td_rate_heading td_fs_20 td_semibold td_white_color">
    <?php echo e($section['heading']); ?>


    <div class="td_rating_wrap">
      <div class="td_rating" data-rating="<?php echo e($section['rating']['value']); ?>">

        
        <?php for($i = 1; $i <= $section['rating']['max']; $i++): ?>
          <i class="fa-regular fa-star"></i>
        <?php endfor; ?>

        
        <div class="td_rating_percentage">
          <?php for($i = 1; $i <= $section['rating']['value']; $i++): ?>
            <i class="fa-solid fa-star fa-fw"></i>
          <?php endfor; ?>
        </div>

      </div>
    </div>
  </div>

  
  <div class="td_rate_feature_list_wrap">
    <div class="td_moving_box_wrap">
      <div class="td_moving_box_in">

        
        <div class="td_moving_box">
          <ul class="td_rate_feature_list td_mp_0">
            <?php $__currentLoopData = $section['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li>
                <div class="td_rate_feature_icon td_center td_white_bg">
                  <img src="<?php echo e(asset($feature['icon'])); ?>" alt="">
                </div>
                <div class="td_rate_feature_right">
                  <h3 class="td_fs_24 td_semibold td_white_color td_mb_4">
                    <?php echo e($feature['title']); ?>

                  </h3>
                  <p class="mb-0 td_white_color td_opacity_7">
                    <?php echo e($feature['description']); ?>

                  </p>
                </div>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>

        
        <div class="td_moving_box">
          <ul class="td_rate_feature_list td_mp_0">
            <?php $__currentLoopData = $section['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li>
                <div class="td_rate_feature_icon td_center td_white_bg">
                  <img src="<?php echo e(asset($feature['icon'])); ?>" alt="">
                </div>
                <div class="td_rate_feature_right">
                  <h3 class="td_fs_24 td_semibold td_white_color td_mb_4">
                    <?php echo e($feature['title']); ?>

                  </h3>
                  <p class="mb-0 td_white_color td_opacity_7">
                    <?php echo e($feature['description']); ?>

                  </p>
                </div>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>

      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/rate.blade.php ENDPATH**/ ?>