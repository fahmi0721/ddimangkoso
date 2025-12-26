@extends("template.front.index")
@section("page-title", "IAI DDI MANGKOSO BARRU | VISITASI")
@section("page-header")
<a href="{{ route('beranda') }}">Home </a>  <span class='fa fa-angle-right'></span> Visitasi
@endsection
@section("konten")
<style>
 .card-header {
    background: #fff;
    border: 2px solid #000;
}

.card-header .btn-link {
    font-weight: 700;
    color: #000;
    text-decoration: none;
}

.card-header .btn-link:hover {
    text-decoration: none;
}

.card-body ol {
    padding-left: 20px;
}

.card-body li {
    margin-bottom: 6px;
}
.visitasi-card .card-header {
    border: 2px solid #000;
    background: #fff;
}

.visitasi-card .accordion-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 10px 14px;   /* ⬅️ ini yang bikin tinggi ideal */
    font-weight: 700;
    color: #000;
    text-decoration: none;
}

/* Icon */
.visitasi-card .accordion-icon {
    transition: transform .25s ease;
    font-size: 14px;
}

/* Saat OPEN → panah ke atas */
.visitasi-card .accordion-toggle:not(.collapsed) .accordion-icon {
    transform: rotate(270deg);
}

</style>
<div id="visitasi" class="content-wrap">
	
    <h1 class="mb-4">Dokumen Akreditasi</h1>
    @php
    $kategoriLabel = [
        'apt'  => 'A. APT',
        'pai'  => 'B. PENDIDIKAN AGAMA ISLAM',
        'pba'  => 'C. PENDIDIKAN BAHASA ARAB',
        'hki'  => 'D. HUKUM KELUARGA ISLAM',
        'ekos' => 'E. EKONOMI SYARIAH',
    ];
    @endphp
    @foreach($data as $kategori => $items)

    <h4 class="font-weight-bold mt-4 mb-3">
        {{ $kategoriLabel[$kategori] ?? strtoupper($kategori) }}
    </h4>
    @foreach($items as $sub_kategori => $files)
    @php  
        $key = $kategori.$sub_kategori;
        $kriteriaKey = Str::slug($key, '_'); // kriteria_1
    @endphp
    <div id="accordion-{{ $kriteriaKey }}">
    
        <div class="card visitasi-card">
    
            <div class="card-header p-0">
                <a class="accordion-toggle collapsed"
                   data-toggle="collapse"
                   data-parent="#accordion-{{ $kriteriaKey }}"
                   href="#collapse-{{ $kriteriaKey }}">
    
                    {{ $sub_kategori ?? strtoupper($sub_kategori) }}
    
                    <i class="fa fa-chevron-left accordion-icon"></i>
                </a>
            </div>
    
            <div id="collapse-{{ $kriteriaKey }}" class="collapse">
                <div class="card-body">
    
                    <ol style='list-style-type: decimal !important;'>
                        @foreach($files as $row)
                            <li>
                                <a href="{{ asset('storage/visitasi/'.$row->files) }}"
                                   target="_blank">
                                    {{ $row->judul }}
                                </a>
                            </li>
                        @endforeach
                    </ol>
    
                </div>
            </div>
    
        </div>
    
    </div>
    @endforeach
    @endforeach


	
</div>


@endsection
@section('script')
<script>
    $(document).ready(function () {
    $('.accordion-title').on('click', function () {
        $(this).toggleClass('active');
        $(this).next('.accordion-content').slideToggle();
    });
});
</script>
@endsection