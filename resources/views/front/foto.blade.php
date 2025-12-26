@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | GALERI FOTO")
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> Galeri Foto
@endsection
@section("konten")
<div id="info" class="content-wrap">
	<h3>Galeri Foto</h3>
	<div id="galeriFoto" class="row text-center text-lg-left">
			@php $posisi=1; @endphp
			@foreach($data as $foto)
		<div class="single-latest-post col-lg-4 post-left">
			<div class="feature-img relative">
				<div class="overlay overlay-bg"></div>
				<img id="myImg{{ $posisi }}" onclick="ShowDetail('myImg{{ $posisi }}','myModal')" class="img-fluid" style="width: 400px; height:150px" src="{{ asset('storage/foto/') }}/{{ $foto->gambar }}" alt="{{ $foto->kategori }}">
			</div>
		</div>
		@php $posisi++; @endphp
		@endforeach
	</div>
	<div class="navigation-wrap justify-content-between d-flex">
			{!! $prev !!}
			{!! $next !!}
	</div>
</div>

<div id="myModal" class="modal">
	<span class="close" onclick="Modal('hide','myModal')">&times;</span>
  	<img class="modal-content" id="img">
  	<div id="caption"></div>
</div>

@endsection
@section('script')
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
@endsection