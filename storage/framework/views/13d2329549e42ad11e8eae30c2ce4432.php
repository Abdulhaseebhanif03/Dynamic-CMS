<?php ($pricing = isset($pricing['data']) && is_array($pricing['data']) ? $pricing['data'] : $pricing); ?>

<section>
  <div class="td_height_<?php echo e($pricing['spacing']['top']); ?>

              td_height_lg_<?php echo e($pricing['spacing']['top_lg']); ?>"></div>

  <div class="container">
    <div class="td_tabs td_style_1">

      
      <div class="td_section_heading td_style_1 td_type_1 wow fadeInUp"
           data-wow-duration="1s"
           data-wow-delay="0.2s">
        <div class="td_section_heading_left">
          <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10
                    text-uppercase td_heading_color td_opacity_9">
            <?php echo e($pricing['subtitle']); ?>

          </p>
          <h2 class="td_section_title td_fs_48 mb-0">
            <?php echo $pricing['title']; ?>

          </h2>
        </div>

        <div class="td_section_heading_right td_pricing_switch">
          <ul class="td_tab_links td_pricing_control td_fs_24 td_semibold td_center td_mp_0">
            <?php $__currentLoopData = $pricing['tabs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li class="<?php echo e($index === 0 ? 'active' : ''); ?>">
                <a href="#<?php echo e($tab['id']); ?>"><?php echo e($tab['label']); ?></a>
                <?php if($index === 0): ?>
                  <span class="td_switch"></span>
                <?php endif; ?>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      </div>

      <div class="td_height_50 td_height_lg_50"></div>

      
      <div class="td_tab_body wow fadeInUp"
           data-wow-duration="1s"
           data-wow-delay="0.35s">

        <?php $__currentLoopData = $pricing['plans']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tabIndex => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="td_tab <?php echo e($tabIndex === 0 ? 'active' : ''); ?>"
               id="<?php echo e($tab['id']); ?>">

            <div class="row td_gap_y_30">
              <?php $__currentLoopData = $tab['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4">
                  <div class="td_pricing td_style_1 td_radius_10">

                    <h2 class="td_pricing_package_name td_fs_24 td_medium td_accent_bg td_white_color mb-0">
                      <?php echo e($plan['name']); ?>

                    </h2>

                    <div class="td_pricing_icon td_center">
                      <img src="<?php echo e(asset($plan['icon'])); ?>" alt="">
                    </div>

                    <div class="td_pricing_in">
                      <h2 class="td_fs_64 td_mb_20">
                        <?php echo e($plan['price']); ?>

                        <span class="td_fs_16 td_medium"><?php echo e($plan['duration']); ?></span>
                      </h2>

                      <h3 class="td_pricing_title td_fs_32 td_mb_20">
                        <?php echo e($plan['features_title']); ?>

                      </h3>

                      <ul class="td_pricing_feature td_mp_0 td_medium td_heading_color">
                        <?php $__currentLoopData = $plan['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <li>
                            <i class="fa-solid fa-check"></i>
                            <?php echo e($feature); ?>

                          </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </ul>

                      <div class="text-center">
                        <a href="<?php echo e($plan['cta']['url']); ?>"
                           class="td_btn td_style_1 td_radius_30 td_medium w-100">
                          <span class="td_btn_in td_white_color td_accent_bg">
                            <span><?php echo e($plan['cta']['text']); ?></span>
                            <?php echo $__env->make('svg.home-v3.pricing.arrow', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          </span>
                        </a>
                      </div>

                    </div>
                  </div>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>
    </div>
  </div>

  <div class="td_height_<?php echo e($pricing['spacing']['bottom']); ?>

              td_height_lg_<?php echo e($pricing['spacing']['bottom_lg']); ?>"></div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/pricing.blade.php ENDPATH**/ ?>