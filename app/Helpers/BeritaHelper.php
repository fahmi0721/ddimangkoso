<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class BeritaHelper
{
    public static function get_limit($limit){
        return DB::table('tb_berita')->where("publish","0")->orderBy("tgl_update","DESC")->limit($limit)->get();
    }

    public static function customImgSrc($html)
    {
        libxml_use_internal_errors(true); // hindari warning HTML error
        $doc = new \DOMDocument();
        $doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        $images = $doc->getElementsByTagName('img');

        foreach ($images as $img) {
            $src = $img->getAttribute('src');

            // Jika src bukan URL lengkap (tidak ada http/https)
            if (!preg_match('/^http(s)?:\/\//', $src)) {
                $cek = substr($src,0,1);
                $customSrc = $cek == "/" ? $src : "/".$src; // atau "asset('storage/' . $src)" jika dari storage
                $img->setAttribute('src', $customSrc);
            }
        }

        $body = $doc->getElementsByTagName('body')->item(0);
        $innerHTML = '';
        foreach ($body->childNodes as $child) {
            $innerHTML .= $doc->saveHTML($child);
        }

        return $innerHTML;
    }

	public static function get_gambar_berita($deskripsi){
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML($deskripsi);
        $tags = $doc->getElementsByTagName('img');

        $firstImgSrc = null;
        if ($tags->length > 0) {
            $firstImgSrc = $tags->item(0)->getAttribute('src');
            // Jika src bukan URL lengkap (tidak ada http/https)
            if (!preg_match('/^http(s)?:\/\//', $firstImgSrc)) {
                $cek = substr($firstImgSrc,0,1);
                $customSrc = $cek == "/" ? $firstImgSrc : "/".$firstImgSrc; // atau "asset('storage/' . $src)" jika dari storage
                
            }
            return $customSrc;
        }else{
            return false;
        }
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