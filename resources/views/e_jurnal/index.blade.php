@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | E-JURNAL")
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> E-Jurnal
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">E-Jurnal </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class='col-12'>
        <div class='pull-right' style='margin-bottom:5px'>
            <a href="{{ route('admin.e_jurnal.create') }}" class="btn btn-gradient-info btn-icon-text" data-bs-toggle='tooltip' title='Tambah Data'>
                <i class="mdi mdi-plus-box btn-icon-prepend"></i>
                <span> Tambah</span>
            </a>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
    <h4 class="card-title">Data E-Jurnal</h4>
    <div class="row">
        <div class="col-12 table-responsive">
            <table id="data" class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th width='5%'>No</th>
                    <th>Kategori</th>
                    <th>Nama Dosen</th>
                    <th>Nama Jurnal</th>
                    <th>Link</th>
                    <th>Studi</th>
                    <th width='5%'>Actions</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    </div>
</div>
@endsection

@section('konten')

@endsection


@section('script')
<script>
    

    
    $(function() {
       $('#data').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            ajax: "{{ route('admin.e_jurnal') }}",
            columns: [
                { data: 'id', className: "text-center", "orderable": false, 'searchable':false, render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }},
                { data: 'kategori_label', name: 'kategori_label'},
                { data: 'nama_dosen', name: 'nama_dosen'},
                { data: 'nama_jurnal', name: 'nama_jurnal'},
                { data: 'link', name: 'link',"orderable": false, 'searchable':false, render: function (data, type, row, meta) {
                    let aksi = "<a data-bs-toggle='tooltip' href='"+row.link+"' title='Lihat Jurnal'>"+row.link+"</a>";
                    
                    return aksi;
                }},
                { data: 'studi', name: 'studi'},
                { data: 'id_jurnal', name: 'aksi',"orderable": false, className: "text-center", 'searchable':false, render: function (data, type, row, meta) {
                    let aksi = "<a class='badge badge-pill badge-primary' data-bs-toggle='tooltip' href='{{ route('admin.e_jurnal.view') }}?id="+row.id_jurnal+"' title='View Data'><i class='fa fa-search'></i></a>";
                    
                    return aksi;
                }},
            ],
            drawCallback: function() {
                $('[data-bs-toggle="tooltip"]').tooltip();
            }
        });
        
        $('#data').each(function() {
            var datatable = $(this);
            var search_input = datatable.closest('.dataTables_wrapper').find('div[id$=_filter] input');
            search_input.attr('placeholder', 'Search');
            var length_sel = datatable.closest('.dataTables_wrapper').find('div[id$=_length] select');
            length_sel.removeClass('form-control-sm');
        });
    });
</script>
@endsection