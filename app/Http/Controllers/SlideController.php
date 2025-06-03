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
class SlideController extends Controller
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
            $query = DB::table("tb_slide")->select('id_slide',"nama_slide","urutan","deskripsi")->orderBy("id_slide","desc")->get();
            return  Datatables::of($query)->make(true);
        }else{
            return view("slide.index");
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("slide.tambah");
    }

   

    public function store(Request $request)
    {
        $validates  = [
            "nama_slide"  => "required",
            "deskripsi"  => "required",
            "gambar"  => "required|image|mimes:jpeg,png,jpg|max:2048",
            
        ];
        if (!$request->hasFile('gambar') || !$request->file('gambar')->isValid()) {
            return response()->json([
                'status' => 'error',
                'messages' => 'Gambar tidak ditemukan atau tidak valid.'
            ], 422);
        }

        
        $validation = Validator::make($request->all(), $validates);
        if($validation->fails()) {
            return response()->json([
                "status"    => "warning",
                "messages"   => $validation->errors()->first()
            ], 422);
        }
        $file = $request->file('gambar');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        try {
             $image = Image::make($file->getPathname())
                    ->resize(757, 444, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })
            ->encode('jpg', 80);
            Storage::disk('public')->put('slide/' . $filename, (string) $image);

        } catch (\Intervention\Image\Exception\InvalidImageDataException $e) {
            return response()->json([
                'status' => 'error',
                'messages' => 'Gagal memproses gambar. Pastikan file gambar valid.'
            ], 422);
        }
        /** RESIZE IMAGE **/
       

        DB::beginTransaction();
        $lastUrutan = DB::table('tb_slide')->max('urutan') ?? 0;
        try {
            $data['nama_slide'] = $request->nama_slide;
            $data['deskripsi'] = $request->deskripsi;
            $data['gambar'] = $filename;
            $data['urutan'] = $lastUrutan + 1;
            $data['tgl_update'] = Carbon::now();
            $id = DB::table("tb_slide")->insertGetId($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.slide.view')."?id=".$id], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }  
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function view(Request $request)
    {
        $id = $request->id;
        $max_urutan = DB::table('tb_slide')->max('urutan');
        $data = DB::table("tb_slide")->where("id_slide",$id)->first();
        return view("slide.view",compact("data","id","max_urutan"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_slide")->where("id_slide",$id)->first();
        return view("slide.edit",compact("data","id"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validates  = [
            "nama_slide"  => "required",
            "deskripsi"  => "required"            
            
        ];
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
            $old_file = DB::table("tb_slide")->select("gambar")->where("id_slide",$request->id)->first();
            $file = $request->file('gambar');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            try {
                 $image = Image::make($file->getPathname())
                        ->resize(757, 444, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })
                ->encode('jpg', 80);
                Storage::disk('public')->put('slide/' . $filename, (string) $image);

            } catch (\Intervention\Image\Exception\InvalidImageDataException $e) {
                return response()->json([
                    'status' => 'error',
                    'messages' => 'Gagal memproses gambar. Pastikan file gambar valid.'
                ], 422);
            }
        }
        /** RESIZE IMAGE **/
        DB::beginTransaction();
        try {
            $data['nama_slide'] = $request->nama_slide;
            $data['deskripsi'] = $request->deskripsi;
            if(!empty($request->file('gambar'))){
                $data['gambar'] = $filename;
            }
            $data['tgl_update'] = Carbon::now();
            DB::table("tb_slide")->where("id_slide",$request->id)->update($data);
            if(!empty($request->file('gambar'))){
                $path_old = "public/slide/".$old_file->gambar;
                if (Storage::exists($path_old)) {
                    Storage::delete($path_old);
                }
            }
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.slide.view')."?id=".$request->id], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }

    public function update_urutan(Request $request)
    {
        $validates  = [
            "id_slide"  => "required",
            "urutan"  => "required"            
            
        ];
      
        $validation = Validator::make($request->all(), $validates);
        if($validation->fails()) {
            return response()->json([
                "status"    => "warning",
                "messages"   => $validation->errors()->first()
            ], 422);
        }
        DB::beginTransaction();
        try {
            $data['urutan'] = $request->urutan;
            DB::table("tb_slide")->where("id_slide",$request->id_slide)->update($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.slide.view')."?id=".$request->id_slide], 200);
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
            $old_file = DB::table("tb_slide")->select("gambar")->where("id_slide",$request->id)->first();
            DB::table("tb_slide")->where("id_slide",$id)->delete();
            $path_old = "public/slide/".$old_file->gambar;
            if (Storage::exists($path_old)) {
                Storage::delete($path_old);
            }
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil dihapus.","redirect" => route('admin.slide')], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }
}
