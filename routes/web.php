<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\SlideController;
use App\Http\Controllers\EjurnalController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramstudiController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\KemahasiswaanController;
use App\Http\Controllers\LembagaController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\VisitasiController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\FrontController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/**
 * Mengatur lalulintas autentikasi aplikasi
 */
// use GeoIP;
//  Route::get('/test-geoip', function () {
//   dd(GeoIP::getLocation('114.125.45.89')); // otomatis ambil IP dari request
// });
// Route::get('/tes-redis', function () {
//     Redis::set('foo', 'bar');
//     return Redis::get('foo'); // Harusnya return 'bar'
// });

Route::get('/run-link', function (Illuminate\Http\Request $request) {
    if ($request->query('token') !== 'rahasia123') {
        abort(403, 'Unauthorized');
    }

    Artisan::call('storage:link');
    return 'Storage link berhasil dibuat!';
});

Route::get('/',function(){
   return view("front.beranda");
})->name("beranda");

Route::prefix('lembaga')->group(function () {
      Route::get('/detail/{id}', [FrontController::class,'lembaga'])->name("lembaga");
});

Route::prefix('e-jurnal')->group(function () {
   Route::get('/detail/{jurnal_id}/{jurnal_name}', [FrontController::class,'e_jurnal'])->name("e_jurnal");
});


Route::prefix('akademik')->group(function () {
      Route::get('/detail/{id}', [FrontController::class,'akademik'])->name("akademik");
});

Route::prefix('kemahasiswaan')->group(function () {
      Route::get('/detail/{id}', [FrontController::class,'kemahasiswaan'])->name("kemahasiswaan");
});

Route::prefix('program_studi')->group(function () {
      Route::get('/detail/{id}', [FrontController::class,'program_studi'])->name("program_studi");
});

Route::prefix('profil')->group(function () {
      Route::get('/detail/{id}', [FrontController::class,'profil'])->name("profil");
});

Route::prefix('pengumuman')->group(function () {
      Route::get('/', [LoginController::class,'index'])->name("pengumuman");
      Route::get('/detail/{id}', [FrontController::class,'pengumuman'])->name("pengumuman.detail");
});

Route::prefix('artikel')->group(function () {
      Route::get('/', [FrontController::class,'artikel'])->name("artikel");
      Route::get('/detail/{id}/{judul}', [FrontController::class,'artikel_detail'])->name("artikel.detail");
      Route::get('/kategori/{kategori_id}/{id?}', [FrontController::class,'artikel_kategori'])->name("kategori.artikel");
});

Route::prefix('berita')->group(function () {
      Route::get('/{id?}', [FrontController::class,'berita'])->name("berita");
      Route::get('/detail/{berita_id}/{berita_judul}', [FrontController::class,'berita_detail'])->name("berita.detail");
      Route::get('/kategori/{kategori_id}/{id?}', [FrontController::class,'berita_kategori'])->name("kategori.berita");
});

Route::prefix('fotos')->group(function () {
   Route::get('/{id?}', [FrontController::class,'foto'])->name("foto");
});

Route::prefix('video')->group(function () {
   Route::get('/{id?}', [FrontController::class,'video'])->name("video");
});

Route::prefix('download')->group(function () {
   Route::get('/{id?}', [FrontController::class,'download'])->name("download");
});

Route::prefix('visitasi')->group(function () {
   Route::get('/{id?}', [FrontController::class,'visitasi'])->name("visitasi");
});

