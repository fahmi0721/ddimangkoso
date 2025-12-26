<?php $__env->startSection("page-title", "IAI DDI MANGKOSO BARRU | GALERI FOTO"); ?>
<?php $__env->startSection("page-header"); ?>
<a href="<?php echo e(route('beranda')); ?>">Home </a>  <span class='fa fa-angle-right'></span> Galeri Foto
<?php $__env->stopSection(); ?>
<?php $__env->startSection("konten"); ?>
<div id="info" class="content-wrap">
	<h3>Galeri Foto</h3>
	<div id="galeriFoto" class="row text-center text-lg-left">
			<?php $posisi=1; ?>
			<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<div class="single-latest-post col-lg-4 post-left">
			<div class="feature-img relative">
				<div class="overlay overlay-bg"></div>
				<img id="myImg<?php echo e($posisi); ?>" onclick="ShowDetail('myImg<?php echo e($posisi); ?>','myModal')" class="img-fluid" style="width: 400px; height:150px" src="<?php echo e(asset('storage/foto/')); ?>/<?php echo e($foto->gambar); ?>" alt="<?php echo e($foto->kategori); ?>">
			</div>
		</div>
		<?php $posisi++; ?>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	</div>
	<div class="navigation-wrap justify-content-between d-flex">
			<?php echo $prev; ?>

			<?php echo $next; ?>

	</div>
</div>

<div id="myModal" class="modal">
	<span class="close" onclick="Modal('hide','myModal')">&times;</span>
  	<img class="modal-content" id="img">
  	<div id="caption"></div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script>
function ShowDetail(objImg,objModal){
    Modal("show",objModal);
    var img = document.getElementById(objImg);
    var modalImg = document.getElementById("img");
    var captionText = document.getElementById("caption");
    modalImg.src = img.src;
    captionText.innerHTML = img.alt;
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("template.front.index", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lembaga_iaiddimangkoso\resources\views/front/foto.blade.php ENDPATH**/ ?>