@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | UPDATE VIDEO")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> Update Video
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.video') }}">Video</a> </li>
        <li class="breadcrumb-item active" aria-current="page">Update </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Update Data</h4>
                <p class="card-description"> Update data video </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    @csrf
                    @method("put")
                    <input type="hidden" name="id" value="{{ $data->id_video }}">
                    <div class="form-group">
                        <label for="nama_video">Nama Video</label>
                        <input type="text" class="form-control" value="{{ $data->nama_video }}"  maxlength="100" name='nama_video' id="nama_video" placeholder="Nama Video">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea type="text" class="form-control"  maxlength="100" id='deskripsi' name='deskripsi'>{{ $data->deskripsi }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="periode">Link</label>
                        <div class='input-group'>
                            <input type="text" class="form-control"  maxlength="100" name='link' id="link" value="{{ $data->link }}" placeholder="Nama">
                            <span class='input-group-btn'><button class="btn btn-primary" type="button" id="btnplus" onclick="GetVideoYoutube()"><i id="btnicon"  class="fa fa-search"></i></button></span>
                        </div>
                    </div>

                    <div class="form-group" id="Preview">
                        <label for="periode">Preview</label>
                        <iframe style="width: 100%; height:500px" id="src" ></iframe>
                    </div>

                    <button type="submit" class="btn btn-gradient-primary me-2" id='btn-submit'><i class="mdi mdi-content-save btn-icon-prepend"></i> Submit</button>
                    <a href="{{ route('admin.video.view') }}?id={{ $id }}" class="btn btn-light"><i class="mdi mdi-reply btn-icon-prepend"></i> Kembali</a>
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
        $("#btnplus").trigger("click");
    })
    
    GetVideoYoutube = function(){
        $("#proses").val("");
        var links = $("#link").val();
        var link = links.split("=");
        var key = link[1];
        console.log(key);
        if(key != undefined){
            $("#src").attr('src','https://www.youtube.com/embed/'+key);
            $("#Preview").show();
        } else {
            $("#Preview").hide();
            error("009", "001", "Inputan Link Yang Anda Masukkan Salah!"); 
        }
    }    

    proses_data = function(){
        var iData = $("#form_data").serialize();
        $.ajax({
            type    : "PUT",
            url     : "{{ route('admin.video.update') }}",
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