Route::prefix('admin-page')->group(function () {
   Route::get('/login', [LoginController::class,'index'])->name("form-login");
   Route::post('/login-proses', [LoginController::class,'login'])->name("login");
   Route::get('/lupa-password', [LoginController::class,'lupa_password'])->name("lupa-password");
   Route::post('/send-kode', [LoginController::class,'generate_token'])->name("send-password-token");
   Route::get('/reset-password', [LoginController::class,'form_reset_password']);
   Route::post('/update_password', [LoginController::class,'password_update'])->name("reset_password");
   Route::get('/logout', [LoginController::class,'logout'])->name("logout");
   Route::get('/',[DashboardController::class,'index'])->name("home");


   /** 
    * Route Modul Artikel
   **/
   
   Route::prefix('artikel')->group(function () {
      Route::get('/',[ArtikelController::class,'index'])->name("admin.artikel");
      Route::get('/create',[ArtikelController::class,'create'])->name("admin.artikel.create");
      Route::post('/save',[ArtikelController::class,'store'])->name("admin.artikel.save");
      Route::get('/view',[ArtikelController::class,'view'])->name("admin.artikel.view");
      Route::get('/update',[ArtikelController::class,'edit'])->name("admin.artikel.edit");
      Route::put('/update',[ArtikelController::class,'update'])->name("admin.artikel.update");
      Route::put('/publish',[ArtikelController::class,'publish'])->name("admin.artikel.publish");
      Route::delete('/delete',[ArtikelController::class,'destroy'])->name("admin.artikel.delete");
   });


   /** 
    * Route Modul Berita
   **/
   
   Route::prefix('berita')->group(function () {
      Route::get('/',[BeritaController::class,'index'])->name("admin.berita");
      Route::get('/create',[BeritaController::class,'create'])->name("admin.berita.create");
      Route::post('/save',[BeritaController::class,'store'])->name("admin.berita.save");
      Route::get('/view',[BeritaController::class,'view'])->name("admin.berita.view");
      Route::get('/update',[BeritaController::class,'edit'])->name("admin.berita.edit");
      Route::put('/update',[BeritaController::class,'update'])->name("admin.berita.update");
      Route::put('/publish',[BeritaController::class,'publish'])->name("admin.berita.publish");
      Route::delete('/delete',[BeritaController::class,'destroy'])->name("admin.berita.delete");
   });


   /** 
    * Route Modul Pengumuman
   **/
   
   Route::prefix('pengumuman')->group(function () {
      Route::get('/',[PengumumanController::class,'index'])->name("admin.pengumuman");
      Route::get('/create',[PengumumanController::class,'create'])->name("admin.pengumuman.create");
      Route::post('/save',[PengumumanController::class,'store'])->name("admin.pengumuman.save");
      Route::get('/view',[PengumumanController::class,'view'])->name("admin.pengumuman.view");
      Route::get('/update',[PengumumanController::class,'edit'])->name("admin.pengumuman.edit");
      Route::put('/update',[PengumumanController::class,'update'])->name("admin.pengumuman.update");
      Route::delete('/delete',[PengumumanController::class,'destroy'])->name("admin.pengumuman.delete");
   });

   /** 
    * Route Modul Agenda
   **/
   
   Route::prefix('agenda')->group(function () {
      Route::get('/',[AgendaController::class,'index'])->name("admin.agenda");
      Route::get('/create',[AgendaController::class,'create'])->name("admin.agenda.create");
      Route::post('/save',[AgendaController::class,'store'])->name("admin.agenda.save");
      Route::get('/view',[AgendaController::class,'view'])->name("admin.agenda.view");
      Route::get('/update',[AgendaController::class,'edit'])->name("admin.agenda.edit");
      Route::put('/update',[AgendaController::class,'update'])->name("admin.agenda.update");
      Route::delete('/delete',[AgendaController::class,'destroy'])->name("admin.agenda.delete");
   });


    /** 
    * Route Modul Slide
   **/
   
   Route::prefix('slide')->group(function () {
      Route::get('/',[SlideController::class,'index'])->name("admin.slide");
      Route::get('/create',[SlideController::class,'create'])->name("admin.slide.create");
      Route::post('/save',[SlideController::class,'store'])->name("admin.slide.save");
      Route::get('/view',[SlideController::class,'view'])->name("admin.slide.view");
      Route::get('/update',[SlideController::class,'edit'])->name("admin.slide.edit");
      Route::put('/update',[SlideController::class,'update'])->name("admin.slide.update");
      Route::put('/update_urutan',[SlideController::class,'update_urutan'])->name("admin.slide.update_urutan");
      Route::delete('/delete',[SlideController::class,'destroy'])->name("admin.slide.delete");
   });

   /** 
    * Route Modul Jurnal
   **/
   
   Route::prefix('e-jurnal')->group(function () {
      Route::get('/',[EjurnalController::class,'index'])->name("admin.e_jurnal");
      Route::get('/create',[EjurnalController::class,'create'])->name("admin.e_jurnal.create");
      Route::post('/save',[EjurnalController::class,'store'])->name("admin.e_jurnal.save");
      Route::get('/view',[EjurnalController::class,'view'])->name("admin.e_jurnal.view");
      Route::get('/update',[EjurnalController::class,'edit'])->name("admin.e_jurnal.edit");
      Route::put('/update',[EjurnalController::class,'update'])->name("admin.e_jurnal.update");
      Route::delete('/delete',[EjurnalController::class,'destroy'])->name("admin.e_jurnal.delete");
   });

   /** 
    * Route Modul Profil
   **/
   
   Route::prefix('profil')->group(function () {
      Route::get('/',[ProfilController::class,'index'])->name("admin.profil");
      Route::get('/create',[ProfilController::class,'create'])->name("admin.profil.create");
      Route::post('/save',[ProfilController::class,'store'])->name("admin.profil.save");
      Route::get('/view',[ProfilController::class,'view'])->name("admin.profil.view");
      Route::get('/update',[ProfilController::class,'edit'])->name("admin.profil.edit");
      Route::put('/update',[ProfilController::class,'update'])->name("admin.profil.update");
      Route::put('/publish',[ProfilController::class,'publish'])->name("admin.profil.publish");
      Route::put('/update_urutan',[ProfilController::class,'update_urutan'])->name("admin.profil.update_urutan");
      Route::delete('/delete',[ProfilController::class,'destroy'])->name("admin.profil.delete");
   });


   /** 
    * Route Modul Program Studi
   **/
   
   Route::prefix('program-studi')->group(function () {
      Route::get('/',[ProgramstudiController::class,'index'])->name("admin.program_studi");
      Route::get('/create',[ProgramstudiController::class,'create'])->name("admin.program_studi.create");
      Route::post('/save',[ProgramstudiController::class,'store'])->name("admin.program_studi.save");
      Route::get('/view',[ProgramstudiController::class,'view'])->name("admin.program_studi.view");
      Route::get('/update',[ProgramstudiController::class,'edit'])->name("admin.program_studi.edit");
      Route::put('/update',[ProgramstudiController::class,'update'])->name("admin.program_studi.update");
      Route::put('/publish',[ProgramstudiController::class,'publish'])->name("admin.program_studi.publish");
      Route::put('/update_urutan',[ProgramstudiController::class,'update_urutan'])->name("admin.program_studi.update_urutan");
      Route::delete('/delete',[ProgramstudiController::class,'destroy'])->name("admin.program_studi.delete");
   });


   /** 
    * Route Modul Akademik
   **/
   
   Route::prefix('akademik')->group(function () {
      Route::get('/',[AkademikController::class,'index'])->name("admin.akademik");
      Route::get('/create',[AkademikController::class,'create'])->name("admin.akademik.create");
      Route::post('/save',[AkademikController::class,'store'])->name("admin.akademik.save");
      Route::get('/view',[AkademikController::class,'view'])->name("admin.akademik.view");
      Route::get('/update',[AkademikController::class,'edit'])->name("admin.akademik.edit");
      Route::put('/update',[AkademikController::class,'update'])->name("admin.akademik.update");
      Route::put('/publish',[AkademikController::class,'publish'])->name("admin.akademik.publish");
      Route::put('/update_urutan',[AkademikController::class,'update_urutan'])->name("admin.akademik.update_urutan");
      Route::delete('/delete',[AkademikController::class,'destroy'])->name("admin.akademik.delete");
   });


   /** 
    * Route Modul Kemahasiswaan
   **/
   
   Route::prefix('kemahasiswaan')->group(function () {
      Route::get('/',[KemahasiswaanController::class,'index'])->name("admin.kemahasiswaan");
      Route::get('/create',[KemahasiswaanController::class,'create'])->name("admin.kemahasiswaan.create");
      Route::post('/save',[KemahasiswaanController::class,'store'])->name("admin.kemahasiswaan.save");
      Route::get('/view',[KemahasiswaanController::class,'view'])->name("admin.kemahasiswaan.view");
      Route::get('/update',[KemahasiswaanController::class,'edit'])->name("admin.kemahasiswaan.edit");
      Route::put('/update',[KemahasiswaanController::class,'update'])->name("admin.kemahasiswaan.update");
      Route::put('/publish',[KemahasiswaanController::class,'publish'])->name("admin.kemahasiswaan.publish");
      Route::put('/update_urutan',[KemahasiswaanController::class,'update_urutan'])->name("admin.kemahasiswaan.update_urutan");
      Route::delete('/delete',[KemahasiswaanController::class,'destroy'])->name("admin.kemahasiswaan.delete");
   });


   /** 
    * Route Modul Lembaga
   **/
   
   Route::prefix('lembaga')->group(function () {
      Route::get('/',[LembagaController::class,'index'])->name("admin.lembaga");
      Route::get('/create',[LembagaController::class,'create'])->name("admin.lembaga.create");
      Route::post('/save',[LembagaController::class,'store'])->name("admin.lembaga.save");
      Route::get('/view',[LembagaController::class,'view'])->name("admin.lembaga.view");
      Route::get('/update',[LembagaController::class,'edit'])->name("admin.lembaga.edit");
      Route::put('/update',[LembagaController::class,'update'])->name("admin.lembaga.update");
      Route::put('/publish',[LembagaController::class,'publish'])->name("admin.lembaga.publish");
      Route::put('/update_urutan',[LembagaController::class,'update_urutan'])->name("admin.lembaga.update_urutan");
      Route::delete('/delete',[LembagaController::class,'destroy'])->name("admin.lembaga.delete");
   });

   /** 
    * Route Modul Video
   **/
   
   Route::prefix('video')->group(function () {
      Route::get('/',[VideoController::class,'index'])->name("admin.video");
      Route::get('/create',[VideoController::class,'create'])->name("admin.video.create");
      Route::post('/save',[VideoController::class,'store'])->name("admin.video.save");
      Route::get('/view',[VideoController::class,'view'])->name("admin.video.view");
      Route::get('/update',[VideoController::class,'edit'])->name("admin.video.edit");
      Route::put('/update',[VideoController::class,'update'])->name("admin.video.update");
      Route::delete('/delete',[VideoController::class,'destroy'])->name("admin.video.delete");
   });

   /** 
    * Route Modul Foto
   **/
   
   Route::prefix('foto')->group(function () {
      Route::get('/',[FotoController::class,'index'])->name("admin.foto");
      Route::get('/create',[FotoController::class,'create'])->name("admin.foto.create");
      Route::post('/save',[FotoController::class,'store'])->name("admin.foto.save");
      Route::get('/view',[FotoController::class,'view'])->name("admin.foto.view");
      Route::get('/update',[FotoController::class,'edit'])->name("admin.foto.edit");
      Route::put('/update',[FotoController::class,'update'])->name("admin.foto.update");
      Route::delete('/delete',[FotoController::class,'destroy'])->name("admin.foto.delete");
   });


   /** 
    * Route Modul Download
   **/
   
   Route::prefix('download')->group(function () {
      Route::get('/',[DownloadController::class,'index'])->name("admin.download");
      Route::get('/create',[DownloadController::class,'create'])->name("admin.download.create");
      Route::post('/save',[DownloadController::class,'store'])->name("admin.download.save");
      Route::get('/view',[DownloadController::class,'view'])->name("admin.download.view");
      Route::get('/update',[DownloadController::class,'edit'])->name("admin.download.edit");
      Route::put('/update',[DownloadController::class,'update'])->name("admin.download.update");
      Route::delete('/delete',[DownloadController::class,'destroy'])->name("admin.download.delete");
   });
   
   Route::prefix('visitasi')->group(function () {
      Route::get('/',[VisitasiController::class,'index'])->name("admin.visitasi");
      Route::get('/create',[VisitasiController::class,'create'])->name("admin.visitasi.create");
      Route::post('/save',[VisitasiController::class,'store'])->name("admin.visitasi.save");
      Route::get('/view',[VisitasiController::class,'view'])->name("admin.visitasi.view");
      Route::get('/update',[VisitasiController::class,'edit'])->name("admin.visitasi.edit");
      Route::put('/update',[VisitasiController::class,'update'])->name("admin.visitasi.update");
      Route::delete('/delete',[VisitasiController::class,'destroy'])->name("admin.visitasi.delete");
   });

   Route::prefix('download')->group(function () {
      Route::get('/',[DownloadController::class,'index'])->name("admin.download");
      Route::get('/create',[DownloadController::class,'create'])->name("admin.download.create");
      Route::post('/save',[DownloadController::class,'store'])->name("admin.download.save");
      Route::get('/view',[DownloadController::class,'view'])->name("admin.download.view");
      Route::get('/update',[DownloadController::class,'edit'])->name("admin.download.edit");
      Route::put('/update',[DownloadController::class,'update'])->name("admin.download.update");
      Route::delete('/delete',[DownloadController::class,'destroy'])->name("admin.download.delete");
   });

   Route::prefix('users')->group(function () {
      Route::get('/',[UsersController::class,'index'])->name("admin.users");
      Route::get('/create',[UsersController::class,'create'])->name("admin.users.create");
      Route::post('/save',[UsersController::class,'store'])->name("admin.users.save");
      Route::get('/view',[UsersController::class,'view'])->name("admin.users.view");
      Route::get('/update',[UsersController::class,'edit'])->name("admin.users.edit");
      Route::put('/update',[UsersController::class,'update'])->name("admin.users.update");
      Route::delete('/delete',[UsersController::class,'destroy'])->name("admin.users.delete");
   });


});
