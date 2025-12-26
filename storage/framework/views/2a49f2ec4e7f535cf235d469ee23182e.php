<?php $__env->startSection("page-title", "IAI DDI MANGKOSO BARRU | KEMAHASISWAAN ".$data->kategori); ?>
<?php $__env->startSection("page-header"); ?>
<a href="<?php echo e(route('beranda')); ?>">Home </a>  <span class='fa fa-angle-right'></span> Kemahasiswaan  <span class='fa fa-angle-right'></span> <?php echo e($data->kategori); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection("konten"); ?>
<div class="content-wrap">
  <h3><?php echo e($data->judul); ?></h3>
  <br>
  <?php echo \App\Helpers\BeritaHelper::customImgSrc($data->deskripsi); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("template.front.index", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lembaga_iaiddimangkoso\resources\views/front/kemahasiswaan.blade.php ENDPATH**/ ?>