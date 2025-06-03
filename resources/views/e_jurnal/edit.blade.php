@extends("template.purple.index")
@section("page-title", "IAI DDI MANGKOSO | UPDATE E-JURNAL")
@section('custom_css')

@endsection
@section("page-header")
<div class="page-header">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="mdi mdi-book-multiple"></i>
    </span> Update E-Jurnal
    </h3>
    <nav aria-label="breadcrumb">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.e_jurnal') }}">E-Jurnal</a> </li>
        <li class="breadcrumb-item active" aria-current="page">Update </li>
    </ul>
    </nav>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Update Data</h4>
                <p class="card-description"> Update data e-jurnal </p>
                <form class="forms-sample" id="form_data" action="javascript:void(0)">
                    @csrf
                    @method("put")
                    <input type="hidden" name="id" value="{{ $data->id_jurnal }}">
                    <div class="form-group">
                        <label for="periode">Kategori</label>
                        <select class="form-control kategori"  id="kategori" name='kategori' style="width:100%">
                                 <option></option>
                                @php $kategrois = array("PAI","AS","PBA","Ekonomi Syariah","KPI") @endphp
                                @for($i=0; $i < count($kategrois); $i++)
                                    <option value="{{ $i }}" @if($i == $data->kategori) selected @endif>{{ $kategrois[$i] }}</option>
                                @endfor
                            </select>
                    </div>

                    <div class="form-group">
                        <label for="periode">Nama Dosen</label>
                        <input type="text" value="{{ $data->nama_dosen }}" class="form-control"  maxlength="100" name='nama_dosen' id="nama_dosen" placeholder="Nama Dosen">
                    </div>

                    <div class="form-group">
                        <label for="periode">Nama Jurnal</label>
                        <input type="text" value="{{ $data->nama_jurnal }}" class="form-control"  maxlength="255" name='nama_jurnal' id="nama_jurnal" placeholder="Nama Jurnal">
                    </div>

                    <div class="form-group">
                        <label for="periode">Link</label>
                        <input type="text" class="form-control" value="{{ $data->link }}" maxlength="255" name='link' id="link" placeholder="Link">
                    </div>

                    <div class="form-group">
                        <label for="periode">Studi</label>
                        <select class="form-control studi"  id="studi" name='studi' style="width:100%">
                                 <option></option>
                                @php $studies = array("D3","D4","S1","S2","S3","Sinta 2") @endphp
                                @for($i=0; $i < count($studies); $i++)
                                    <option value="{{ $studies[$i] }}" @if($studies[$i] == $data->studi) selected @endif>{{ $studies[$i] }}</option>
                                @endfor
                            </select>
                    </div>

                    <button type="submit" class="btn btn-gradient-primary me-2" id='btn-submit'><i class="mdi mdi-content-save btn-icon-prepend"></i> Submit</button>
                    <a href="{{ route('admin.e_jurnal.view') }}?id={{ $id }}" class="btn btn-light"><i class="mdi mdi-reply btn-icon-prepend"></i> Kembali</a>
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
        select_option(".studi","Pilih data studi");
    })
    

    proses_data = function(){
        var iData = $("#form_data").serialize();
        $.ajax({
            type    : "PUT",
            url     : "{{ route('admin.e_jurnal.update') }}",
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
        var id_form = ["#nama_dosen","#nama_jurnal","link"];
        id_form.forEach(element => {
            validasi_maksimal_karaker(element);
        });
    }
</script>
@endsection