@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | PENGUMUMAN ".$data->judul)
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> Pengumuman  <span class='fa fa-angle-right'></span> {{ $data->judul }}
@endsection
@section("konten")
<div id="info" class="content-wrap">
	<h3>{{ $data->judul }}</h3>
	<br>
  {!! \App\Helpers\BeritaHelper::customImgSrc($data->deskripsi) !!}
</div>
@endsection