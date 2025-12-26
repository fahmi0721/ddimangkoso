@extends("template.front.index")
@php $judul = array("E-JURNAL PAI","E-JURNAL AS","E-JURNAL PBA","E-JURNAL EKONOMI SYARIAH", "E-JURNAL KPI") @endphp
@section("page-title", "IAI DDI MANGKOSO BARRU | E-JURNAL ".$judul[base64_decode($jurnal_id)])
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> E-Jurnal  <span class='fa fa-angle-right'></span> {{ $judul[base64_decode($jurnal_id)] }}
@endsection
@section("konten")
<div id="info" class="content-wrap">
	<h3>{{ $judul[base64_decode($jurnal_id)] }}</h3>
	<hr>
	<br>
    @foreach($data as $jurnal_data)
      @if($jurnal_data->studi == "D3")
        @php $jurnal_data->studi = "Scopus/Sinta 1"; @endphp
      @elseif($jurnal_data->studi == "D4")
        @php $jurnal_data->studi = "Scopus/Sinta 2"; @endphp
      @endif
      <a href="{{ $jurnal_data->link }}" target='_blank'>{{ $jurnal_data->nama_dosen }}: {{ $jurnal_data->nama_jurnal }}</a> [{{ $jurnal_data->studi }}] <br>
    @endforeach
	
</div>
@endsection