<?php
  $section = isset($hero['data']) && is_array($hero['data']) ? $hero['data'] : ($hero ?? null);
?>

<?php if($section): ?>
<section class="<?php echo e($section['section_classes']); ?>">
  <div class="container">
    <div class="td_hero_text wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.25s">

      <h1 class="td_hero_title td_fs_64 td_mb_30">
        <?php echo e($section['title']['before']); ?>

        <span>
          <?php echo e($section['title']['highlight']); ?>

          <?php if ($__env->exists('svg.home-v2.hero.' . $section['title']['highlight_shape'])) echo $__env->make('svg.home-v2.hero.' . $section['title']['highlight_shape'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </span>
        <?php echo e($section['title']['after']); ?>

      </h1>

      <p class="td_hero_subtitle td_fs_18 td_heading_color td_mb_40">
        <?php echo e($section['subtitle']); ?>

      </p>

      <div class="td_btns_group">
        <a href="<?php echo e($section['button']['url']); ?>" class="td_btn td_style_1 td_radius_30 td_medium td_with_shadow">
          <span class="td_btn_in td_white_color td_accent_bg">
            <span><?php echo e($section['button']['text']); ?></span>
            <?php if ($__env->exists('svg.home-v2.hero.' . $section['button']['icon'])) echo $__env->make('svg.home-v2.hero.' . $section['button']['icon'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </span>
        </a>

        <div class="td_avatars_wrap">
          <div class="td_avatars">
            <?php
              $avatars = $section['students']['avatars'] ?? [];
              if (is_string($avatars)) {
                $avatars = array_filter(explode(',', $avatars));
              }
            ?>
            <?php $__currentLoopData = $avatars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $avatar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div>
                <img src="<?php echo e(asset($avatar)); ?>" alt="">
                <?php if($loop->last): ?>
                  <i class="fa-solid fa-plus"></i>
                <?php endif; ?>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>

          <div>
            <h3 class="mb-0 td_fs_20 td_semibold"><?php echo e($section['students']['count']); ?></h3>
            <p class="mb-0 td_fs_18 td_opacity_6"><?php echo e($section['students']['label']); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  
  <div class="td_hero_img_box_left">
    <?php if(isset($section['images_left']) && is_array($section['images_left'])): ?>
      <?php $__currentLoopData = $section['images_left']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_array($img) && isset($img['src'])): ?>
          <div class="<?php echo e($img['class'] ?? ''); ?> position-absolute wow" data-wow-duration="1s" data-wow-delay="0.25s">
            <img src="<?php echo e(asset($img['src'])); ?>" alt="">
          </div>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  </div>

  
  <div class="td_hero_img_box_right">
    <?php if(isset($section['images_right']) && is_array($section['images_right'])): ?>
      <?php $__currentLoopData = $section['images_right']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_array($img) && isset($img['src'])): ?>
          <div class="<?php echo e($img['class'] ?? ''); ?> position-absolute wow" data-wow-duration="1s" data-wow-delay="0.25s">
            <img src="<?php echo e(asset($img['src'])); ?>" alt="">
          </div>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  </div>

  
  <?php if(isset($section['shapes']) && is_array($section['shapes'])): ?>
    <?php $__currentLoopData = $section['shapes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shape): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(is_array($shape) && isset($shape['src'])): ?>
        <div class="<?php echo e($shape['class'] ?? ''); ?> position-absolute">
          <img src="<?php echo e(asset($shape['src'])); ?>" alt="">
        </div>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php endif; ?>
</section>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/hero.blade.php ENDPATH**/ ?>