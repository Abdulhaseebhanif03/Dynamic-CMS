<?php
  $programs = $featured_programs['programs'] ?? [];
  $heading = $featured_programs['heading'] ?? [];
  $cta = $featured_programs['cta'] ?? [];
?>

<?php if(!empty($programs)): ?>
<section class="td_gray_bg_3">
  <div class="td_height_112 td_height_lg_75"></div>
  <div class="container">
    <div class="td_section_heading td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.15s">
      <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
        <?php echo e($heading['subtitle'] ?? 'Featured Programs'); ?>

      </p>
      <h2 class="td_section_title td_fs_48 mb-0">
        <?php echo e($heading['title'] ?? 'Our Programs'); ?>

      </h2>
    </div>

    <div class="td_height_50 td_height_lg_50"></div>

    <!-- Carousel Wrapper -->
    <div class="td_featured_carousel_wrapper">
      <div class="td_featured_carousel">
        <div class="td_carousel_track">
          <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="td_carousel_item">
            <a href="<?php echo e($program['url'] ?? '#'); ?>" class="td_program_card_link">
              <div class="td_featured_program_card">
                <span class="td_fs_14 td_white_color td_accent_bg td_radius_5 td_program_badge">
                  <?php echo e($program['degree'] ?? 'Program'); ?>

                </span>

                <h2 class="td_fs_20 td_semibold td_heading_color td_program_title">
                  <?php echo e($program['title'] ?? ''); ?>

                </h2>

                <?php if($program['accredited'] ?? false): ?>
                <p class="td_accent_color td_medium td_fs_14 td_program_accredited">
                  <i class="fa-solid fa-check-circle"></i> Accredited
                </p>
                <?php endif; ?>

                <div class="td_fs_14 td_heading_color td_program_meta">
                  <div class="td_opacity_7 td_program_meta_item">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <?php echo e($program['tuition'] ?? ''); ?>

                  </div>
                  <div class="td_opacity_7 td_program_meta_item">
                    <i class="fa-regular fa-clock"></i>
                    <?php echo e($program['mode'] ?? ''); ?>

                  </div>
                </div>
              </div>
            </a>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <!-- Carousel Navigation -->
      <button class="td_carousel_btn td_carousel_prev">
        <i class="fa-solid fa-chevron-left td_heading_color"></i>
      </button>
      <button class="td_carousel_btn td_carousel_next">
        <i class="fa-solid fa-chevron-right td_heading_color"></i>
      </button>

      <!-- Carousel Dots -->
      <div class="td_carousel_dots"></div>
    </div>

    <div class="td_height_50 td_height_lg_40"></div>

    <?php if(!empty($cta)): ?>
    <div class="text-center">
      <a href="<?php echo e($cta['url'] ?? '#'); ?>" class="td_btn td_style_1 td_radius_10 td_medium td_cta_btn">
        <span class="td_btn_in td_white_color td_accent_bg">
          <span><?php echo e($cta['text'] ?? 'View All Programs'); ?></span>
          <i class="fa-solid fa-arrow-right"></i>
        </span>
      </a>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/department/featured-section.blade.php ENDPATH**/ ?>