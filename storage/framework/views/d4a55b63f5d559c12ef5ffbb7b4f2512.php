<?php $__env->startSection("page-title", "IAI DDI MANGKOSO BARRU | BERITA ".strtoupper($data->judul)); ?>
<?php $__env->startSection("page-header"); ?>
<a href="<?php echo e(route('beranda')); ?>">Home </a>  <span class='fa fa-angle-right'></span> <a href="<?php echo e(route('berita')); ?>">Berita </a> <span class='fa fa-angle-right'></span> <?php echo e($data->judul); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection("konten"); ?>
<div class="content-wrap">
  <h3><?php echo e($data->judul); ?></h3>
  <ul class="meta pb-20">
    <li><a href='#'><span class='fa fa-user'></span> Admin</a></li>
      <li><a href='#'><span class='fa fa-calendar'> <?php echo e(\App\Helpers\BeritaHelper::tgl_indo($data->tgl_update)); ?></span></a></li>
      <li><a href="<?php echo e(route('kategori.berita',['kategori_id' => base64_encode($data->kategori)])); ?>"><span class='fa fa-tags'></span> <?php echo e($data->kategori); ?></a></li>
  </ul>
  <?php echo \App\Helpers\BeritaHelper::customImgSrc($data->isi); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("template.front.index", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lpm\resources\views/front/berita_detail.blade.php ENDPATH**/ ?>