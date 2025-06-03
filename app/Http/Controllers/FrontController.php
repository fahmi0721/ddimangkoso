<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DataTables;
use Validator;
class FrontController extends Controller
{
    public function __construct()
    {
        // $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     */
    public function artikel(Request $request,$page=1)
    {
        $batas = 10;
        $offset = ($page - 1) * $batas;
        $jumlah_data =DB::table("tb_artikel")->where("publish","0")->orderBy("tgl_update","DESC")->count();
        $total_page = ceil($jumlah_data/$batas);
        $prev = ($page <= $total_page && $page != 1)  ? "<a class='prev' href='".route('artikel')."/".($page-1)."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" : "&nbsp;";
        $next = $total_page > $page ? "<a class='next' href='".route('artikel')."/".($page+1)."'>Next Post <span class='fa fa-angle-double-right'></span></a>" : "";
        $data = DB::table("tb_artikel")->where("publish","0")->orderBy("tgl_update","DESC")->limit(10)->offset($offset)->get();
        return view("front.artikel",compact("data","prev","next"));
    }

    public function artikel_kategori(Request $request,$kategori,$page=1)
    {
        $batas = 10;
        $offset = ($page - 1) * $batas;
        $jumlah_data =DB::table("tb_artikel")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->count();
        $total_page = ceil($jumlah_data/$batas);
        $prev = ($page <= $total_page && $page != 1)  ? "<a class='prev' href='".route('kategori.berita',['kategori_id' => $kategori,"id" => ($page-1)])."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" : "&nbsp;";
        $next = $total_page > $page ? "<a class='next' href='".route('kategori.berita',['kategori_id' => $kategori,"id" => ($page+1)])."'>Next Post <span class='fa fa-angle-double-right'></span></a>" : "";
        $data = DB::table("tb_artikel")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->limit(10)->offset($offset)->get();
        return view("front.artikel_kategori",compact("data","prev","next","kategori"));
    }

    public function artikel_detail(Request $request,$id_artikel,$slug)
    {
        $data = DB::table("tb_artikel")->whereRaw("TO_BASE64(id_artikel) = ?",[$id_artikel])->first();
        return view("front.artikel_detail",compact("data"));
    }

    public function download(Request $request,$page=1)
    {
        $batas = 4;
        $offset = ($page - 1) * $batas;
        $jumlah_data =DB::table("tb_download")->orderBy("tgl_update","DESC")->count();
        $total_page = ceil($jumlah_data/$batas);
        $prev = ($page <= $total_page && $page != 1)  ? "<a class='prev' href='".route('download',['id' => ($page-1)])."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" : "&nbsp;";
        $next = $total_page > $page ? "<a class='next' href='".route('download',["id" => ($page+1)])."'>Next Post <span class='fa fa-angle-double-right'></span></a>" : "";
        $data = DB::table("tb_download")->orderBy("tgl_update","DESC")->limit($batas)->offset($offset)->get();
        return view("front.download",compact("data","prev","next"));
    }

    public function video(Request $request,$page=1)
    {
        $batas = 4;
        $offset = ($page - 1) * $batas;
        $jumlah_data =DB::table("tb_video")->orderBy("tgl_update","DESC")->count();
        $total_page = ceil($jumlah_data/$batas);
        $prev = ($page <= $total_page && $page != 1)  ? "<a class='prev' href='".route('video',['id' => ($page-1)])."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" : "&nbsp;";
        $next = $total_page > $page ? "<a class='next' href='".route('video',["id" => ($page+1)])."'>Next Post <span class='fa fa-angle-double-right'></span></a>" : "";
        $data = DB::table("tb_video")->orderBy("tgl_update","DESC")->limit($batas)->offset($offset)->get();
        return view("front.video",compact("data","prev","next"));
    }

    public function foto(Request $request,$page=1)
    {
        $batas = 12;
        $offset = ($page - 1) * $batas;
        $jumlah_data =DB::table("tb_foto")->orderBy("tgl_update","DESC")->count();
        $total_page = ceil($jumlah_data/$batas);
        $prev = ($page <= $total_page && $page != 1)  ? "<a class='prev' href='".route('foto',['id' => ($page-1)])."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" : "&nbsp;";
        $next = $total_page > $page ? "<a class='next' href='".route('foto',["id" => ($page+1)])."'>Next Post <span class='fa fa-angle-double-right'></span></a>" : "";
        $data = DB::table("tb_foto")->orderBy("tgl_update","DESC")->limit($batas)->offset($offset)->get();
        return view("front.foto",compact("data","prev","next"));
    }

    public function berita(Request $request,$page=1)
    {
        $batas = 10;
        $offset = ($page - 1) * $batas;
        $jumlah_data =DB::table("tb_berita")->where("publish","0")->orderBy("tgl_update","DESC")->count();
        $total_page = ceil($jumlah_data/$batas);
        $prev = ($page <= $total_page && $page != 1)  ? "<a class='prev' href='".route('berita')."/".($page-1)."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" : "&nbsp;";
        $next = $total_page > $page ? "<a class='next' href='".route('berita')."/".($page+1)."'>Next Post <span class='fa fa-angle-double-right'></span></a>" : "";
        $data = DB::table("tb_berita")->where("publish","0")->orderBy("tgl_update","DESC")->limit(10)->offset($offset)->get();
        return view("front.berita",compact("data","prev","next"));
    }

    public function berita_kategori(Request $request,$kategori,$page=1)
    {
        $batas = 10;
        $offset = ($page - 1) * $batas;
        $jumlah_data =DB::table("tb_berita")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->count();
        $total_page = ceil($jumlah_data/$batas);
        $prev = ($page <= $total_page && $page != 1)  ? "<a class='prev' href='".route('kategori.berita',['kategori_id' => $kategori,"id" => ($page-1)])."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" : "&nbsp;";
        $next = $total_page > $page ? "<a class='next' href='".route('kategori.berita',['kategori_id' => $kategori,"id" => ($page+1)])."'>Next Post <span class='fa fa-angle-double-right'></span></a>" : "";
        $data = DB::table("tb_berita")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->limit(10)->offset($offset)->get();
        return view("front.berita_kategori",compact("data","prev","next","kategori"));
    }

    public function berita_detail(Request $request,$id_berita,$slug)
    {
        $data = DB::table("tb_berita")->where("id_berita",$id_berita)->first();
        return view("front.berita_detail",compact("data"));
    }

    public function profil(Request $request,$kategori)
    {
        $data = DB::table("tb_profil")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->first();
        return view("front.profil",compact("data"));
    }

    public function program_studi(Request $request,$kategori)
    {
        $data = DB::table("tb_program_studi")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->first();
        return view("front.program_studi",compact("data"));
    }

    public function akademik(Request $request,$kategori)
    {
        $data = DB::table("tb_akademik")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->first();
        return view("front.akademik",compact("data"));
    }

    public function kemahasiswaan(Request $request,$kategori)
    {
        $data = DB::table("tb_kemahasiswaan")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->first();
        return view("front.kemahasiswaan",compact("data"));
    }

    public function lembaga(Request $request,$kategori)
    {
        $data = DB::table("tb_lembaga")->whereRaw("TO_BASE64(kategori) = ?",[$kategori])->where("publish","0")->orderBy("tgl_update","DESC")->first();
        return view("front.lembaga",compact("data"));
    }

    public function e_jurnal(Request $request,$jurnal_id,$jurnal_name)
    {
        $data = DB::table("tb_daftar_jurnal")->whereRaw("TO_BASE64(kategori) = ?",[$jurnal_id])->orderBy("tgl_update","DESC")->get();
        return view("front.e_jurnal",compact("data","jurnal_id","jurnal_name"));
    }

    public function pengumuman(Request $request,$id)
    {
        $data = DB::table("tb_pengumuman")->whereRaw("TO_BASE64(id_pengumuman) = ?",[$id])->first();
        return view("front.pengumuman",compact("data"));
    }

    
}
