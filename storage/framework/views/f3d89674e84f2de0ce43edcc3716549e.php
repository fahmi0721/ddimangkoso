<?php $__env->startSection("page-title", "IAI DDI MANGKOSO BARRU | BERANDA"); ?>
<?php $__env->startSection("slide"); ?>
<!-- <?php echo e(\App\Helpers\SlideHelper::total()); ?> -->
<div class="col-lg-8 top-post-left">
  <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
    <?php for($i=0; $i < \App\Helpers\SlideHelper::total(); $i++): ?>	
    <?php if($i == 0): ?>
      	<li data-target='#carouselExampleIndicators' data-slide-to='<?php echo e($i); ?>' class='active'></li>
    <?php else: ?>
    	<li data-target='#carouselExampleIndicators' data-slide-to='<?php echo e($i); ?>'></li>
    <?php endif; ?>
    <?php endfor; ?>
    </ol>
    <div class="carousel-inner">
    <?php $posisi =0; ?>
    <?php $__currentLoopData = \App\Helpers\SlideHelper::berurut(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class='carousel-item <?php if($posisi == 0): ?> active <?php endif; ?>'>
        <img class='d-block w-100' src="<?php echo e(asset('storage/slide/')); ?>/<?php echo e($slider->gambar); ?>" alt='Slide <?php echo e($posisi); ?>'>
        <div class='carousel-caption d-none d-md-block'>
          <h5><?php echo e($slider->nama_slide); ?></h5>
          <p><?php echo e($slider->deskripsi); ?></p>
        </div>
      </div>
     <?php $posisi++; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

<!-- Latest news -->
<div class="col-lg-4 top-post-right">
  <?php $posisi=0; ?>
  <?php $__currentLoopData = \App\Helpers\BeritaHelper::get_limit(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita_slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php 
      $mt = $posisi==0  ? "" : "mt-10"; 
      $gambar = \App\Helpers\BeritaHelper::get_gambar_berita($berita_slider->isi);
      $berita_label = strtolower(str_replace(" ", "-", $berita_slider->judul));
  ?>
  <div class='single-top-post <?php echo e($mt); ?>'>
      <div class='feature-image-thumb relative'>
          <div class='overlay overlay-bg'></div>
          <img style='height: 216px' <?php if(!empty($gambar)): ?> src="https://iaiddimangkoso.ac.id/<?php echo e($gambar); ?>" <?php else: ?> src="<?php echo e(asset('images/DDI.png')); ?>" <?php endif; ?> class='img-fluid'  alt=''>
      </div>
      <div class='top-post-details'>
          <a href="<?php echo e(route('berita.detail',['berita_id' => $berita_slider->id_berita,'berita_judul' => $berita_label])); ?>">
              <h4><?php echo e($berita_slider->judul); ?></h4>
          </a>
          <ul class='meta'>
              <li><a href='#'><span class='fa fa-user'></span> Admin</a></li>
              <li><a href='#'><span class='fa fa-calendar'> <?php echo e(\App\Helpers\BeritaHelper::tgl_indo($berita_slider->tgl_update)); ?></span></a></li>
              <li><a href="<?php echo e(route('kategori.berita',['kategori_id' => base64_encode($berita_slider->kategori)])); ?>"><span class='fa fa-tags'></span> <?php echo e($berita_slider->kategori); ?></a></li>
          </ul>
      </div>
    </div>
  <?php $posisi++; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection("page-header"); ?>
Home
<?php $__env->stopSection(); ?>
<?php $__env->startSection("konten"); ?>
<h4 class="cat-title">Berita</h4>
<?php $__currentLoopData = \App\Helpers\BeritaHelper::get_limit(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita_new): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php
$gambar = \App\Helpers\BeritaHelper::get_gambar_berita($berita_new->isi);
$kategori_id = base64_encode($berita_new->kategori);
$kategori_label = strtolower(str_replace(" ", "-", $berita_new->kategori));
$berita_label = strtolower(str_replace(" ", "-", $berita_new->judul));

?>
<div class="single-latest-post row align-items-center">
  <div class="col-lg-5 post-left">
    <div class="feature-img relative">
      <div class="overlay overlay-bg"></div>
      <img class="img-fluid" <?php if(!empty($gambar)): ?> src="https://iaiddimangkoso.ac.id/<?php echo e($gambar); ?>" <?php else: ?> src="<?php echo e(asset('images/DDI.png')); ?>" <?php endif; ?> alt="">
    </div>
    <ul class="tags">
      <li><a href="<?php echo e(route('kategori.berita',['kategori_id' => $kategori_id])); ?>"> <?php echo e($berita_new->kategori); ?></a></li>
    </ul>
  </div>
  <div class="col-lg-7 post-right">
    <a href="<?php echo e(route('berita.detail',['berita_id' => $berita_new->id_berita,'berita_judul' => $berita_label])); ?>">
      <h4><?php echo e($berita_new->judul); ?></h4>
    </a>
    <ul class="meta">
      <li><a href="#"><span class="lnr fa fa-user"></span>Admin</a></li>
      <li><a href="#"><span class="fa fa-calendar"></span> <?php echo e(\App\Helpers\BeritaHelper::tgl_indo($berita_new->tgl_update)); ?></a></li>
      <li><a href="#"><span class="lnr fa fa-clock-o"></span> <?php echo e(\App\Helpers\BeritaHelper::jam_indo($berita_new->tgl_update)); ?></a></li>
    </ul>
    <p class="excert">
      <?php echo e(\App\Helpers\BeritaHelper::deskripsi_limit($berita_new->isi,150)); ?>

    </p>
  </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<div class="col-lg-12 ad-widget-wrap mt-30 mb-30">
  <div class="load-more">
    <a href="<?php echo e(route('berita')); ?>" class="primary-btn">Load More Posts</a>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("template.front.index", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lembaga_iaiddimangkoso\resources\views/front/beranda.blade.php ENDPATH**/ ?>