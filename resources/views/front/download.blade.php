@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | DOWNLOAD")
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> Download
@endsection
@section("konten")
<div id="download" class="content-wrap">
	<h3>Download</h3>
	<div class="col-lg-12 d-flex flex-column address-wrap">
			@php $posisi=1; @endphp
			@foreach($data as $download)
				<div class="single-contact-address d-flex flex-row">
					<div class="icon">
						<a target="_blank" href="{{ asset('storage/download/'. $download->file) }}"><span class="fa fa-download"></span>&nbsp;</a>
						<!-- <a target="_blank" href="{{ storage_path('app/download/'. $download->file) }}"><span class="fa fa-download"></span>&nbsp;</a> -->
					</div>
					<div class="contact-details">
						<h5>{{ $download->nama_file }}</h5>
						<p>{{ $download->deskripsi }}</p>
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


@endsection
@section('script')

@endsection