<style>
.search-widget .form-control {
    height: 48px;
    border-radius: 6px 0 0 6px;
}

.search-widget .btn {
    height: 48px;
    border-radius: 0 6px 6px 0;
    padding: 0 20px;
    font-weight: 600;
}
</style>
<div class="single-sidebar-widget most-popular-widget">
	<h6 class="title">Cari Berita</h6>
	<form action="<?php echo e(route('berita')); ?>" method="GET" class="search-form">
        <div class='input-group'>
        <input 
            type="text" 
            name="q" 
            class="form-control"
            placeholder="Cari judul berita..."
            value="<?php echo e(request('q')); ?>"
        >
        
        <button type="submit" class="btn btn-success w-100 mt-2">
             <i class="fa fa-search"></i> Cari
        </button>
        
        </div>
    </form>
	
</div>
<div class="single-sidebar-widget most-popular-widget">
	<h6 class="title">Layanan</h6>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href='https://siakad.iaiddimangkoso.ac.id/'><h6>SIAKAD</h6></a></div>
	</div>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href='https://pmb.iaiddimangkoso.ac.id/'><h6>PMB-Online</h6></a></div>
	</div>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href='http://e-journal.iaiddimangkoso.ac.id'><h6>Risalah Addariyah</h6></a></div>
	</div>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href='https://epustaka.iaiddimangkoso.ac.id/'><h6>E-Pustaka</h6></a></div>
	</div>
</div>
<div class="single-sidebar-widget most-popular-widget">
	<h6 class="title">E-JURNAL</h6>
	<?php if(config('app.site_flag') == "tarbiyah"): ?>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href="<?php echo e(route('e_jurnal',['jurnal_id'=>'MA==', 'jurnal_name' => 'e-jurnal-pai'])); ?>"><h6>Pendidikan Agama Islam</h6></a></div>
	</div>
	<?php endif; ?>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href="<?php echo e(route('e_jurnal',['jurnal_id'=>'MQ==', 'jurnal_name' => 'e-jurnal-as'])); ?>"><h6>AS</h6></a></div>
	</div>
	<?php if(config('app.site_flag') == "tarbiyah"): ?>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href="<?php echo e(route('e_jurnal',['jurnal_id'=>'Mg==', 'jurnal_name' => 'e-jurnal-pba'])); ?>"><h6>Pendidikan Bahasa Arab</h6></a></div>
	</div>
	<?php endif; ?>
	<?php if(config('app.site_flag') == "syariah"): ?>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a target='_blank' href="<?php echo e(route('e_jurnal',['jurnal_id'=>'Mw==', 'jurnal_name' => 'e-jurnal-ekonomi-syariah'])); ?>"><h6>Ekonomi Syariah</h6></a></div>
	</div>
	<?php endif; ?>
	<div class="single-list flex-row d-flex">
	    <div class="thumb">
		    <span class="fa fa-tags"></span>
	    </div>
	    <div class="details"><a href="<?php echo e(route('e_jurnal',['jurnal_id'=>'NA==', 'jurnal_name' => 'e-jurnal-kpi'])); ?>"><h6>KPI</h6></a</div>
	</div>
</div>

<?php 
	$side_video = \App\Helpers\GaleriHelper::veiode_update();
	$split_link = explode("=",$side_video->link);
	$key = $split_link[1];

?>
<div class="single-sidebar-widget editors-pick-widget">
	<h6 class="title">Video</h6>
	<div class="editors-pick-post">
		<div class="feature-img-wrap relative">
			<div class="feature-img relative">
				<div class="overlay overlay-bg"></div>
				<!--<img class="img-fluid" src="img/e1.jpg" alt="">-->
				<div class="embed-responsive embed-responsive-16by9">
					<iframe width="560" height="315" src="https://www.youtube.com/embed/<?php echo e($key); ?>" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
				</div>
			</div>
		</div>
		<div>
			<h4 class="mt-20"><?php echo e($side_video->nama_video); ?> </h4>
		</div>
	</div>
</div>
<?php if(\App\Helpers\PengumumanHelper::total() > 0): ?>
<div class="single-sidebar-widget most-popular-widget">
	<h6 class="title">Pengumuman</h6>
	<?php $__currentLoopData = \App\Helpers\PengumumanHelper::get_limit(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $side_pengumuman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	<div class="single-list flex-row d-flex">
		<div class="thumb">
			<span class="fa fa-tags"></span>
		</div>
		<div class="details">
			<a href="<?php echo e(route('pengumuman.detail',['id' => base64_encode($side_pengumuman->id_pengumuman)])); ?>">
				<h6><?php echo e($side_pengumuman->judul); ?></h6>
			</a>
			
		</div>
	</div>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
<?php if(\App\Helpers\ArtikelHelper::total() > 0): ?>
<div class="single-sidebar-widget most-popular-widget">
	<h6 class="title">Artikel Terkini</h6>
	<?php $__currentLoopData = \App\Helpers\ArtikelHelper::get_limit(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $side_artikel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	<?php
		$gambar = \App\Helpers\ArtikelHelper::get_gambar($side_artikel->isi);
		$kategori_id = base64_encode($side_artikel->kategori);
		$artikel_label = strtolower(str_replace(" ", "-", $side_artikel->judul));
	?>
	<div class="single-list flex-row d-flex">
		<div class="thumb">
			<img <?php if(!empty($gambar)): ?> src="https://iaiddimangkoso.ac.id/<?php echo e($gambar); ?>" <?php else: ?> src="<?php echo e(asset('images/DDI.png')); ?>" <?php endif; ?> alt='' style="max-width:100px">
		</div>
		<div class="details">
			<a href="<?php echo e(route('artikel.detail',['id' => base64_encode($side_artikel->id_artikel),'judul' => $artikel_label])); ?>">
				<h6><?php echo e(\App\Helpers\ArtikelHelper::judul_limit($side_artikel->judul,50)); ?></h6>
			</a>
			<ul class="meta">
				<li><a href=""><span class="fa fa-calendar"></span> <?php echo e(\App\Helpers\ArtikelHelper::tgl_indo($side_artikel->tgl_update)); ?></a></li>
				<li><a href="<?php echo e(route('kategori.artikel',['kategori_id' => $kategori_id])); ?>"><span class="fa fa-tags"></span> <?php echo e($side_artikel->kategori); ?></a></li>
			</ul>
		</div>
	</div>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>


<?php /**PATH C:\laragon\www\lembaga_iaiddimangkoso\resources\views/template/front/sidebar.blade.php ENDPATH**/ ?>