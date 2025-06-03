@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | CREATE SLIDE")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> Tambah Slide
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.slide') }}">Slide</a> </li>
        <li class="breadcrumb-item active" aria-current="page">Tambah </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Tambah Data</h4>
                <p class="card-description"> Tambah data slide </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)" enctype="multipart/form-data">
                    @csrf
                    @method("post")
                    <div class="form-group">
                        <label for="nama_slide">Nama Slide</label>
                        <input type="text" class="form-control"  maxlength="100" name='nama_slide' id="nama_slide" placeholder="Nama Slide">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea rows='5' type="text" maxlength="300" class="form-control" id='deskripsi' name='deskripsi'></textarea>
                    </div>

                    <div class="form-group">
                        <label for="nama_slide">Gambar</label>
                        <div class='input-group'>
                            <input type="file" class="form-control"  name='gambar' id="gambar" placeholder="Gambar">
                            <div class='input-group-prepend'><div class="input-group-text"><i class='fa fa-image'></i></div></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient-primary me-2" id='btn-submit'><i class="mdi mdi-content-save btn-icon-prepend"></i> Submit</button>
                    <a href="{{ route('admin.slide') }}" class="btn btn-light"><i class="mdi mdi-reply btn-icon-prepend"></i> Kembali</a>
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
        // editor("#deskripsi","{{ asset('') }}","{{ asset('filemanager/') }}/","{{ asset('template/purple/vendors/tinymce/plugins/responsivefilemanager/plugin.min.js') }}",false)
    })

    proses_data = function(){
        let iData = new FormData(document.getElementById("form_data"));
        $.ajax({
            type    : "POST",
            url     : "{{ route('admin.slide.save') }}",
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
        validasi();
        $("#form_data").submit(function(e){
            e.preventDefault();
            proses_data();
        });
    });

    function validasi(){
        var id_form = ["#nama_slide","#deskripsi"];
        id_form.forEach(element => {
            validasi_maksimal_karaker(element);
        });
    }
</script>
@endsection