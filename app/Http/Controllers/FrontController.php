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
    
    public function visitasi(Request $request)
    {
        $data = DB::table('tb_visitasi')
            ->orderByRaw("FIELD(kategori, 'apt', 'pai', 'pba', 'hki', 'ekos')")
            ->orderBy('sub_kategori')
            ->orderBy('judul')
            ->get()
             ->groupBy([
                'kategori',
                'sub_kategori'
            ]);
        // return response()->json($data);
        return view('front.visitasi', compact('data'));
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

    public function berita(Request $request, $page = 1)
    {
        $flagUtama = config('app.site_flag');
        $batas   = 10;
        $page    = $page ?? 1;
        $offset  = ($page - 1) * $batas;
        $q       = $request->q ?? null;

        // 1. QUERY UNTUK DATA UTAMA
        $queryUtama = DB::table("tb_berita")
            ->where("publish", "0")
            ->where("flag", $flagUtama)
            ->when($q, function($query) use ($q) {
                return $query->where("judul", "LIKE", "%{$q}%");
            })
            ->orderBy("tgl_update", "DESC");

        $dataUtama = $queryUtama->get();
        $totalUtama = $dataUtama->count();

        // 2. LOGIKA GABUNGAN (JIKA UTAMA < 10, AMBIL DARI ALL)
        if ($totalUtama < 10) {
            $selisih = 10 - $totalUtama;
            
            $dataAll = DB::table("tb_berita")
                ->where("publish", "0")
                ->where("flag", "all")
                ->whereNotIn('id_berita', $dataUtama->pluck('id_berita'))
                ->when($q, function($query) use ($q) {
                    return $query->where("judul", "LIKE", "%{$q}%");
                })
                ->orderBy("tgl_update", "DESC")
                ->limit($selisih) // Hanya ambil selisihnya saja sesuai request
                ->get();
                
            $dataGabungan = $dataUtama->concat($dataAll);
        } else {
            // Jika data utama sudah 10 atau lebih, ambil semua data utama saja
            $dataGabungan = $dataUtama;
        }

        // 3. PAGINATION MANUAL DARI COLLECTION
        $jumlah_data = $dataGabungan->count();
        $total_page  = ceil($jumlah_data / $batas);
        
        // Potong data sesuai halaman (Offset & Limit)
        $data = $dataGabungan->slice($offset, $batas);

        // 4. NAVIGASI
        $baseUrl = route('berita');
        $qParam = !empty($q) ? "?q={$q}" : "";

        $prev = ($page > 1)
            ? "<a class='prev' href='{$baseUrl}/".($page - 1).$qParam."'>
                <span class='fa fa-angle-double-left'></span> Prev Post
            </a>"
            : "&nbsp;";

        $next = ($total_page > $page)
            ? "<a class='next' href='{$baseUrl}/".($page + 1).$qParam."'>
                Next Post <span class='fa fa-angle-double-right'></span>
            </a>"
            : "";

        return view("front.berita", compact("data", "prev", "next"));
    }
    public function berita_kategori(Request $request, $kategori, $page = 1)
    {
        $flagUtama = config('app.site_flag');
        $batas    = 10;
        $page     = $page ?? 1;
        $offset   = ($page - 1) * $batas;

        // 1. QUERY DATA UTAMA (Berdasarkan Kategori + Flag Utama)
        $queryUtama = DB::table("tb_berita")
            ->whereRaw("TO_BASE64(kategori) = ?", [$kategori])
            ->where("publish", "0")
            ->where("flag", $flagUtama)
            ->orderBy("tgl_update", "DESC");

        $dataUtama = $queryUtama->get();
        $totalUtama = $dataUtama->count();

        // 2. LOGIKA GABUNGAN (Jika data utama < 10, ambil dari flag 'all' dengan kategori yang sama)
        if ($totalUtama < 10) {
            $selisih = 10 - $totalUtama;

            $dataAll = DB::table("tb_berita")
                ->whereRaw("TO_BASE64(kategori) = ?", [$kategori])
                ->where("publish", "0")
                ->where("flag", "all")
                ->whereNotIn('id_berita', $dataUtama->pluck('id_berita')) // Hindari duplikat
                ->orderBy("tgl_update", "DESC")
                ->limit($selisih)
                ->get();

            $dataGabungan = $dataUtama->concat($dataAll);
        } else {
            $dataGabungan = $dataUtama;
        }

        // 3. PAGINATION DARI COLLECTION
        $jumlah_data = $dataGabungan->count();
        $total_page  = ceil($jumlah_data / $batas);
        
        // Ambil data sesuai page (slice)
        $data = $dataGabungan->slice($offset, $batas);

        // 4. NAVIGASI
        $prev = ($page <= $total_page && $page != 1) 
            ? "<a class='prev' href='".route('kategori.berita', ['kategori_id' => $kategori, "id" => ($page - 1)])."'><span class='fa fa-angle-double-left'></span> Prev Post</a>" 
            : "&nbsp;";

        $next = ($total_page > $page) 
            ? "<a class='next' href='".route('kategori.berita', ['kategori_id' => $kategori, "id" => ($page + 1)])."'>Next Post <span class='fa fa-angle-double-right'></span></a>" 
            : "";

        return view("front.berita_kategori", compact("data", "prev", "next", "kategori"));
    }

    public function berita_detail(Request $request,$id_berita,$slug)
    {
        $data = DB::table("tb_berita")->where("id_berita",$id_berita)->first();
        return view("front.berita_detail",compact("data"));
    }

    public function profil(Request $request,$kategori)
    {
        $data = DB::table('tb_profil')
        ->whereRaw('TO_BASE64(kategori) = ?', [$kategori])
        ->when(!auth()->check(), function ($q) {
            $q->where('publish', '0');
        })
        ->orderBy('tgl_update', 'DESC')
        ->first();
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
