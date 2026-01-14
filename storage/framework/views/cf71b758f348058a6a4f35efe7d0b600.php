<header class="td_site_header td_style_1 td_type_3 td_sticky_header td_medium td_heading_color">
  <div class="td_main_header">
    <div class="container">
      <div class="td_main_header_in">

        
        <div class="td_main_header_left">
            <a class="td_site_branding" href="<?php echo e(url('/')); ?>">
            <img src="<?php echo e(asset(!empty($logos['header']['v1']) ? $logos['header']['v1'] : ($logos['header']['default'] ?? ''))); ?>" alt="Logo">
          </a>

          <?php if(!empty($header['socials'])): ?>
          <div class="td_header_social_btns">
            <?php $__currentLoopData = $header['socials']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <a href="<?php echo e($social['url'] ?? '#'); ?>" class="td_center">
                <i class="<?php echo e($social['icon'] ?? ''); ?>"></i>
              </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <?php endif; ?>
        </div>

        
        <div class="td_main_header_center">
          <nav class="td_nav">
            <div class="td_nav_list_wrap">
              <div class="td_nav_list_wrap_in">

                <?php
                  // Use single menu variable and split it for left/right layout
                  $menuItems = $header['menu'] ?? [];
                  $totalItems = count($menuItems);
                  $splitPoint = (int) ceil($totalItems / 2);
                  $leftMenu = array_slice($menuItems, 0, $splitPoint);
                  $rightMenu = array_slice($menuItems, $splitPoint);
                ?>

                
                <ul class="td_nav_list">
                  <?php $__currentLoopData = $leftMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $childCount = count($item['children'] ?? []);
                      $useTwoColumns = $childCount > 6;
                    ?>
                    <li class="<?php echo e(!empty($item['children']) ? 'menu-item-has-children' : ''); ?> <?php echo e($useTwoColumns ? 'td_mega_menu' : ''); ?>">
                      <a href="<?php echo e($item['url'] ?? '#'); ?>"><?php echo e($item['label'] ?? ''); ?></a>
                      <?php if(!empty($item['children'])): ?>
                        <?php if($useTwoColumns): ?>
                          
                          <?php
                            $halfCount = (int) ceil($childCount / 2);
                            $column1 = array_slice($item['children'], 0, $halfCount);
                            $column2 = array_slice($item['children'], $halfCount);
                          ?>
                          <ul class="td_mega_wrapper td_two_columns">
                            <li class="menu-item-has-children">
                              <ul>
                                <?php $__currentLoopData = $column1; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <li><a href="<?php echo e($child['url'] ?? '#'); ?>"><?php echo e($child['label'] ?? ''); ?></a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </ul>
                            </li>
                            <li class="menu-item-has-children">
                              <ul>
                                <?php $__currentLoopData = $column2; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <li><a href="<?php echo e($child['url'] ?? '#'); ?>"><?php echo e($child['label'] ?? ''); ?></a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </ul>
                            </li>
                          </ul>
                        <?php else: ?>
                          
                          <ul>
                            <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="<?php echo e(!empty($child['children']) ? 'menu-item-has-children' : ''); ?>">
                                <a href="<?php echo e($child['url'] ?? '#'); ?>"><?php echo e($child['label'] ?? ''); ?></a>
                                <?php if(!empty($child['children'])): ?>
                                  <ul>
                                    <?php $__currentLoopData = $child['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grandchild): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                      <li>
                                        <a href="<?php echo e($grandchild['url'] ?? '#'); ?>"><?php echo e($grandchild['label'] ?? ''); ?></a>
                                      </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </ul>
                                <?php endif; ?>
                              </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          </ul>
                        <?php endif; ?>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                
               <a class="td_site_branding" href="<?php echo e(url('/home')); ?>">
              <img src="<?php echo e(asset(!empty($logos['header']['v1']) ? $logos['header']['v1'] : ($logos['header']['default'] ?? ''))); ?>" alt="Logo">
            </a>

                
                <ul class="td_nav_list">
                  <?php $__currentLoopData = $rightMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $childCount = count($item['children'] ?? []);
                      $useTwoColumns = $childCount > 6;
                    ?>
                    <li class="<?php echo e(!empty($item['children']) ? 'menu-item-has-children' : ''); ?> <?php echo e($useTwoColumns ? 'td_mega_menu' : ''); ?>">
                      <a href="<?php echo e($item['url'] ?? '#'); ?>"><?php echo e($item['label'] ?? ''); ?></a>
                      <?php if(!empty($item['children'])): ?>
                        <?php if($useTwoColumns): ?>
                          
                          <?php
                            $halfCount = (int) ceil($childCount / 2);
                            $column1 = array_slice($item['children'], 0, $halfCount);
                            $column2 = array_slice($item['children'], $halfCount);
                          ?>
                          <ul class="td_mega_wrapper td_two_columns">
                            <li class="menu-item-has-children">
                              <ul>
                                <?php $__currentLoopData = $column1; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <li><a href="<?php echo e($child['url'] ?? '#'); ?>"><?php echo e($child['label'] ?? ''); ?></a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </ul>
                            </li>
                            <li class="menu-item-has-children">
                              <ul>
                                <?php $__currentLoopData = $column2; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <li><a href="<?php echo e($child['url'] ?? '#'); ?>"><?php echo e($child['label'] ?? ''); ?></a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </ul>
                            </li>
                          </ul>
                        <?php else: ?>
                          
                          <ul>
                            <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="<?php echo e(!empty($child['children']) ? 'menu-item-has-children' : ''); ?>">
                                <a href="<?php echo e($child['url'] ?? '#'); ?>"><?php echo e($child['label'] ?? ''); ?></a>
                                <?php if(!empty($child['children'])): ?>
                                  <ul>
                                    <?php $__currentLoopData = $child['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grandchild): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                      <li>
                                        <a href="<?php echo e($grandchild['url'] ?? '#'); ?>"><?php echo e($grandchild['label'] ?? ''); ?></a>
                                      </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </ul>
                                <?php endif; ?>
                              </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          </ul>
                        <?php endif; ?>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

              </div>
            </div>
          </nav>
        </div>

        
        <div class="td_main_header_right">

          
          <?php if(!empty($header['cta_button'])): ?>
          <a href="<?php echo e($header['cta_button']['url'] ?? '/students-registrations'); ?>"
             class="td_btn td_style_1 td_radius_30 td_medium">
            <span class="td_btn_in td_white_color td_accent_bg">
              <span><?php echo e($header['cta_button']['label'] ?? 'Apply Now'); ?></span>
            </span>
          </a>
          <?php endif; ?>

          
          <button class="td_hamburger_btn"></button>
        </div>

      </div>
    </div>
  </div>
</header>


<?php echo $__env->make('partials.headers.side-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/headers/header-v1.blade.php ENDPATH**/ ?>