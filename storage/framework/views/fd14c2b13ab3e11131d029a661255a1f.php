<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
		<!-- Mobile Specific Meta -->
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- Favicon-->
		<link rel="shortcut icon" href="https://iaiddimangkoso.ac.id/images/logo.ico">
		<!-- Author Meta -->
		<meta name="author" content="IAI DDI MANGKOSO">
		<!-- Meta Description -->
		<meta name="description" content="IAI DDI MANGKOSO">
		<!-- Meta Keyword -->
		<meta name="keywords" content="stai,sekolah,tinggi,agama.islam,mangkoso,barru,kabupaten,dikti,fahmi,idrus">
		<!-- meta character set -->
		<meta charset="UTF-8">
		<!-- Site Title -->
		<title><?php echo $__env->yieldContent('page-title'); ?></title>
		<!--<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
		
		CSS
		============================================= -->
		<link rel="stylesheet" href="https://iaiddimangkoso.ac.id/template/purple/vendors/font-awesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="https://iaiddimangkoso.ac.id/template/front/css/bootstrap.css">
		<link rel="stylesheet" href="https://iaiddimangkoso.ac.id/template/front/css/magnific-popup.css">
		<link rel="stylesheet" href="https://iaiddimangkoso.ac.id/template/front/css/owl.carousel.css">
		<link rel="stylesheet" href="https://iaiddimangkoso.ac.id/template/front/css/jquery-ui.css">
		<link rel="stylesheet" href="https://iaiddimangkoso.ac.id/template/front/css/main.css">
		
	</head>
	<body>
		<header>
			<div class="header-top">
				<div class="container">
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-6 col-6 header-top-left no-padding">
							<ul>
								<li><a href="#"><i class="fa fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa fa-twitter"></i></a></li>
								<li><a href="#"><i class="fa fa-dribbble"></i></a></li>
								<li><a href="#"><i class="fa fa-behance"></i></a></li>
							</ul>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6 col-6 header-top-right no-padding">
							<ul>
								<li style="color: white;"><span class="fa fa-phone"></span><span> 081342554478 | 085299947796</span></li>
								<li style="color: white;"><span class="fa fa-envelope"></span><span> info@Iaiddimangkoso.ac.id</span></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div style="" class="">
				<div class="container"><div class='row'>
				    <img src="https://iaiddimangkoso.ac.id/images/header.png" style='width:100%' ></div>
					
					</div>
				</div>
			</div>
			<?php echo $__env->make('template.front.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
			
		</header>
		
		<div class="site-main-container">
			
			<section class="top-post-area pt-10">
				<div class="container no-padding">
					<div class="row small-gutters">
							<?php echo $__env->yieldContent('slide'); ?>
						<div class="col-lg-12">
							<div class="news-tracker-wrap">
								<p style="margin-bottom: 0px;">
									<?php echo $__env->yieldContent('page-header'); ?>
									
								</p>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section class="latest-post-area pb-120">
				<div class="container no-padding">
					<div class="row">
						<div class="col-lg-8 post-list">
							<div class="latest-post-wrap">
								<?php echo $__env->yieldContent('konten'); ?>
							</div>
							
						</div>
						<div class="col-lg-4">
							<div class="sidebars-area">
								<?php echo $__env->make('template.front.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
							</div>
						</div>
					</div>
				</section>
			</div>
			
			<!-- start footer Area -->
			<footer class="footer-area section-gap">
				<div class="container">
					<div class="row">
						<div class="col-lg-5 col-md-12 single-footer-widget">
							<h4>Lokasi</h4>
							<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d1612.705439921319!2d119.62410817943922!3d-4.264732328246981!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1730887560201!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
						</div>

						<div class="col-lg-4 col-md-12 single-footer-widget">
							<h4>Kontak</h4>
							<ul>
								<li><p style="color: white;"><span class="fa fa-phone"></span> 081342554478 | 085299947796</p></li>
								<li><p style="color: white;"><span class="fa fa-envelope"></span> info@iaiddimangkoso.ac.id</p></li>
								<li><p style="color: white;"><span class="fa fa-map-marker"></span> Jln.  AG. H. Abdurrahman Ambo Dalle No. 28  Mangkoso  Kab.Barru - Sulawesi Selatan, 90752</p></li>
							</ul>
						</div>
						<div class="col-lg-3 col-md-12 single-footer-widget">
							<h4>Galeri</h4>
							<ul class="instafeed d-flex flex-wrap">
								<?php $__currentLoopData = \App\Helpers\GaleriHelper::get_limit(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<li><img  src="<?php echo e(asset('storage/foto/')); ?>/<?php echo e($foto->gambar); ?>"  style='width:50px;height: 50px;'></li>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</ul>
						</div>
					</div>
					<div class="footer-bottom row align-items-center">
						<p class="footer-text m-0 col-lg-8 col-md-12"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
						Copyright &copy; <script>document.write(new Date().getFullYear());</script> All rights reserved | Created By Fahmi Idrus 
						<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
						<div class="col-lg-4 col-md-12 footer-social">
							<a href="#"><i class="fa fa-facebook"></i></a>
							<a href="#"><i class="fa fa-twitter"></i></a>
							<a href="#"><i class="fa fa-dribbble"></i></a>
							<a href="#"><i class="fa fa-behance"></i></a>
						</div>
					</div>
				</div>
			</footer>
			<!-- End footer Area -->
			<script src="https://iaiddimangkoso.ac.id/template/front/js/vendor/jquery-2.2.4.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/vendor/bootstrap.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/easing.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/hoverIntent.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/superfish.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/jquery.ajaxchimp.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/jquery.magnific-popup.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/mn-accordion.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/jquery-ui.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/jquery.nice-select.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/owl.carousel.min.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/mail-script.js"></script>
			<script src="https://iaiddimangkoso.ac.id/template/front/js/main.js"></script>
			<script>
			    $(document).ready(function(){
                    $("div.content-wrap").find("img.img-responsive").attr("width","100%").attr("height","auto");
                });
			</script>
			<?php echo $__env->yieldContent("script"); ?>

		</body>
	</html><?php /**PATH C:\laragon\www\lembaga_iaiddimangkoso\resources\views/template/front/index.blade.php ENDPATH**/ ?>