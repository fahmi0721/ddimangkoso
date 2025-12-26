<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class GaleriHelper
{
    public static function get_limit($limit){
        return DB::table('tb_foto')->orderBy("tgl_update","DESC")->limit($limit)->get();
    }

    public static function total(){
        return DB::table('tb_pengumuman')->orderBy("tgl_update","DESC")->count();
    }

    public static function veiode_update(){
        return DB::table('tb_video')->orderBy("tgl_update","DESC")->first();
    }

	

}