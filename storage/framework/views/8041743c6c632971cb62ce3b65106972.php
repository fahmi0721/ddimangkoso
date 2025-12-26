<div class="container main-menu" id="main-menu">
	<div class="row align-items-center justify-content-between">
		<nav id="nav-menu-container">
			<ul class="nav-menu">
				<li class="menu-active"><a href="<?php echo e(route('beranda')); ?>">Beranda</a></li>
				<?php if(\App\Helpers\MenuHelper::profil_cek()): ?>
				<li class="menu-has-children"><a href="">Profil</a>
					<ul>
						<?php $__currentLoopData = \App\Helpers\MenuHelper::profils(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<?php $profil_id = base64_encode($profil->kategori); ?>
						<?php if(Auth::check()): ?>
                            <li><a href="<?php echo e(route('profil',['id' => $profil_id])); ?>"><?php echo e($profil->kategori); ?></a></li>
                        <?php else: ?>
                            <?php if($profil->publish == 1): ?>
                                <li><a href="#"><?php echo e($profil->kategori); ?></a></li>
                            <?php else: ?>
                                <li><a href="<?php echo e(route('profil',['id' => $profil_id])); ?>"><?php echo e($profil->kategori); ?></a></li>
                            <?php endif; ?>
                        <?php endif; ?>
						    
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
				</li>
				<?php endif; ?>
				<?php if(\App\Helpers\MenuHelper::program_studi_cek()): ?>
				<?php
				$data_fakultas = ['tarbiyah' => "Tarbiyah","syariah" => "Syariah"];
				?>
				<li class="menu-has-children"><a href="">Fakultas</a>
					<ul>
					    
						<?php $__currentLoopData = \App\Helpers\MenuHelper::fakultas(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fakultas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						    <li class="menu-has-children"><a href="#"><?php echo e($data_fakultas[$fakultas->fakultas]); ?></a>
						        <ul>
						            <?php $__currentLoopData = \App\Helpers\MenuHelper::program_studis($fakultas->fakultas); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program_studi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						                <?php $program_studi_id = base64_encode($program_studi->kategori); ?>
                						<li><a href="<?php echo e(route('program_studi',['id' => $program_studi_id])); ?>"><?php echo e($program_studi->kategori); ?></a></li>
                					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						        </ul>
						    </li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						
					</ul>
				</li>
				<?php endif; ?>
				
				<?php if(\App\Helpers\MenuHelper::akademik_cek()): ?>
				<li class="menu-has-children"><a href="">Akademik</a>
					<ul>
						<?php $__currentLoopData = \App\Helpers\MenuHelper::akademiks(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $akademik): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<?php $akademik_id = base64_encode($akademik->kategori); ?>
						<li><a href="<?php echo e(route('akademik',['id' => $akademik_id])); ?>"><?php echo e($akademik->kategori); ?></a></li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
				</li>
				<?php endif; ?>
				<?php if(\App\Helpers\MenuHelper::kemahasiswaan_cek()): ?>
				<li class="menu-has-children"><a href="">Kemahasiswaan</a>
					<ul>
						<?php $__currentLoopData = \App\Helpers\MenuHelper::kemahasiswaans(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kemahasiswaan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<?php $kemahasiswaan_id = base64_encode($kemahasiswaan->kategori); ?>
						<li><a href="<?php echo e(route('kemahasiswaan',['id' => $kemahasiswaan_id])); ?>"><?php echo e($kemahasiswaan->kategori); ?></a></li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
				</li>
				<?php endif; ?>
				<?php if(\App\Helpers\MenuHelper::lembaga_cek(config('app.site_flag'))): ?>
				<?php 
					$lembaga = \App\Helpers\MenuHelper::lembaga_kategori(config('app.site_flag'));
					$lembaga_id = base64_encode($lembaga->kategori);
				?>
				<li><a href="<?php echo e(route('lembaga',['id' => $lembaga_id])); ?>">Tentang Kami</a></li>
				<?php endif; ?>
				

				<li class="menu-has-children"><a href="#">Galeri</a>
					<ul>
						<li><a href="<?php echo e(route('foto')); ?>">Foto</a></li>
						<li><a href="<?php echo e(route('video')); ?>">Video</a></li>
					</ul>
				</li>
				<li><a href="<?php echo e(route('download')); ?>">Download</a></li>
				<li><a href="<?php echo e(route('visitasi')); ?>">Dokumen Akreditasi</a></li>
				<!--<li><a href="#">Kontak</a></li>-->
			</ul>
		</nav><!-- #nav-menu-container -->
		
	</div>
</div><?php /**PATH C:\laragon\www\lembaga_iaiddimangkoso\resources\views/template/front/menu.blade.php ENDPATH**/ ?>