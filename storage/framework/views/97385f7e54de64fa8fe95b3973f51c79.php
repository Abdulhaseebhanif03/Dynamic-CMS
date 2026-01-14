<?php if(!empty($unlock) && !empty($unlock['features'])): ?>
<section class="td_unlock_section td_accent_bg">
  <div class="td_height_100 td_height_lg_70"></div>
  <div class="container">
    <!-- Header -->
    <div class="text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.15s">
      <h2 class="td_fs_40 td_semibold td_mb_12 td_white_color">
        <?php echo e($unlock['title'] ?? ''); ?>

      </h2>
      <p class="td_fs_16 mb-0 td_white_color td_opacity_85 td_unlock_subtitle">
        <?php echo e($unlock['text'] ?? ''); ?>

      </p>
    </div>

    <div class="td_height_50 td_height_lg_40"></div>

    <!-- Feature Cards -->
    <div class="row td_gap_y_24">
      <?php $__currentLoopData = $unlock['features'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-lg-4 wow fadeInUp" data-wow-duration="1s" data-wow-delay="<?php echo e(0.2 + ($loop->index * 0.1)); ?>s">
        <div class="td_unlock_card h-100">
          <!-- Card Number -->
          <div class="td_unlock_card_number">
            <span class="td_white_color td_bold td_fs_16"><?php echo e($loop->index + 1); ?></span>
          </div>
          <h3 class="td_fs_22 td_semibold td_heading_color td_mb_12">
            <?php echo e($feature['title'] ?? ''); ?>

          </h3>
          <p class="td_fs_15 td_heading_color mb-0 td_leading_prose td_opacity_75">
            <?php echo e($feature['text'] ?? ''); ?>

          </p>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="td_height_50 td_height_lg_40"></div>

    <!-- CTA Button -->
    <?php if(!empty($unlock['cta'])): ?>
    <div class="text-center">
      <a href="<?php echo e($unlock['cta']['url'] ?? '#'); ?>" class="td_btn td_style_1 td_radius_10 td_medium td_fs_16 td_unlock_cta_btn">
        <span class="td_btn_in td_heading_color td_white_bg">
          <span><?php echo e($unlock['cta']['label'] ?? 'Apply Now'); ?></span>
          <i class="fa-solid fa-arrow-right"></i>
        </span>
      </a>
    </div>
    <?php endif; ?>
  </div>
  <div class="td_height_100 td_height_lg_70"></div>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/department/unlock.blade.php ENDPATH**/ ?>