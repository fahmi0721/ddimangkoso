<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
class SlideHelper
{
	public static function berurut()
    {
        $flagUtama = config('app.site_flag');

        // 1. Ambil SEMUA data dari flag utama (tanpa limit)
        $dataUtama = DB::table('tb_slide')
            ->where("flag", $flagUtama)
            ->orderBy("urutan", "ASC")
            ->get();

        $totalDapat = $dataUtama->count();

        // 2. Jika hasilnya kurang dari 5, ambil kekurangan/selisihnya dari flag 'all'
        if ($totalDapat < 5) {
            $selisih = 5 - $totalDapat;

            $dataTambahan = DB::table('tb_slide')
                ->where("flag", "all")
                // Pastikan ID tidak duplikat jika flag utama juga berisi data yang sama
                ->whereNotIn('id_slide', $dataUtama->pluck('id_slide')) 
                ->orderBy("urutan", "ASC")
                ->limit($selisih)
                ->get();

            // Gabungkan data utama dengan tambahannya
            return $dataUtama->concat($dataTambahan);
        }

        // 3. Jika dataUtama sudah 5 atau lebih, langsung kembalikan semua datanya
        return $dataUtama;
    }

    public static function total()
    {
        // Memanggil fungsi berurut() agar logika totalnya sinkron
        return self::berurut()->count();
    }


}