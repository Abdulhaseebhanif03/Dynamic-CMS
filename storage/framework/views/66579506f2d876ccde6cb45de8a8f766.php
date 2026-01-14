<?php ($app = isset($app['data']) && is_array($app['data']) ? $app['data'] : $app); ?>

<section class="td_heading_bg td_center td_cta td_style_1 td_hobble">

  <div class="container">
    <div class="td_cta_text wow fadeInLeft"
         data-wow-duration="<?php echo e($app['animations']['text']['duration']); ?>"
         data-wow-delay="<?php echo e($app['animations']['text']['delay']); ?>">

      <div class="td_section_heading td_style_1 td_mb_40">
        <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_white_color td_opacity_7">
          <?php echo e($app['heading']['subtitle']); ?>

        </p>

        <h2 class="td_section_title td_fs_48 mb-0 td_white_color">
          <?php echo nl2br(e($app['heading']['title'])); ?>

        </h2>
      </div>

      <div class="td_btns_group">
        <?php $__currentLoopData = $app['buttons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $button): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e($button['url']); ?>"
             class="td_btn td_style_1 td_type_3 td_radius_30 td_medium">
            <span class="td_btn_in td_white_color">
              <?php echo $__env->make('svg.home-v3.app.' . $button['icon'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <span><?php echo e($button['label']); ?></span>
            </span>
          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>

    </div>
  </div>

  
  <div class="td_cta_thumb wow fadeIn"
       data-wow-duration="<?php echo e($app['animations']['thumb']['duration']); ?>"
       data-wow-delay="<?php echo e($app['animations']['thumb']['delay']); ?>">
    <img src="<?php echo e(asset($app['image'])); ?>" alt="">
    <div class="td_cta_thumb_shape"></div>
  </div>

  
  <div class="td_cta_shape_1 td_hover_layer_3"></div>

  <div class="td_cta_shape_2">
    <?php echo $__env->make('svg.home-v3.app.shape-2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>

  <div class="td_cta_shape_3 td_hover_layer_5">
    <?php echo $__env->make('svg.home-v3.app.shape-3', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>

</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/app.blade.php ENDPATH**/ ?>