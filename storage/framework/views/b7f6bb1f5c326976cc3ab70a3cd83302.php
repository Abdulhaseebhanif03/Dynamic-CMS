
<div class="td_side_header_overlay"></div>


<div class="td_side_header">
  <button class="td_close"></button>

  <div class="td_side_header_in">
    <a class="td_site_branding" href="<?php echo e(url('/')); ?>">
      <img src="<?php echo e(asset($logos['header']['default'] ?? '')); ?>" alt="Logo">
    </a>

    
    <nav class="td_side_nav">
      <ul class="td_side_nav_list">
        <?php $__currentLoopData = $header['menu'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="<?php echo e(!empty($item['children']) ? 'menu-item-has-children' : ''); ?>">
            <a href="<?php echo e($item['url'] ?? '#'); ?>"><?php echo e($item['label'] ?? ''); ?></a>
            <?php if(!empty($item['children'])): ?>
              <span class="td_munu_dropdown_toggle"><span></span></span>
              <ul>
                <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li>
                    <a href="<?php echo e($child['url'] ?? '#'); ?>"><?php echo e($child['label'] ?? ''); ?></a>
                  </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </nav>

    <?php if(!empty($header['side']['heading'])): ?>
    <div class="td_side_header_box">
      <h2 class="td_side_header_heading">
        <?php echo $header['side']['heading']; ?>

      </h2>
    </div>
    <?php endif; ?>

    <?php if(!empty($header['side']['contact'])): ?>
    <div class="td_side_header_box">
      <h3 class="td_side_header_title td_heading_color">
        <?php echo e($header['side']['contact']['title'] ?? 'Contact Us'); ?>

      </h3>
      <ul class="td_side_header_contact_info td_mp_0">
        <?php if(!empty($header['side']['contact']['phone'])): ?>
        <li>
          <i class="fa-solid fa-phone"></i>
          <a href="<?php echo e($header['side']['contact']['phone_link'] ?? '#'); ?>">
            <?php echo e($header['side']['contact']['phone']); ?>

          </a>
        </li>
        <?php endif; ?>
        <?php if(!empty($header['side']['contact']['email'])): ?>
        <li>
          <i class="fa-solid fa-envelope"></i>
          <a href="mailto:<?php echo e($header['side']['contact']['email']); ?>">
            <?php echo e($header['side']['contact']['email']); ?>

          </a>
        </li>
        <?php endif; ?>
        <?php if(!empty($header['side']['contact']['address'])): ?>
        <li>
          <i class="fa-solid fa-location-dot"></i>
          <?php echo $header['side']['contact']['address']; ?>

        </li>
        <?php endif; ?>
      </ul>
    </div>
    <?php endif; ?>

    <?php if(!empty($header['side']['subscribe'])): ?>
    <div class="td_side_header_box">
      <h3 class="td_side_header_title td_heading_color">
        <?php echo e($header['side']['subscribe']['title'] ?? 'Subscribe'); ?>

      </h3>
      <form action="<?php echo e($header['side']['subscribe']['action'] ?? '#'); ?>" class="td_newsletter_form">
        <input
          type="email"
          class="td_newsletter_input"
          placeholder="<?php echo e($header['side']['subscribe']['placeholder'] ?? 'Email address'); ?>"
        >
        <button type="submit" class="td_btn td_style_1 td_radius_30 td_medium">
          <span class="td_btn_in td_white_color td_accent_bg">
            <span><?php echo e($header['side']['subscribe']['button'] ?? 'Subscribe'); ?></span>
          </span>
        </button>
      </form>
    </div>
    <?php endif; ?>

    <?php if(!empty($header['side']['social']['links'])): ?>
    <div class="td_side_header_box">
      <h3 class="td_side_header_title td_heading_color">
        <?php echo e($header['side']['social']['title'] ?? 'Follow Us'); ?>

      </h3>
      <div class="td_social_btns td_style_1 td_heading_color">
        <?php $__currentLoopData = $header['side']['social']['links']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e($social['url'] ?? '#'); ?>" class="td_center">
            <i class="<?php echo e($social['icon'] ?? ''); ?>"></i>
          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/headers/side-header.blade.php ENDPATH**/ ?>