@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | BERANDA")
@section("slide")
<!-- {{ \App\Helpers\SlideHelper::total() }} -->
<div class="col-lg-8 top-post-left">
  <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
    @for($i=0; $i < \App\Helpers\SlideHelper::total(); $i++)	
    @if($i == 0)
      	<li data-target='#carouselExampleIndicators' data-slide-to='{{ $i }}' class='active'></li>
    @else
    	<li data-target='#carouselExampleIndicators' data-slide-to='{{ $i }}'></li>
    @endif
    @endfor
    </ol>
    <div class="carousel-inner">
    @php $posisi =0; @endphp
    @foreach(\App\Helpers\SlideHelper::berurut() as $slider)
      <div class='carousel-item @if($posisi == 0) active @endif'>
        <img class='d-block w-100' src="{{ asset('storage/slide/') }}/{{ $slider->gambar }}" alt='Slide {{ $posisi }}'>
        <div class='carousel-caption d-none d-md-block'>
          <h5>{{ $slider->nama_slide }}</h5>
          <p>{{ $slider->deskripsi }}</p>
        </div>
      </div>
     @php $posisi++; @endphp
    @endforeach
    </div>
    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

<!-- Latest news -->
<div class="col-lg-4 top-post-right">
  @php $posisi=0; @endphp
  @foreach(\App\Helpers\BeritaHelper::get_limit(2) as $berita_slider)
  @php 
      $mt = $posisi==0  ? "" : "mt-10"; 
      $gambar = \App\Helpers\BeritaHelper::get_gambar_berita($berita_slider->isi);
      $berita_label = strtolower(str_replace(" ", "-", $berita_slider->judul));
  @endphp
  <div class='single-top-post {{ $mt }}'>
      <div class='feature-image-thumb relative'>
          <div class='overlay overlay-bg'></div>
          <img style='height: 216px' @if(!empty($gambar)) src="https://iaiddimangkoso.ac.id/{{ $gambar }}" @else src="{{ asset('images/DDI.png') }}" @endif class='img-fluid'  alt=''>
      </div>
      <div class='top-post-details'>
          <a href="{{ route('berita.detail',['berita_id' => $berita_slider->id_berita,'berita_judul' => $berita_label]) }}">
              <h4>{{ $berita_slider->judul }}</h4>
          </a>
          <ul class='meta'>
              <li><a href='#'><span class='fa fa-user'></span> Admin</a></li>
              <li><a href='#'><span class='fa fa-calendar'> {{ \App\Helpers\BeritaHelper::tgl_indo($berita_slider->tgl_update) }}</span></a></li>
              <li><a href="{{ route('kategori.berita',['kategori_id' => base64_encode($berita_slider->kategori)]) }}"><span class='fa fa-tags'></span> {{ $berita_slider->kategori }}</a></li>
          </ul>
      </div>
    </div>
  @php $posisi++; @endphp
  @endforeach
</div>
@endsection
@section("page-header")
Home
@endsection
@section("konten")
<h4 class="cat-title">Berita</h4>
@foreach(\App\Helpers\BeritaHelper::get_limit(10) as $berita_new)
@php
$gambar = \App\Helpers\BeritaHelper::get_gambar_berita($berita_new->isi);
$kategori_id = base64_encode($berita_new->kategori);
$kategori_label = strtolower(str_replace(" ", "-", $berita_new->kategori));
$berita_label = strtolower(str_replace(" ", "-", $berita_new->judul));

@endphp
<div class="single-latest-post row align-items-center">
  <div class="col-lg-5 post-left">
    <div class="feature-img relative">
      <div class="overlay overlay-bg"></div>
      <img class="img-fluid" @if(!empty($gambar)) src="https://iaiddimangkoso.ac.id/{{ $gambar }}" @else src="{{ asset('images/DDI.png') }}" @endif alt="">
    </div>
    <ul class="tags">
      <li><a href="{{ route('kategori.berita',['kategori_id' => $kategori_id]) }}"> {{ $berita_new->kategori }}</a></li>
    </ul>
  </div>
  <div class="col-lg-7 post-right">
    <a href="{{ route('berita.detail',['berita_id' => $berita_new->id_berita,'berita_judul' => $berita_label]) }}">
      <h4>{{ $berita_new->judul; }}</h4>
    </a>
    <ul class="meta">
      <li><a href="#"><span class="lnr fa fa-user"></span>Admin</a></li>
      <li><a href="#"><span class="fa fa-calendar"></span> {{ \App\Helpers\BeritaHelper::tgl_indo($berita_new->tgl_update) }}</a></li>
      <li><a href="#"><span class="lnr fa fa-clock-o"></span> {{ \App\Helpers\BeritaHelper::jam_indo($berita_new->tgl_update) }}</a></li>
    </ul>
    <p class="excert">
      {{ \App\Helpers\BeritaHelper::deskripsi_limit($berita_new->isi,150) }}
    </p>
  </div>
</div>
@endforeach
<div class="col-lg-12 ad-widget-wrap mt-30 mb-30">
  <div class="load-more">
    <a href="{{ route('berita') }}" class="primary-btn">Load More Posts</a>
  </div>
</div>
@endsection