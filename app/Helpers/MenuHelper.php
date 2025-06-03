<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class MenuHelper
{
	public static function profils()
    {
        return DB::table('tb_profil')->select("kategori")->distinct()->get();
    }

    public static function profil_cek()
    {
        return DB::table('tb_profil')->select("kategori")->distinct()->count();
    }

    public static function program_studis()
    {
        return DB::table('tb_program_studi')->select("kategori")->distinct()->get();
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

    public static function kemahasiswaans()
    {
        return DB::table('tb_kemahasiswaan')->select("kategori")->distinct()->get();
    }

    public static function kemahasiswaan_cek()
    {
        return DB::table('tb_kemahasiswaan')->select("kategori")->distinct()->count();
    }

    public static function lembagas()
    {
        return DB::table('tb_lembaga')->select("kategori")->distinct()->get();
    }

    public static function lembaga_cek()
    {
        return DB::table('tb_lembaga')->select("kategori")->distinct()->count();
    }


}