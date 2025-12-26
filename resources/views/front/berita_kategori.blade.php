@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | KATEGORI BERITA ".base64_decode($kategori))
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> <a href="{{ route('berita') }}">Berita </a> <span class='fa fa-angle-right'></span> {{ base64_decode($kategori) }}
@endsection
@section("konten")
<h4 class="cat-title">Berita</h4>
@foreach($data as $berita)
@php
$gambar = \App\Helpers\BeritaHelper::get_gambar_berita($berita->isi);
$kategori_id = base64_encode($berita->kategori);
$kategori_label = strtolower(str_replace(" ", "-", $berita->kategori));
$berita_label = strtolower(str_replace(" ", "-", $berita->judul));

@endphp
<div class="single-latest-post row align-items-center">
  <div class="col-lg-5 post-left">
    <div class="feature-img relative">
      <div class="overlay overlay-bg"></div>
      <img class="img-fluid" @if(!empty($gambar)) src="https://iaiddimangkoso.ac.id/{{ $gambar }}" @else src="{{ asset('images/DDI.png') }}" @endif alt="">
    </div>
    <ul class="tags">
      <li><a href="{{ route('kategori.berita',['kategori_id' => $kategori_id,'kategori_label' => $kategori_label]) }}"> {{ $berita->kategori }}</a></li>
    </ul>
  </div>
  <div class="col-lg-7 post-right">
    <a href="{{ route('berita.detail',['berita_id' => $berita->id_berita,'berita_judul' => $berita_label]) }}">
      <h4>{{ $berita->judul; }}</h4>
    </a>
    <ul class="meta">
      <li><a href="#"><span class="lnr fa fa-user"></span>Admin</a></li>
      <li><a href="#"><span class="fa fa-calendar"></span> {{ \App\Helpers\BeritaHelper::tgl_indo($berita->tgl_update) }}</a></li>
      <li><a href="#"><span class="lnr fa fa-clock-o"></span> {{ \App\Helpers\BeritaHelper::jam_indo($berita->tgl_update) }}</a></li>
    </ul>
    <p class="excert">
      {{ \App\Helpers\BeritaHelper::deskripsi_limit($berita->isi,150) }}
    </p>
  </div>
</div>
@endforeach
<div class="navigation-wrap justify-content-between d-flex">
  {!! $prev !!}
  {!! $next !!}
  
</div>
@endsection