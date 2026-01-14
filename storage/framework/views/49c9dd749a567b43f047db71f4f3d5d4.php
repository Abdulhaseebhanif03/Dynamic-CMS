<section class="td_stats_section_dept">
  <div class="td_height_100 td_height_lg_70"></div>
  <div class="container">
    <div class="row td_gap_y_30">
      <?php
        // Filter out non-stat items like __visible
        $statsItems = array_filter($stats ?? [], function($item, $key) {
            return is_array($item) && isset($item['value']) && isset($item['label']);
        }, ARRAY_FILTER_USE_BOTH);
      ?>
      <?php $__currentLoopData = $statsItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="<?php echo e(0.15 + ($loop->index * 0.1)); ?>s">
        <div class="td_stat_card_dept text-center">
          <h2 class="td_fs_48 td_bold td_accent_color td_mb_12 td_leading_tight">
            <?php echo $stat['value']; ?>

          </h2>
          <p class="td_fs_15 td_medium td_heading_color mb-0 td_leading_loose td_opacity_75">
            <?php echo e($stat['label']); ?>

          </p>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
  <div class="td_height_100 td_height_lg_70"></div>
</section>
<?php /**PATH C:\xampp\htdocs\educve-portal\resources\views/partials/department/stats.blade.php ENDPATH**/ ?>