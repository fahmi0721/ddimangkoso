@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | UPDATE FOTO")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> Update Foto
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.foto') }}">Foto</a> </li>
        <li class="breadcrumb-item active" aria-current="page">Update </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Update Data</h4>
                <p class="card-description"> Update data foto </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)" enctype="multipart/form-data">
                    @csrf
                    @method("put")
                    <input type="hidden" name="id" value="{{ $data->id_foto }}">
                    <div class="form-group">
                        <label for="periode">Nama Foto</label>
                        <input type="text" class="form-control" value="{{ $data->nama_foto }}"  maxlength="100" name='nama_foto' id="nama_foto" placeholder="Nama Foto">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea rows='5' type="text" maxlength="300" class="form-control" id='deskripsi' name='deskripsi'>{{ $data->deskripsi }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="album">Album</label>
                        <div class='input-group'>
                            <select class="form-control kategori"  id="album" name='album' style="width:88%">
                                 <option></option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->kategori }}" @if($kategori->kategori == $data->kategori) selected @endif>{{ $kategori->kategori }}</option>
                                @endforeach
                            </select>
                            <input type="text" class="form-control"  maxlength="100" name='albumb' id="albumb" placeholder="Nama">
                            <span class='input-group-btn'><button class="btn btn-primary" type="button" id="btnplus" onclick="changeOption(0)"><i id="btnicon"  class="fa fa-plus"></i></button></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama_slide">Gambar</label>
                        <div class='input-group'>
                            <input type="file" class="form-control"  name='gambar' id="gambar" placeholder="Gambar">
                            <div class='input-group-prepend'><div class="input-group-text"><i class='fa fa-image'></i></div></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient-primary me-2" id='btn-submit'><i class="mdi mdi-content-save btn-icon-prepend"></i> Submit</button>
                    <a href="{{ route('admin.foto.view') }}?id={{ $id }}" class="btn btn-light"><i class="mdi mdi-reply btn-icon-prepend"></i> Kembali</a>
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
        select_option(".kategori","Pilih data Album");
        clear_form();
    })  

    changeOption = function function_name(status) {
        if(status == "0"){
            $("#albumb").show();
            $("#albumb").focus();
            $("#album").next('.select2-container').hide();
            $("#album").val("").trigger("change");
            $("#btnplus").attr('onclick',"changeOption(1)");
            $("#btnicon").attr('class','fa fa-mail-reply');
        }else{
            $("#albumb").hide();
            $("#albumb").val("");
            $("#album").focus();
            $("#album").next('.select2-container').show();
            $("#btnplus").attr('onclick',"changeOption(0)");
            $("#btnicon").attr('class','fa fa-plus');
        }
    }
    clear_form = function(){
        $("#albumb").val("");
        $("#albumb").hide();
        $("#album").show();
        $("#album").focus();
    }


    proses_data = function(){
        let iData = new FormData(document.getElementById("form_data"));
        iData.append('_method', 'PUT');
        $.ajax({
            type    : "POST",
            url     : "{{ route('admin.foto.update') }}",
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