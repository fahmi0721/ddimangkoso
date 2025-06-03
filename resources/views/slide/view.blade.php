@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | VIEW SLIDE")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> View Slide
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.slide') }}">Slide</a> </li>
        <li class="breadcrumb-item active" aria-current="page">View </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class='col-12'>
        <div class='pull-right' style='margin-bottom:5px'>
            <div class="modal fade" id="modal_urutan" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="ModalLabel">Update Urutan</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <form action="javascript:void(0)" id="form_data">
                  <div class="modal-body">
                        @csrf
                        @method("put")
                        <input type="hidden" name="id_slide" id='id_slide' value="{{ $data->id_slide }}">
                      <div class="form-group">
                        <label for="recipient-name" class="col-form-label">Urutan</label>
                        <select class='form-control urutan' id="urutan" name="urutan" style="width: 100%;">
                            <option></option>
                            @for($i=1; $i <= $max_urutan; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                      </div>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-gradient-primary me-2" id='btn-submit'><i class="mdi mdi-content-save btn-icon-prepend"></i> Submit</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">CLOSE</button>
                  </div>
                </form>

                </div>
              </div>
            </div>
            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal_urutan" class="btn btn-gradient-success btn-icon-text" data-bs-toggle='tooltip' title='Urutan Data'>
                <i class="fa fa-sort btn-icon-prepend"></i>
                <span> Urutan</span>
            </a>
            <a href="{{ route('admin.slide.edit') }}?id={{ $data->id_slide }}" class="btn btn-gradient-primary btn-icon-text" data-bs-toggle='tooltip' title='Update Data'>
                <i class="fa fa-edit btn-icon-prepend"></i>
                <span> Update</span>
            </a>
            <a href="javascript:void(0)" onclick="delete_data('{{ $data->id_slide }}')" class="btn btn-gradient-danger btn-icon-text" data-bs-toggle='tooltip' title='Delete Data'>
                <i class="fa fa-trash-o btn-icon-prepend"></i>
                <span> Delete</span>
            </a>
            <a href="{{ route('admin.slide') }}" class="btn btn-light" data-bs-toggle='tooltip' title='View All Data'>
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
                <p class="card-description"> View data slide </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    <div class="form-group">
                        <label for="periode">Nama Slide</label>
                        <input type="text" class="form-control" value="{{ $data->nama_slide }}" maxlength="100" name='nama_slide' id="nama_slide" disabled placeholder="Nama Slide">
                    </div>
                    

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea type="text" class='form-control' id='deskripsi' name='deskripsi' disabled>{{ $data->deskripsi }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Gambar</label><br>
                        <img src="{{ asset('storage/slide/') }}/{{ $data->gambar }}" class='img-responsive'>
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
        select_option_inmodal(".urutan","Pilih data urutan","#modal_urutan");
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
                    url     : "{{ route('admin.slide.delete') }}?id="+id,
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

    proses_data = function(){
        let iData = new FormData(document.getElementById("form_data"));
        iData.append('_method', 'PUT');
        $.ajax({
            type    : "POST",
            url     : "{{ route('admin.slide.update_urutan') }}",
            data    : iData,
            cache   : false,
            processData: false,
            contentType: false,
            beforeSend  : function (){
                $("#btn-submit").html("<i class='fa fa-spinner fa-spin btn-icon-prepend'></i>  SUBMIT..")
                $("#btn-submit").prop("disabled",true);
            },
            success: function(result){
                console.log(result)
                if(result.status == "success"){
                    position = "bottom-left";
                    icons = result.status;
                    pesan = result.messages;
                    title = "Saved!";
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
                console.log(e.responseJSON.message)
                $("#btn-submit").html("<i class='mdi mdi-content-save btn-icon-prepend'></i> SUBMIT")
                $("#btn-submit").prop("disabled",false);
                pesan_error(e,'bottom-left');
            }
        })
    }

    $(function() {
        $("#form_data").submit(function(e){
            e.preventDefault();
            proses_data();
        });
    });

   
    
</script>
@endsection