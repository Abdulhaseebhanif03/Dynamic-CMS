<footer class="td_footer td_style_1 td_color_2">
  <div class="container">
    <div class="td_footer_row">
      <div class="td_footer_col">
        <div class="td_footer_widget">
          <div class="td_footer_text_widget td_fs_18">
            <img src="<?php echo e(asset(!empty($logos['footer']['v6']) ? $logos['footer']['v6'] : ($logos['footer']['default'] ?? ''))); ?>" alt="Logo">
            <p><?php echo e($footer['about']['text'] ?? ''); ?></p>
          </div>
          <ul class="td_footer_address_widget td_medium td_mp_0">
            <?php if(!empty($footer['about']['phone'])): ?>
            <li>
              <i class="fa-solid fa-phone-volume"></i>
              <a href="<?php echo e($footer['about']['phone_link'] ?? '#'); ?>"><?php echo e($footer['about']['phone']); ?></a>
            </li>
            <?php endif; ?>
            <?php if(!empty($footer['about']['email'])): ?>
            <li>
              <i class="fa-solid fa-envelope"></i>
              <a href="mailto:<?php echo e($footer['about']['email']); ?>"><?php echo e($footer['about']['email']); ?></a>
            </li>
            <?php endif; ?>
            <?php if(!empty($footer['about']['address'])): ?>
            <li>
              <i class="fa-solid fa-location-dot"></i>
              <?php echo $footer['about']['address']; ?>

            </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>

      <?php if(!empty($footer['navigate'])): ?>
      <div class="td_footer_col">
        <div class="td_footer_widget">
          <h2 class="td_footer_widget_title td_fs_32 td_white_color td_medium td_mb_30">
            <?php echo e($footer['navigate']['title'] ?? ''); ?>

          </h2>
          <ul class="td_footer_widget_menu">
            <?php $__currentLoopData = $footer['navigate']['links'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><a href="<?php echo e($link['url'] ?? '#'); ?>"><?php echo e($link['label'] ?? ''); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      </div>
      <?php endif; ?>

      <?php if(!empty($footer['courses'])): ?>
      <div class="td_footer_col">
        <div class="td_footer_widget">
          <h2 class="td_footer_widget_title td_fs_32 td_white_color td_medium td_mb_30">
            <?php echo e($footer['courses']['title'] ?? ''); ?>

          </h2>
          <ul class="td_footer_widget_menu">
            <?php $__currentLoopData = $footer['courses']['links'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><a href="<?php echo e($link['url'] ?? '#'); ?>"><?php echo e($link['label'] ?? ''); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      </div>
      <?php endif; ?>

      <?php if(!empty($footer['subscribe'])): ?>
      <div class="td_footer_col">
        <div class="td_footer_widget">
          <h2 class="td_footer_widget_title td_fs_32 td_white_color td_medium td_mb_30">
            <?php echo e($footer['subscribe']['title'] ?? ''); ?>

          </h2>
          <div class="td_newsletter td_style_1">
            <p class="td_mb_20 td_opacity_7"><?php echo e($footer['subscribe']['text'] ?? ''); ?></p>
            <form action="<?php echo e($footer['subscribe']['form_action'] ?? '#'); ?>" class="td_newsletter_form">
              <input type="email" class="td_newsletter_input" placeholder="<?php echo e($footer['subscribe']['placeholder'] ?? 'Email address'); ?>">
              <button type="submit" class="td_btn td_style_1 td_radius_30 td_medium">
                <span class="td_btn_in td_white_color td_accent_bg">
                  <span><?php echo e($footer['subscribe']['button'] ?? 'Subscribe'); ?></span>
                </span>
              </button>
            </form>
          </div>
          <?php if(!empty($footer['about']['socials'])): ?>
          <div class="td_footer_social_btns td_fs_20">
            <?php $__currentLoopData = $footer['about']['socials']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <a href="<?php echo e($social['url'] ?? '#'); ?>" class="td_center">
                <i class="<?php echo e($social['icon'] ?? ''); ?>"></i>
              </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="td_footer_bottom td_fs_18">
    <div class="container">
      <div class="td_footer_bottom_in">
        <p class="td_copyright mb-0">
          <?php echo e($footer['bottom']['copyright'] ?? ''); ?>

        </p>
        <?php if(!empty($footer['bottom']['links'])): ?>
        <ul class="td_footer_widget_menu">
          <?php $__currentLoopData = $footer['bottom']['links']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e($link['url'] ?? '#'); ?>"><?php echo e($link['label'] ?? ''); ?></a></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</footer>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/footers/footer-v6.blade.php ENDPATH**/ ?>