<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
// use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use DataTables;
use Validator;
use Image;
class FotoController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $query = DB::table("tb_foto")->select('id_foto',"nama_foto",DB::raw("kategori as album"))->orderBy("id_foto","desc")->get();
            return  Datatables::of($query)->make(true);
        }else{
            return view("foto.index");
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = DB::table("tb_foto")->select('kategori')->distinct()->orderBy("kategori","ASC")->get();
        return view("foto.tambah",compact("kategoris"));
    }

   

    public function store(Request $request)
    {
        $validates  = [
            "nama_foto"  => "required",
            "deskripsi"  => "required",
            'gambar'    => 'required|array|min:1',
            'gambar.*'  => 'image|mimes:jpeg,png,jpg|max:2048'
            
        ];
        if(empty($request->album) && empty($request->albumb)){
            $validates += ["album" => "required"];
        }
        $validation = Validator::make($request->all(), $validates);
        if($validation->fails()) {
            return response()->json([
                "status"    => "warning",
                "messages"   => $validation->errors()->first()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $kategori = empty($request->album) ? $request->albumb : $request->album;

            foreach ($request->file('gambar') as $file) {
                if (!$file->isValid()) {
                    return response()->json([
                        "status"    => "warning",
                        "messages"   => "Salah satu file gambar tidak valid."
                    ], 422);
                }

                // Generate unique filename
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();

                // Resize dan simpan
                $image = Image::make($file->getPathname())
                    ->resize(600, 400, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })
                    ->encode('jpg', 80);

                Storage::disk('public')->put('foto/' . $filename, (string) $image);

                // Simpan ke database
                $data = [
                    'nama_foto' => $request->nama_foto,
                    'deskripsi' => $request->deskripsi,
                    'kategori'  => $kategori,
                    'gambar'    => $filename,
                    'tgl_update'=> Carbon::now(),
                ];

                DB::table('tb_foto')->insert($data);
            }

            DB::commit();
            return response()->json([
                'status'   => 'success',
                'messages' => 'Semua gambar berhasil disimpan.',
                'redirect' => route('admin.foto')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'   => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function view(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_foto")->where("id_foto",$id)->first();
        return view("foto.view",compact("data","id"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_foto")->where("id_foto",$id)->first();
        $kategoris = DB::table("tb_foto")->select('kategori')->distinct()->orderBy("kategori","ASC")->get();
        return view("foto.edit",compact("data","id","kategoris"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validates  = [
            "nama_foto"  => "required",
            "deskripsi"  => "required",         
            
        ];
        if(empty($request->album) && empty($request->albumb)){
            $validates += ["album" => "required"];
        }
        if(!empty($request->file('gambar'))){
            $validates += ["gambar"  => "required|image|mimes:jpeg,png,jpg|max:2048"];
        }
        $validation = Validator::make($request->all(), $validates);
        if($validation->fails()) {
            return response()->json([
                "status"    => "warning",
                "messages"   => $validation->errors()->first()
            ], 422);
        }
        if(!empty($request->file('gambar'))){
            $old_file = DB::table("tb_foto")->select("gambar")->where("id_foto",$request->id)->first();
            $file = $request->file('gambar');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            try {
                 $image = Image::make($file->getPathname())
                        ->resize(600, 400, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })
                ->encode('jpg', 80);
                Storage::disk('public')->put('foto/' . $filename, (string) $image);

            } catch (\Intervention\Image\Exception\InvalidImageDataException $e) {
                return response()->json([
                    'status' => 'error',
                    'messages' => 'Gagal memproses gambar. Pastikan file gambar valid.'
                ], 422);
            }
        }
        /** RESIZE IMAGE **/
        DB::beginTransaction();
        $kategori = empty($request->album) ? $request->albumb : $request->album;
        try {
            $data['nama_foto'] = $request->nama_foto;
            $data['deskripsi'] = $request->deskripsi;
            $data['kategori'] = $kategori;
            if(!empty($request->file('gambar'))){
                $data['gambar'] = $filename;
            }
            $data['tgl_update'] = Carbon::now();
            DB::table("tb_foto")->where("id_foto",$request->id)->update($data);
            if(!empty($request->file('gambar'))){
                $path_old = "public/foto/".$old_file->gambar;
                if (Storage::exists($path_old)) {
                    Storage::delete($path_old);
                }
            }
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.foto.view')."?id=".$request->id], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        DB::beginTransaction();
        try {
            $old_file = DB::table("tb_foto")->select("gambar")->where("id_foto",$request->id)->first();
            DB::table("tb_foto")->where("id_foto",$id)->delete();
            $path_old = "public/foto/".$old_file->gambar;
            if (Storage::exists($path_old)) {
                Storage::delete($path_old);
            }
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil dihapus.","redirect" => route('admin.foto')], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }
}
