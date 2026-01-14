<?php
  $section = isset($team['data']) && is_array($team['data']) ? $team['data'] : ($team ?? null);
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
        <?php echo e($section['title']); ?>

      </h2>

      <p class="td_section_subtitle td_fs_18 mb-0">
        <?php echo $section['description']; ?>

      </p>
    </div>

    <div class="td_height_50 td_height_lg_50"></div>

    
    <div class="row td_gap_y_30">
      <?php $delay = 0.25; ?>

      <?php $__currentLoopData = $section['members']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-lg-3 col-sm-6 wow fadeInUp"
             data-wow-duration="1s"
             data-wow-delay="<?php echo e($delay); ?>s">

          <div class="td_team td_style_1 text-center position-relative">
            <img src="<?php echo e(asset($member['image'])); ?>"
                 alt=""
                 class="w-100 td_radius_10">

            <div class="td_team_info td_white_bg">
              <h3 class="td_team_member_title td_fs_18 td_semibold mb-0">
                <?php echo e($member['name']); ?>

              </h3>
              <p class="td_team_member_designation mb-0 td_fs_14 td_opacity_7 td_heading_color">
                <?php echo e($member['designation']); ?>

              </p>
            </div>
          </div>
        </div>

        <?php $delay += 0.05; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="td_height_60 td_height_lg_40"></div>

    
    <div class="text-center wow zoomIn"
         data-wow-duration="1s"
         data-wow-delay="0.2s">

      <a href="<?php echo e($section['button']['url']); ?>"
         class="td_btn td_style_1 td_radius_30 td_medium">

        <span class="td_btn_in td_white_color td_accent_bg">
          <span><?php echo e($section['button']['text']); ?></span>
          <?php if ($__env->exists('svg.home-v2.team.' . $section['button']['icon'])) echo $__env->make('svg.home-v2.team.' . $section['button']['icon'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </span>

      </a>
    </div>

  </div>

  <div class="td_height_120 td_height_lg_80"></div>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/team.blade.php ENDPATH**/ ?>