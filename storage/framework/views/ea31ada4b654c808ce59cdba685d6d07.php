<?php ($courses = isset($courses['data']) && is_array($courses['data']) ? $courses['data'] : $courses); ?>

<section>
  <div class="td_height_<?php echo e($courses['spacing']['top']); ?>

              td_height_lg_<?php echo e($courses['spacing']['top_lg']); ?>"></div>

  <div class="container">

    
    <div class="td_section_heading td_style_1 td_type_1 wow fadeInUp"
         data-wow-duration="1s" data-wow-delay="0.2s">

      <div class="td_section_heading_left">
        <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
          <?php echo e($courses['heading']['subtitle']); ?>

        </p>
        <h2 class="td_section_title td_fs_48 mb-0">
          <?php echo nl2br(e($courses['heading']['title'])); ?>

        </h2>
      </div>

      <div class="td_section_heading_right">
        <p class="td_section_subtitle td_fs_18 td_mb_16 td_heading_color td_opacity_9">
          <?php echo e($courses['heading']['description']); ?>

        </p>

        <a href="<?php echo e($courses['button']['url']); ?>"
           class="td_btn td_style_2 td_heading_color td_medium td_mb_10">
          <?php echo e($courses['button']['text']); ?>

          <i>
            <?php echo $__env->make('svg.home-v3.courses.arrow-right', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('svg.home-v3.courses.arrow-right', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </i>
        </a>
      </div>
    </div>

    <div class="td_height_40 td_height_lg_40"></div>

    
    <div class="td_tabs td_style_1">

      
      <ul class="td_tab_links td_style_2 td_type_1 td_mp_0 td_medium td_fs_20 td_heading_color wow fadeInUp"
          data-wow-duration="1s" data-wow-delay="0.25s">

        <?php $__currentLoopData = $courses['tabs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="<?php echo e($loop->first ? 'active' : ''); ?>">
            <a href="#<?php echo e($tab['id']); ?>"><?php echo e($tab['title']); ?></a>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </ul>

      <div class="td_height_40 td_height_lg_40"></div>

      
      <div class="td_tab_body">

        <?php $__currentLoopData = $courses['tabs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

          <div class="td_tab <?php echo e($loop->first ? 'active' : ''); ?>"
               id="<?php echo e($tab['id']); ?>">

            <?php if(!empty($tab['coming_soon'])): ?>
              <div class="td_tab_comming_soon td_center td_fs_24 td_semibold td_heading_color">
                Comming Soon...
              </div>
            <?php else: ?>

              <div class="row td_gap_y_30 td_row_gap_30">

                <?php $__currentLoopData = $tab['courses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="col-xl-6 wow fadeInUp"
                       data-wow-duration="1s"
                       data-wow-delay="<?php echo e(0.3 + ($loop->index * 0.05)); ?>s">

                    <div class="td_card td_style_5">

                      <a href="<?php echo e($course['url']); ?>" class="td_card_thumb">
                        <span class="td_card_thumb_in td_radius_10">
                          <img src="<?php echo e(asset($course['image'])); ?>" alt="">
                          <span class="td_card_label td_fs_14 td_white_color td_accent_bg">
                            <img src="<?php echo e(asset('assets/img/icons/calendar_2.svg')); ?>" alt="">
                            <?php echo e($course['duration']); ?>

                          </span>
                        </span>
                      </a>

                      <div class="td_card_content">

                        <ul class="td_card_meta td_mp_0 td_fs_16 td_heading_color">
                          <li>
                            <img src="<?php echo e(asset('assets/img/icons/user_3.svg')); ?>" alt="">
                            <span class="td_opacity_7"><?php echo e($course['seats']); ?></span>
                          </li>
                          <li>
                            <img src="<?php echo e(asset('assets/img/icons/book.svg')); ?>" alt="">
                            <span class="td_opacity_7"><?php echo e($course['lessons']); ?></span>
                          </li>
                        </ul>

                        <h2 class="td_card_title td_fs_24 td_semibold td_mb_12">
                          <a href="<?php echo e($course['url']); ?>"><?php echo e($course['title']); ?></a>
                        </h2>

                        <div class="td_card_price_wrap td_mb_12">
                          <span class="td_card_price td_accent_bg td_white_color td_fs_18 td_medium">
                            <?php echo e($course['price']); ?>

                          </span>
                        </div>

                        <div class="td_card_btns_wrap">
                          <a href="<?php echo e($course['url']); ?>"
                             class="td_btn td_style_1 td_type_3 td_radius_30 td_medium td_fs_14">
                            <span class="td_btn_in td_accent_color">
                              <span>Enroll Now</span>
                            </span>
                          </a>

                          <span class="td_fs_18 td_medium td_heading_color">
                            <?php echo e($course['teacher']); ?>

                          </span>
                        </div>

                      </div>
                    </div>
                  </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

              </div>

            <?php endif; ?>
          </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>
    </div>

  </div>

  <div class="td_height_<?php echo e($courses['spacing']['bottom']); ?>

              td_height_lg_<?php echo e($courses['spacing']['bottom_lg']); ?>"></div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/sections/home-v3/courses.blade.php ENDPATH**/ ?>