<div class="container main-menu" id="main-menu">
	<div class="row align-items-center justify-content-between">
		<nav id="nav-menu-container">
			<ul class="nav-menu">
				<li class="menu-active"><a href="{{ route('beranda') }}">Beranda</a></li>
				@if(\App\Helpers\MenuHelper::profil_cek())
				<li class="menu-has-children"><a href="">Profil</a>
					<ul>
						@foreach(\App\Helpers\MenuHelper::profils() as $profil)
						@php $profil_id = base64_encode($profil->kategori); @endphp
						<li><a href="{{ route('profil',['id' => $profil_id]) }}">{{ $profil->kategori }}</a></li>
						@endforeach
					</ul>
				</li>
				@endif
				@if(\App\Helpers\MenuHelper::program_studi_cek())
				<li class="menu-has-children"><a href="">Program Studi</a>
					<ul>
						@foreach(\App\Helpers\MenuHelper::program_studis() as $program_studi)
						@php $program_studi_id = base64_encode($program_studi->kategori); @endphp
						<li><a href="{{ route('program_studi',['id' => $program_studi_id]) }}">{{ $program_studi->kategori }}</a></li>
						@endforeach
					</ul>
				</li>
				@endif
				<li class="menu-has-children"><a href="#">Jurnal</a>
					<ul>
						<li class="menu-has-children"><a href="#">E-JURNAL</a>
						    <ul>
						        <li><a href="{{ route('e_jurnal',['jurnal_id'=>'MA==', 'jurnal_name' => 'e-jurnal-pai']) }}">PAI</a></li>
						        <li><a href="{{ route('e_jurnal',['jurnal_id'=>'MQ==', 'jurnal_name' => 'e-jurnal-as']) }}">AS</a></li>
						        <li><a href="{{ route('e_jurnal',['jurnal_id'=>'Mg==', 'jurnal_name' => 'e-jurnal-pba']) }}">PBA</a></li>
						        <li><a href="{{ route('e_jurnal',['jurnal_id'=>'Mw==', 'jurnal_name' => 'e-jurnal-ekonomi-syariah']) }}">EKONOMI SYARIAH</a></li>
						        <li><a href="{{ route('e_jurnal',['jurnal_id'=>'NA==', 'jurnal_name' => 'e-jurnal-kpi']) }}">KPI</a></li>
        						
						    </ul>
						</li>
						<li class="menu-active"><a href="http://e-journal.staisddimangkoso.ac.id" target='_blank'>RISALAH ADDARIYAH</a></li>
						
					</ul>
				</li>
				@if(\App\Helpers\MenuHelper::akademik_cek())
				<li class="menu-has-children"><a href="">Akademik</a>
					<ul>
						@foreach(\App\Helpers\MenuHelper::akademiks() as $akademik)
						@php $akademik_id = base64_encode($akademik->kategori); @endphp
						<li><a href="{{ route('akademik',['id' => $akademik_id]) }}">{{ $akademik->kategori }}</a></li>
						@endforeach
					</ul>
				</li>
				@endif
				@if(\App\Helpers\MenuHelper::kemahasiswaan_cek())
				<li class="menu-has-children"><a href="">Kemahasiswaan</a>
					<ul>
						@foreach(\App\Helpers\MenuHelper::kemahasiswaans() as $kemahasiswaan)
						@php $kemahasiswaan_id = base64_encode($kemahasiswaan->kategori); @endphp
						<li><a href="{{ route('kemahasiswaan',['id' => $kemahasiswaan_id]) }}">{{ $kemahasiswaan->kategori }}</a></li>
						@endforeach
					</ul>
				</li>
				@endif
				@if(\App\Helpers\MenuHelper::lembaga_cek())
				<li class="menu-has-children"><a href="">Lembaga</a>
					<ul>
						@foreach(\App\Helpers\MenuHelper::lembagas() as $lembaga)
						@php $lembaga_id = base64_encode($lembaga->kategori); @endphp
						<li><a href="{{ route('lembaga',['id' => $lembaga_id]) }}">{{ $lembaga->kategori }}</a></li>
						@endforeach
					</ul>
				</li>
				@endif
				

				<li class="menu-has-children"><a href="#">Galeri</a>
					<ul>
						<li><a href="{{ route('foto') }}">Foto</a></li>
						<li><a href="{{ route('video') }}">Video</a></li>
					</ul>
				</li>
				<li><a href="{{ route('download') }}">Download</a></li>
				<li><a href="#">Kontak</a></li>
			</ul>
		</nav><!-- #nav-menu-container -->
		
	</div>
</div>