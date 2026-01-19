
<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('subtitle', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
  <?php
    $cards = [
       ['title' => 'Total Konseling', 'icon' => 'work', 'bg' => 'dark', 'value' => $total_konseling ?? 0, 'detail' => route('daftar-konseling.index')],
        ['title' => 'Total Siswa', 'icon' => 'person', 'bg' => 'primary', 'value' => $total_siswa ?? 0, 'detail' => route('siswa.index')],
        ['title' => 'Waiting', 'icon' => 'hourglass_empty', 'bg' => 'success', 'value' => $total_waiting ?? 0, 'detail' => route('daftar-konseling.index')],
        ['title' => 'Done', 'icon' => 'done_all', 'bg' => 'info', 'value' => $total_done ?? 0, 'detail' => route('daftar-konseling.index')],
    ];
  ?>

  <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card shadow-sm border-0">
      <div class="card-header p-3 pb-2 d-flex justify-content-between align-items-center" style="min-height: 80px;">
        <div class="icon icon-lg icon-shape bg-gradient-<?php echo e($card['bg']); ?> shadow-<?php echo e($card['bg']); ?> text-center border-radius-xl">
          <i class="material-icons opacity-10"><?php echo e($card['icon']); ?></i>
        </div>
        <div class="text-end">
          <p class="text-sm mb-0 text-capitalize"><?php echo e($card['title']); ?></p>
          <h4 class="mb-0"><?php echo e($card['value']); ?></h4>
        </div>
      </div>
      <hr class="dark horizontal my-0">
      <div class="card-footer p-3 text-end">
        <a href="<?php echo e($card['detail']); ?>" class="text-sm text-primary font-weight-bolder mb-0">Detail</a>
      </div>
    </div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\konseling-system\resources\views/pages/dashboard.blade.php ENDPATH**/ ?>