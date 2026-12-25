<aside class="page_cardInfo__040gf booking-summary" aria-label="<?php echo e(__('booking.summary_title')); ?>">
  <div class="page_col__fg86j">
    <div class="page_heading__31pQH"<?php echo e(__('booking.summary_title')); ?>/div>
    <div class="page_row__s55L0"><span><?php echo e($serviceLabel); ?></span><span class="page_price__pBSxo">EGP <?php echo e(number_format($price, 0, '', '')); ?></span></div>
    <div class="page_row__s55L0"><span><?php echo e(__('booking.sessions')); ?></span><span></span></div>
  </div>
  <div class="page_col__fg86j">
    <div class="page_row__s55L0"><?php echo e(__('booking.subtotal')); ?><span>EGP <?php echo e(number_format($price, 0, '', '')); ?></span></div>
    <div class="page_row__s55L0"><span><?php echo e(__('booking.vat')); ?></span><span>EGP <?php echo e(number_format($vat, 0, '', '')); ?></span></div>
  </div>
  <div class="page_totalParent__m1AcC">
    <div class="page_row__s55L0"><span class="page_total__eaBNa"><?php echo e(__('booking.total')); ?></span><span class="page_total__eaBNa">EGP <?php echo e(number_format($total, 0, '', '')); ?></span></div>
  </div>
</aside>
<?php /**PATH C:\xampp\htdocs\tcmg\resources\views/public/partials/booking-summary.blade.php ENDPATH**/ ?>