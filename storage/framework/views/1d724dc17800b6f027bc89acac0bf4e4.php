<?php ($blog = isset($blog['data']) && is_array($blog['data']) ? $blog['data'] : $blog); ?>

<section>
  <div class="td_height_<?php echo e($blog['spacing']['top']); ?> td_height_lg_<?php echo e($blog['spacing']['top_lg']); ?>"></div>

  <div class="container">

    
    <div class="td_section_heading td_style_1 text-center wow fadeInUp"
         data-wow-duration="1s"
         data-wow-delay="<?php echo e($blog['heading']['delay']); ?>s">

      <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
        <i></i>
        <?php echo e($blog['heading']['subtitle']); ?>

        <i></i>
      </p>

      <h2 class="td_section_title td_fs_48 mb-0">
        <?php echo nl2br(e($blog['heading']['title'])); ?>

      </h2>
    </div>

    <div class="td_height_<?php echo e($blog['spacing']['between']); ?> td_height_lg_<?php echo e($blog['spacing']['between_lg']); ?>"></div>

    
    <div class="row td_gap_y_24">

      <?php $__currentLoopData = $blog['posts']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-xl-6 wow fadeInUp"
             data-wow-duration="1s"
             data-wow-delay="<?php echo e($post['delay']); ?>s">

          <div class="td_post td_style_1 td_type_1">

            <a href="<?php echo e($post['url']); ?>" class="td_post_thumb d-block">
              <img src="<?php echo e(asset($post['image'])); ?>" alt="">
              <span class="td_post_label"><?php echo e($post['category']); ?></span>
            </a>

            <div class="td_post_info">

              <div class="td_post_meta td_fs_14 td_medium td_mb_20">
                <span>
                  <img src="<?php echo e(asset('assets/img/icons/calendar.svg')); ?>" alt="">
                  <?php echo e($post['date']); ?>

                </span>
                <span>
                  <img src="<?php echo e(asset('assets/img/icons/user.svg')); ?>" alt="">
                  <?php echo e($post['author']); ?>

                </span>
              </div>

              <h2 class="td_post_title td_fs_24 td_medium td_mb_16">
                <a href="<?php echo e($post['url']); ?>"><?php echo e($post['title']); ?></a>
              </h2>

              <p class="td_post_subtitle td_mb_24 td_heading_color td_opacity_7">
                <?php echo e($post['excerpt']); ?>

              </p>

              <a href="<?php echo e($post['url']); ?>"
                 class="td_btn td_style_1 td_type_3 td_radius_30 td_medium">
                <span class="td_btn_in td_accent_color">
                  <span><?php echo e($blog['read_more_text']); ?></span>
                </span>
              </a>

            </div>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
  </div>

  <div class="td_height_<?php echo e($blog['spacing']['bottom']); ?> td_height_lg_<?php echo e($blog['spacing']['bottom_lg']); ?>"></div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v2/blog.blade.php ENDPATH**/ ?>