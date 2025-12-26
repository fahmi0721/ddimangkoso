<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class MenuHelper
{
	public static function profils()
    {
        return DB::table('tb_profil')->select("kategori","publish")->orderBy('urutan','asc')->distinct()->get();
    }

    public static function profil_cek()
    {
        return DB::table('tb_profil')->select("kategori")->distinct()->count();
    }

    public static function program_studis($fakultas)
    {
        return DB::table('tb_program_studi')->select("kategori")->distinct()->where('fakultas',$fakultas)->get();
    }
    
    public static function fakultas()
    {
        return DB::table('tb_program_studi')->select("fakultas")->distinct()->get();
    }

    public static function program_studi_cek()
    {
        return DB::table('tb_program_studi')->select("kategori")->distinct()->count();
    }

    public static function akademiks()
    {
        return DB::table('tb_akademik')->select("kategori")->distinct()->get();
    }

    public static function akademik_cek()
    {
        return DB::table('tb_akademik')->select("kategori")->distinct()->count();
    }

    public static function kemahasiswaans($flag=null)
    {
        return DB::table('tb_kemahasiswaan')
        ->select("kategori")
        ->whereIn('flag', ['all', $flag])
        ->distinct()
        ->get();
    }

    public static function kemahasiswaan_cek()
    {
        return DB::table('tb_kemahasiswaan')->select("kategori")->distinct()->count();
    }

    public static function lembagas()
    {
        return DB::table('tb_lembaga')->select("kategori")->distinct()->get();
    }

    public static function lembaga_kategori($kategori = null)
    {
        return DB::table('tb_lembaga')
            ->select("kategori")
            // Jika ada parameter kategori, filter datanya
            ->when($kategori, function ($query) use ($kategori) {
                return $query->where('kategori', $kategori);
            })
            ->distinct()
            ->first();
    }

    public static function lembaga_cek($kategori=null)
    {
        return DB::table('tb_lembaga')
        ->select("kategori")
        // Filter akan jalan hanya jika $kategori tidak kosong
        ->when($kategori, function ($query) use ($kategori) {
            return $query->where('kategori', $kategori);
        })
        ->distinct()
        ->count();
    }


}