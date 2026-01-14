<?php ($funfact = isset($funfact['data']) && is_array($funfact['data']) ? $funfact['data'] : $funfact); ?>

<section>
  <div class="td_accent_bg">

    <div class="td_height_<?php echo e($funfact['spacing']['top']); ?>

                td_height_lg_<?php echo e($funfact['spacing']['top_lg']); ?>"></div>

    <div class="container">
      <div class="td_funfact_1_wrap">

        <?php $__currentLoopData = $funfact['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="td_funfact td_style_1">

            <div class="td_funfact_in">
              <div class="td_funfact_icon">
                <img src="<?php echo e(asset($item['icon'])); ?>" alt="">
              </div>

              <div class="td_funfact_right">
                <h3 class="td_fs_36 td_white_color mb-0">
                  <span class="odometer"
                        data-count-to="<?php echo e($item['count']); ?>"></span>+
                </h3>
                <p class="mb-0 td_white_color td_opacity_7">
                  <?php echo e($item['label']); ?>

                </p>
              </div>
            </div>

            
            <?php echo $__env->make('svg.home-v3.funfact.border', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>
    </div>

    <div class="td_height_<?php echo e($funfact['spacing']['bottom']); ?>

                td_height_lg_<?php echo e($funfact['spacing']['bottom_lg']); ?>"></div>

  </div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/funfact.blade.php ENDPATH**/ ?>