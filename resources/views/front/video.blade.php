@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | GALERI VIDEO")
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> Galeri Video
@endsection
@section("konten")
<div id="info" class="content-wrap">
	<h3>Galeri Video</h3>
	<div  class="row text-center text-lg-left">
			@php $posisi=1; @endphp
			@foreach($data as $video)
			@php
				$split = explode("=",$video->link);
				$keys = $split[1];

			@endphp
		<div class="col-md-6">
			<iframe width="100%" height="315" src="https://www.youtube.com/embed/{{ $keys }}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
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