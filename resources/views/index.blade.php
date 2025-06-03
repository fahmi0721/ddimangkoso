@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | Dashboard")
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="fa fa-dashboard"></i>
    </span> Dashboard
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">Dashboard </li>
    </ul>
    </nav>
</div>
@endsection

@section('konten')

<div class="col-12 grid-margin">
    <div class="card card-statistics">
        <div class="row">
        <div class="card-col col-xl-3 col-lg-3 col-md-3 col-6 border-right">
            <div class="card-body">
            <div class="d-flex align-items-center justify-content-center flex-column flex-sm-row">
                <i class="fa fa-user-o text-primary me-0 me-sm-4 icon-lg"></i>
                <div class="wrapper text-center text-sm-left">
                <p class="card-text mb-0">Pengunjung Hari Ini</p>
                <div class="fluid-container">
                    <h3 class="mb-0 font-weight-medium">{{ $countToday }}</h3>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="card-col col-xl-3 col-lg-3 col-md-3 col-6 border-right">
            <div class="card-body">
            <div class="d-flex align-items-center justify-content-center flex-column flex-sm-row">
                <i class="fa fa-user-o text-primary me-0 me-sm-4 icon-lg"></i>
                <div class="wrapper text-center text-sm-left">
                <p class="card-text mb-0">Pengunjung Bulan Ini</p>
                <div class="fluid-container">
                    <h3 class="mb-0 font-weight-medium">{{ $countMonth }}</h3>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="card-col col-xl-3 col-lg-3 col-md-3 col-6 border-right">
            <div class="card-body">
            <div class="d-flex align-items-center justify-content-center flex-column flex-sm-row">
                <i class="fa fa-user-o text-primary me-0 me-sm-4 icon-lg"></i>
                <div class="wrapper text-center text-sm-left">
                <p class="card-text mb-0">Pengunjung Tahun Ini</p>
                <div class="fluid-container">
                <h3 class="mb-0 font-weight-medium">{{ $countYear }}</h3>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="card-col col-xl-3 col-lg-3 col-md-3 col-6">
            <div class="card-body">
            <div class="d-flex align-items-center justify-content-center flex-column flex-sm-row">
                <i class="fa fa-user text-primary me-0 me-sm-4 icon-lg"></i>
                <div class="wrapper text-center text-sm-left">
                <p class="card-text mb-0">Pengunjung Online</p>
                <div class="fluid-container">
                <h3 class="mb-0 font-weight-medium">{{ $countOnline }}</h3>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
            <h4 class="card-title">Statistik Pengunjung Berdasarkan Kota</h4>
                <canvas id="countryChart" style="height:230px"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
            <h4 class="card-title">Statistik Pengunjung Berdasarkan Lokasi</h4>
                <div id="map" style="height: 400px;"></div>
            </div>
        </div>
    </div>

    
</div>
@endsection


@section('script')
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<script>
    
    $(document).ready(function(){
        info('Welcome {{ auth()->user()->nama }}','Selamat datang Admin Website IAI DDI Mangkoso','success','top-right');
        load_laba_rugi();
        // bar_chart();
    });
    const map = L.map('map').setView([-2.5, 118], 4); // center Indonesia
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    const visitorData = @json($locations);
    visitorData.forEach(v => {
        if (v.lat && v.lon) {
            L.marker([v.lat, v.lon])
                .addTo(map)
                .bindPopup(`${v.city}, ${v.country}`);
        }
    });
    const countryChart = document.getElementById('countryChart');
    const countryLabels = @json($perCountry->pluck('city'));
    const countryData = @json($perCountry->pluck('total'));
    new Chart(countryChart, {
        type: 'bar',
        data: {
            labels: countryLabels,
            datasets: [{
                label: 'Jumlah Pengunjung per Kota',
                data: countryData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)'
            }]
        },
    });


   
    
</script>
@endsection