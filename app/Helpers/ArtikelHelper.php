<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class ArtikelHelper
{
    public static function get_limit($limit){
        return DB::table('tb_artikel')->orderBy("tgl_update","DESC")->limit($limit)->get();
    }

    public static function total(){
        return DB::table('tb_artikel')->orderBy("tgl_update","DESC")->count();
    }

    public static function get_gambar($deskripsi){
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML($deskripsi);
        $tags = $doc->getElementsByTagName('img');

        $firstImgSrc = null;
        if ($tags->length > 0) {
            $firstImgSrc = $tags->item(0)->getAttribute('src');
            return $firstImgSrc;
        }else{
            return false;
        }
    }

    public static function judul_limit($kalimat,$lim){
        $str = strip_tags(html_entity_decode($kalimat));
        if (mb_strlen($str,'UTF-8')>$lim){
            $str = mb_substr($str, 0, $lim-3, 'UTF-8').'..';
        }
        return $str;
    }

    public static function deskripsi_limit($kalimat,$lim){
        $str = strip_tags(html_entity_decode($kalimat));
        if (mb_strlen($str,'UTF-8')>$lim){
            $str = mb_substr($str, 0, $lim-3, 'UTF-8').'..';
        }
        return $str;
    }


    public static function jam_indo($tgl){
        $timestamp = strtotime($tgl);
        return date("h.i A", $timestamp);
    }

    public static function tgl_indo($tgl){
        $tanggal = substr($tgl,8,2);
        $bulan = self::getBulan(substr($tgl,5,2));
        $tahun = substr($tgl,0,4);
        return $tanggal.' '.$bulan.' '.$tahun;       
    }

    public static function getBulan($bln){
        switch ($bln){
            case 1:
              return "Januari";
              break;
            case 2:
              return "Februari";
              break;
            case 3:
              return "Maret";
              break;
            case 4:
              return "April";
              break;
            case 5:
              return "Mei";
              break;
            case 6:
              return "Juni";
              break;
            case 7:
              return "Juli";
              break;
            case 8:
              return "Agustus";
              break;
            case 9:
              return "September";
              break;
            case 10:
              return "Oktober";
              break;
            case 11:
              return "November";
              break;
            case 12:
              return "Desember";
              break;
        }
    }
	

}