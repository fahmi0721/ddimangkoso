@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | VIEW E-JURNAL")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> View E-Jurnal
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.e_jurnal') }}">E-Jurnal</a> </li>
        <li class="breadcrumb-item active" aria-current="page">View </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class='col-12'>
        <div class='pull-right' style='margin-bottom:5px'>
            <a href="{{ route('admin.e_jurnal.edit') }}?id={{ $data->id_jurnal }}" class="btn btn-gradient-primary btn-icon-text" data-bs-toggle='tooltip' title='Update Data'>
                <i class="fa fa-edit btn-icon-prepend"></i>
                <span> Update</span>
            </a>
            <a href="javascript:void(0)" onclick="delete_data('{{ $data->id_jurnal }}')" class="btn btn-gradient-danger btn-icon-text" data-bs-toggle='tooltip' title='Delete Data'>
                <i class="fa fa-trash-o btn-icon-prepend"></i>
                <span> Delete</span>
            </a>
            <a href="{{ route('admin.e_jurnal') }}" class="btn btn-light" data-bs-toggle='tooltip' title='View All Data'>
                <i class="fa fa-mail-reply btn-icon-prepend"></i>
                <span> View All Data</span>
            </a>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">View Data</h4>
                <p class="card-description"> View data e-jurnal </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    @csrf
                    @method("post")
                    <div class="form-group">
                        <label for="periode">Kategori</label>
                        <input type="text" disabled class="form-control"  maxlength="100"  value="{{ $data->kategori_label }}">
                    </div>

                    <div class="form-group">
                        <label for="periode">Nama Dosen</label>
                        <input type="text" class="form-control" value="{{ $data->nama_dosen }}"  maxlength="100" disabled name='nama_dosen' id="nama_dosen" placeholder="Nama Dosen">
                    </div>

                    <div class="form-group">
                        <label for="periode">Nama Jurnal</label>
                        <input type="text" class="form-control" value="{{ $data->nama_jurnal }}" maxlength="255" disabled name='nama_jurnal' id="nama_jurnal" placeholder="Nama Jurnal">
                    </div>

                    <div class="form-group">
                        <label for="periode">Link</label>
                        <input type="text" class="form-control" value="{{ $data->link }}"  maxlength="255" disabled name='link' id="link" placeholder="Link">
                    </div>

                    <div class="form-group">
                        <label for="periode">Studi</label>
                        <input type="text" disabled class="form-control"  maxlength="100"  value="{{ $data->studi }}">
                    </div>
                   
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('konten')

@endsection


@section('script')
<script>
    $(document).ready(function(){
        editor("#deskripsi","{{ asset('') }}","{{ asset('filemanager/') }}/","{{ asset('template/purple/vendors/tinymce/plugins/responsivefilemanager/plugin.min.js') }}",true)
    })

    function delete_data(id) {
        swal({
            title   : 'Konfirmasi Hapus!',
            text    : "apakah anda yakin ingin menghapus data ini?",
            icon    : 'info',
            showCancelButton: true,
            confirmButtonColor: '#3f51b5',
            dangerMode: false,
            showLoaderOnConfirm :true,
            buttons: {
                cancel: {
                    text: "Tidak",
                    value: null,
                    visible: true,
                    className: "btn btn-danger",
                    closeModal: true,
                },
                confirm: {
                    text: "Ya",
                    value: true,
                    visible: true,
                    className: "btn btn-primary",
                    closeModal: true
                }
            }
        }).then((isConfirm) => {
            if (isConfirm) {
                $.ajax({
                    type    : "DELETE",
                    dataType: "json",
                    url     : "{{ route('admin.e_jurnal.delete') }}?id="+id,
                    data    : "_method=DELETE&_token={{ csrf_token() }}",
                    success :function(result) {
                        if(result.status == "success"){
                            position = "bottom-left";
                            icons = result.status;
                            pesan = result.messages;
                            title = "Deleted!";
                            info(title,pesan,icons,position);
                            $("#btn-submit").html("<i class='mdi mdi-content-save btn-icon-prepend'></i> SUBMIT")
                            $("#btn-submit").prop("disabled",false);
                           setTimeout(() => {
                                window.location.href = result.redirect;
                            }, 2000);
                            
                        }
                    },
                    error: function(e){
                        pesan_error(e,'bottom-left');
                    }
                });
            }
        });
    }


    
</script>
@endsection