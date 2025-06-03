@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | LEMBAGA ".$data->kategori)
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> Lembaga  <span class='fa fa-angle-right'></span> {{ $data->kategori }}
@endsection
@section("konten")
<div class="content-wrap">
  <h3>{{ $data->judul }}</h3>
  <br>
  {!! \App\Helpers\BeritaHelper::customImgSrc($data->deskripsi) !!}
</div>
@endsection