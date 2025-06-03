<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class SlideHelper
{
	public static function berurut()
    {
        return DB::table('tb_slide')->orderBy("urutan","ASC")->get();
    }

    public static function total()
    {
        return DB::table('tb_slide')->orderBy("urutan","ASC")->count();
    }


}