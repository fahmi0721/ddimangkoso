<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class BeritaHelper
{
    public static function get_limit($limit)
    {
        $flagUtama = config('app.site_flag');

        // 1. Ambil berita dengan flag utama (misal: lpm)
        $dataUtama = DB::table('tb_berita')
            ->where("publish", "0")
            ->where("flag", $flagUtama)
            ->orderBy("tgl_update", "DESC")
            ->get(); // Ambil semua yang flag lpm dulu

        $totalDapat = $dataUtama->count();

        // 2. Jika jumlah data lpm sudah mencapai atau melebihi limit,
        // kita tetap return semua data lpm tersebut (sesuai request Anda sebelumnya).
        if ($totalDapat >= $limit) {
            return $dataUtama;
        }

        // 3. Jika kurang dari limit, ambil selisihnya dari flag 'all'
        $selisih = $limit - $totalDapat;

        $dataTambahan = DB::table('tb_berita')
            ->where("publish", "0")
            ->where("flag", "all")
            ->whereNotIn('id_berita', $dataUtama->pluck('id_berita')) // Cegah duplikat
            ->orderBy("tgl_update", "DESC")
            ->limit($selisih)
            ->get();

        // Gabungkan data lpm dengan data tambahan dari 'all'
        return $dataUtama->concat($dataTambahan);
    }

    public static function customImgSrc($html)
    {
        libxml_use_internal_errors(true);
    
        $doc = new \DOMDocument();
        $doc->loadHTML(
            mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'),
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        $baseUrl = 'https://iaiddimangkoso.ac.id/';
        /*
        |--------------------------------------------------------------------------
        | HANDLE IMG
        |--------------------------------------------------------------------------
        */
        $images = $doc->getElementsByTagName('img');
        foreach ($images as $img) {
    
            $src   = $img->getAttribute('src');
            $class = $img->getAttribute('class');
    
            // tambahkan class responsive
            $img->setAttribute('class', trim($class . ' img-responsive'));
    
            // jika bukan url absolut
            if ($src && !preg_match('/^https?:\/\//i', $src)) {
                // Bersihkan slash di depan src, lalu gabungkan dengan baseUrl
                $fullUrl = $baseUrl . ltrim($src, '/');
                $img->setAttribute('src', $fullUrl);
                // $img->setAttribute(
                //     'src',
                //     str_starts_with($src, '/') ? $src : '/' . $src
                // );
            }
        }
    
        /*
        |--------------------------------------------------------------------------
        | HANDLE IFRAME (PDF, YouTube, dll)
        |--------------------------------------------------------------------------
        */
        $iframes = $doc->getElementsByTagName('iframe');
        foreach ($iframes as $iframe) {
    
            $src = $iframe->getAttribute('src');
    
            if ($src && !preg_match('/^https?:\/\//i', $src)) {
                $fullUrl = $baseUrl . ltrim($src, '/');
                $iframe->setAttribute('src', $fullUrl);
                // $iframe->setAttribute(
                //     'src',
                //     str_starts_with($src, '/') ? $src : '/' . $src
                // );
            }
    
            // optional: paksa ukuran aman
            if (!$iframe->getAttribute('width')) {
                $iframe->setAttribute('width', '100%');
            }
    
            if (!$iframe->getAttribute('height')) {
                $iframe->setAttribute('height', '600');
            }
        }
    
        return $doc->saveHTML();
    }


	public static function get_gambar_berita($deskripsi){
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML($deskripsi);
        $tags = $doc->getElementsByTagName('img');

        $firstImgSrc = null;
        if ($tags->length > 0) {
            $customSrc = null;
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
    
    function tambahClassImgResponsive($html)
    {
        libxml_use_internal_errors(true); // Hindari error warning
        $dom = new DOMDocument();
        $dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
    
        $images = $dom->getElementsByTagName('img');
    
        foreach ($images as $img) {
            $class = $img->getAttribute('class');
            $img->setAttribute('class', trim($class . ' img-responsive'));
        }
    
        $body = $dom->getElementsByTagName('body')->item(0);
        return $dom->saveHTML($body); // hanya body kontennya
    }


}