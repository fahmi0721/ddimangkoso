@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | UPDATE PENGUMUMAN")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> Update Pengumuman
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.pengumuman') }}">Pengumuman</a> </li>
        <li class="breadcrumb-item active" aria-current="page">Update </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Update Data</h4>
                <p class="card-description"> Update data pengumuman </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    @csrf
                    @method("put")
                    <input type="hidden" name="id" value="{{ $data->id_pengumuman }}">
                    <div class="form-group">
                        <label for="periode">Judul</label>
                        <input type="text" class="form-control" value="{{ $data->judul }}"  maxlength="100" name='judul' id="judul" placeholder="judul">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea type="text" id='deskripsi' name='deskripsi'>{{ $data->deskripsi }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-gradient-primary me-2" id='btn-submit'><i class="mdi mdi-content-save btn-icon-prepend"></i> Submit</button>
                    <a href="{{ route('admin.berita.view') }}?id={{ $id }}" class="btn btn-light"><i class="mdi mdi-reply btn-icon-prepend"></i> Kembali</a>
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
        editor("#deskripsi","{{ asset('') }}","{{ asset('filemanager/') }}/","{{ asset('template/purple/vendors/tinymce/plugins/responsivefilemanager/plugin.min.js') }}",false)
    })

    

    proses_data = function(){
        var iData = $("#form_data").serialize();
        $.ajax({
            type    : "PUT",
            url     : "{{ route('admin.pengumuman.update') }}",
            data    : iData,
            chace   : false,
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
                $("#btn-submit").html("<i class='mdi mdi-content-save btn-icon-prepend'></i> SUBMIT")
                $("#btn-submit").prop("disabled",false);
                pesan_error(e,'bottom-left');
            }
        })
    }

    $(function() {
        validasi();
        $("#form_data").submit(function(e){
            e.preventDefault();
            proses_data();
        });
    });

    function validasi(){
        var id_form = ["#judul"];
        id_form.forEach(element => {
            validasi_maksimal_karaker(element);
        });
    }
</script>
@endsection