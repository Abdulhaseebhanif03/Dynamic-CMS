<?php ($rate = isset($rate['data']) && is_array($rate['data']) ? $rate['data'] : $rate); ?>

<section class="td_heading_bg td_rate_section td_type_1">

  
  <div class="td_rate_heading td_fs_20 td_semibold td_white_color">
    <?php echo e($rate['heading']); ?>


    <div class="td_rating_wrap">
      <div class="td_rating" data-rating="<?php echo e($rate['rating']); ?>">
        <?php for($i = 0; $i < 5; $i++): ?>
          <i class="fa-regular fa-star"></i>
        <?php endfor; ?>

        <div class="td_rating_percentage">
          <?php for($i = 0; $i < 5; $i++): ?>
            <i class="fa-solid fa-star fa-fw"></i>
          <?php endfor; ?>
        </div>
      </div>
    </div>
  </div>

  
  <div class="td_rate_feature_list_wrap">
    <div class="td_moving_box_wrap">
      <div class="td_moving_box_in">

        <?php $__currentLoopData = $rate['lists']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="td_moving_box">
            <ul class="td_rate_feature_list td_mp_0">
              <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                  <div class="td_rate_feature_icon td_center td_white_bg">
                    <img src="<?php echo e(asset($item['icon'])); ?>" alt="">
                  </div>
                  <div class="td_rate_feature_right">
                    <h3 class="td_fs_24 td_semibold td_white_color td_mb_4">
                      <?php echo e($item['title']); ?>

                    </h3>
                    <p class="mb-0 td_white_color td_opacity_7">
                      <?php echo e($item['text']); ?>

                    </p>
                  </div>
                </li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>
    </div>
  </div>

</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/rate.blade.php ENDPATH**/ ?>