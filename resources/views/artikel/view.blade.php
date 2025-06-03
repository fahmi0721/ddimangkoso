@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | VIEW ARTIKEL")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> View Artikel
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.artikel') }}">Artikel</a> </li>
        <li class="breadcrumb-item active" aria-current="page">View </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class='col-12'>
        <div class='pull-right' style='margin-bottom:5px'>
            @php $publ = $data->publish == 0 ? 1 : 0 @endphp
            <a href="javascript:void(0)" onclick="publish('{{ $data->id_artikel }}','{{ $publ }}')" class="btn btn-gradient-success btn-icon-text" data-bs-toggle='tooltip' title='Delete Data'>
                <i class="fa @if($data->publish == '0') fa-times-rectangle @else fa-check @endif btn-icon-prepend"></i>
                <span> @if($data->publish == '0') Unpublish @else Publish @endif</span>
            </a>
            <a href="{{ route('admin.artikel.edit') }}?id={{ $data->id_artikel }}" class="btn btn-gradient-primary btn-icon-text" data-bs-toggle='tooltip' title='Update Data'>
                <i class="fa fa-edit btn-icon-prepend"></i>
                <span> Update</span>
            </a>
            <a href="javascript:void(0)" onclick="delete_data('{{ $data->id_artikel }}')" class="btn btn-gradient-danger btn-icon-text" data-bs-toggle='tooltip' title='Delete Data'>
                <i class="fa fa-trash-o btn-icon-prepend"></i>
                <span> Delete</span>
            </a>
            <a href="{{ route('admin.artikel') }}" class="btn btn-light" data-bs-toggle='tooltip' title='View All Data'>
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
                <p class="card-description"> View data artikel </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    <div class="form-group">
                        <label for="periode">Judul</label>
                        <input type="text" class="form-control" value="{{ $data->judul }}" maxlength="100" name='judul' id="judul" disabled placeholder="judul">
                    </div>
                    

                    <div class="form-group">
                        <label for="isi">Isi</label>
                        <textarea type="text" id='isi' name='isi' disabled>{{ $data->isi }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="periode">Kategori</label>
                        <input type="text" class="form-control" disabled maxlength="100" value="{{ $data->kategori }}" placeholder="Nama">
                    </div>

                    <div class="form-group">
                        <label for="publish">Publish</label>
                        <input type="text" class="form-control"  maxlength="100" value="@if($data->publish == '0') Ya @else Tidak @endif" disabled placeholder="Nama">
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
        editor("#isi","{{ asset('') }}","{{ asset('filemanager/') }}/","{{ asset('template/purple/vendors/tinymce/plugins/responsivefilemanager/plugin.min.js') }}",true)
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
                    url     : "{{ route('admin.artikel.delete') }}?id="+id,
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

    function publish(id,status) {
        let Ket = status == 1 ? "Unpublish" : "Publish"
        swal({
            title   : 'Konfirmasi '+Ket+'!',
            text    : "apakah anda yakin ingin "+Ket+" data ini?",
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
                    type    : "PUT",
                    dataType: "json",
                    url     : "{{ route('admin.artikel.publish') }}?id="+id+"&status="+status,
                    data    : "_method=PUT&_token={{ csrf_token() }}",
                    success :function(result) {
                        if(result.status == "success"){
                            position = "bottom-left";
                            icons = result.status;
                            pesan = result.messages;
                            title = "Updated!";
                            info(title,pesan,icons,position);
                            $("#btn-submit").html("<i class='mdi mdi-content-save btn-icon-prepend'></i> SUBMIT")
                            $("#btn-submit").prop("disabled",false);
                           setTimeout(() => {
                                window.location.href = result.redirect;
                            }, 2000);
                            
                        }
                    },
                    error: function(e){
                        console.log(e)
                        pesan_error(e,'bottom-left');
                    }
                });
            }
        });
    }
    

    
</script>
@endsection