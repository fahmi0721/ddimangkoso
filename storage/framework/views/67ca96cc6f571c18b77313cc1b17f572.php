<?php $__env->startSection("page-title", "IAI DDI MANGKOSO BARRU | KATEGORI BERITA ".base64_decode($kategori)); ?>
<?php $__env->startSection("page-header"); ?>
<a href="<?php echo e(route('beranda')); ?>">Home </a>  <span class='fa fa-angle-right'></span> <a href="<?php echo e(route('berita')); ?>">Berita </a> <span class='fa fa-angle-right'></span> <?php echo e(base64_decode($kategori)); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection("konten"); ?>
<h4 class="cat-title">Berita</h4>
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php
$gambar = \App\Helpers\BeritaHelper::get_gambar_berita($berita->isi);
$kategori_id = base64_encode($berita->kategori);
$kategori_label = strtolower(str_replace(" ", "-", $berita->kategori));
$berita_label = strtolower(str_replace(" ", "-", $berita->judul));

?>
<div class="single-latest-post row align-items-center">
  <div class="col-lg-5 post-left">
    <div class="feature-img relative">
      <div class="overlay overlay-bg"></div>
      <img class="img-fluid" <?php if(!empty($gambar)): ?> src="https://iaiddimangkoso.ac.id/<?php echo e($gambar); ?>" <?php else: ?> src="<?php echo e(asset('images/DDI.png')); ?>" <?php endif; ?> alt="">
    </div>
    <ul class="tags">
      <li><a href="<?php echo e(route('kategori.berita',['kategori_id' => $kategori_id,'kategori_label' => $kategori_label])); ?>"> <?php echo e($berita->kategori); ?></a></li>
    </ul>
  </div>
  <div class="col-lg-7 post-right">
    <a href="<?php echo e(route('berita.detail',['berita_id' => $berita->id_berita,'berita_judul' => $berita_label])); ?>">
      <h4><?php echo e($berita->judul); ?></h4>
    </a>
    <ul class="meta">
      <li><a href="#"><span class="lnr fa fa-user"></span>Admin</a></li>
      <li><a href="#"><span class="fa fa-calendar"></span> <?php echo e(\App\Helpers\BeritaHelper::tgl_indo($berita->tgl_update)); ?></a></li>
      <li><a href="#"><span class="lnr fa fa-clock-o"></span> <?php echo e(\App\Helpers\BeritaHelper::jam_indo($berita->tgl_update)); ?></a></li>
    </ul>
    <p class="excert">
      <?php echo e(\App\Helpers\BeritaHelper::deskripsi_limit($berita->isi,150)); ?>

    </p>
  </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<div class="navigation-wrap justify-content-between d-flex">
  <?php echo $prev; ?>

  <?php echo $next; ?>

  
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("template.front.index", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lpm\resources\views/front/berita_kategori.blade.php ENDPATH**/ ?>