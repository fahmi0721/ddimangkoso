@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | ARTIKEL")
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> <a href="{{ route('berita') }}">Artikel </a> <span class='fa fa-angle-right'></span> {{ $data->judul }}
@endsection
@section("konten")
<div class="content-wrap">
  <h3>{{ $data->judul }}</h3>
  <ul class="meta pb-20">
    <li><a href='#'><span class='fa fa-user'></span> Admin</a></li>
      <li><a href='#'><span class='fa fa-calendar'> {{ \App\Helpers\BeritaHelper::tgl_indo($data->tgl_update) }}</span></a></li>
      <li><a href="{{ route('kategori.artikel',['kategori_id' => base64_encode($data->kategori)]) }}"><span class='fa fa-tags'></span> {{ $data->kategori }}</a></li>
  </ul>
  {!! \App\Helpers\BeritaHelper::customImgSrc($data->isi) !!}
</div>
@endsection