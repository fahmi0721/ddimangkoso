<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class PengumumanHelper
{
    public static function get_limit($limit){
        return DB::table('tb_pengumuman')->orderBy("tgl_update","DESC")->limit($limit)->get();
    }

    public static function total(){
        return DB::table('tb_pengumuman')->orderBy("tgl_update","DESC")->count();
    }

	

}