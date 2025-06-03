@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | CREATE PROGRAM STUDI")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> Tambah Program Studi
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.program_studi') }}">Program Studi</a> </li>
        <li class="breadcrumb-item active" aria-current="page">Tambah </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Tambah Data</h4>
                <p class="card-description"> Tambah data program studi </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    @csrf
                    @method("post")
                    <div class="form-group">
                        <label for="periode">Judul</label>
                        <input type="text" class="form-control"  maxlength="100" name='judul' id="judul" placeholder="judul">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea type="text" id='deskripsi' name='deskripsi'></textarea>
                    </div>

                    <div class="form-group">
                        <label for="periode">Kategori</label>
                        <div class='input-group'>
                            <select class="form-control kategori"  id="kategori" name='kategori' style="width:88%">
                                 <option></option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->kategori }}">{{ $kategori->kategori }}</option>
                                @endforeach
                            </select>
                            <input type="text" class="form-control"  maxlength="100" name='kategorib' id="kategorib" placeholder="Nama">
                            <span class='input-group-btn'><button class="btn btn-primary" type="button" id="btnplus" onclick="changeOption(0)"><i id="btnicon"  class="fa fa-plus"></i></button></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="publish">Publish</label>
                        <div class='input-group'>
                            <div class='input-group-prepend'><div class="input-group-text"><input type="radio" name="publish" id='publish0' value='0' checked></div></div>
                            <input type="text" class="form-control" value="Ya" disabled>
                            <div class='input-group-prepend'><div class="input-group-text"><input type="radio" name="publish" id='publish1' value='1'></div></div>
                            <input type="text" class="form-control" value="Tidak" disabled>
                        </div>
                    </div>
                    

                    <button type="submit" class="btn btn-gradient-primary me-2" id='btn-submit'><i class="mdi mdi-content-save btn-icon-prepend"></i> Submit</button>
                    <a href="{{ route('admin.program_studi') }}" class="btn btn-light"><i class="mdi mdi-reply btn-icon-prepend"></i> Kembali</a>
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
        select_option(".kategori","Pilih data kategori");
        clear_form();
        editor("#deskripsi","{{ asset('') }}","{{ asset('filemanager/') }}/","{{ asset('template/purple/vendors/tinymce/plugins/responsivefilemanager/plugin.min.js') }}",false)
    })

    changeOption = function function_name(status) {
        if(status == "0"){
            $("#kategorib").show();
            $("#kategorib").focus();
            $("#kategori").next('.select2-container').hide();
            $("#kategori").val("").trigger("change");
            $("#btnplus").attr('onclick',"changeOption(1)");
            $("#btnicon").attr('class','fa fa-mail-reply');
        }else{
            $("#kategorib").hide();
            $("#kategorib").val("");
            $("#kategori").focus();
            $("#kategori").next('.select2-container').show();
            $("#btnplus").attr('onclick',"changeOption(0)");
            $("#btnicon").attr('class','fa fa-plus');
        }
    }
    clear_form = function(){
        $("#kategorib").val("");
        $("#kategorib").hide();
        $("#kategori").show();
        $("#kategori").focus();
    }
    proses_data = function(){
        var iData = $("#form_data").serialize();
        $.ajax({
            type    : "POST",
            url     : "{{ route('admin.program_studi.save') }}",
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
        var id_form = ["#judul","#kategorib"];
        id_form.forEach(element => {
            validasi_maksimal_karaker(element);
        });
    }
</script>
@endsection