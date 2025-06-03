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
class DownloadController extends Controller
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
            $query = DB::table("tb_download")->select('id_download',"nama_file","file","deskripsi")->orderBy("id_download","desc")->get();
            return  Datatables::of($query)->make(true);
        }else{
            return view("download.index");
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("download.tambah");
    }

   

    public function store(Request $request)
    {
        $validates  = [
            "nama_file"  => "required",
            "deskripsi"  => "required",
            "file"  => "required|mimes:pdf|max:5120",
            
        ];


        
        $validation = Validator::make($request->all(), $validates);
        if($validation->fails()) {
            return response()->json([
                "status"    => "warning",
                "messages"   => $validation->errors()->first()
            ], 422);
        }
        $file = $request->file('file');

        // return response()->json([
        //         'status' => 'error',
        //         'messages' => 'File tidak ditemukan atau tidak valid.',
        //         'data' => $file->isValid()
        //     ], 422);
        if (!$file || !$file->isValid()) {
            return response()->json([
                'status' => 'error',
                'messages' => 'File tidak ditemukan atau tidak valid.'
            ], 422);
        }
        $extension = $file->getClientOriginalExtension() ?: 'pdf'; // fallback jika null
        $filename = uniqid() . '.' . $extension;
        $destinationPath = public_path('storage/download');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0775, true);
        }
        $path = $file->move($destinationPath, $filename);
        if (!$path) {
            return response()->json([
                'status' => 'error',
                'messages' => 'Gagal menyimpan file.'
            ], 500);
        }
        DB::beginTransaction();
        try {
            $data['nama_file'] = $request->nama_file;
            $data['deskripsi'] = $request->deskripsi;
            $data['file'] = $filename;
            $data['tgl_update'] = Carbon::now();
            $id = DB::table("tb_download")->insertGetId($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.download.view')."?id=".$id], 200);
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
        $data = DB::table("tb_download")->where("id_download",$id)->first();
        return view("download.view",compact("data","id"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_download")->where("id_download",$id)->first();
        return view("download.edit",compact("data","id"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validates  = [
            "nama_file"  => "required",
            "deskripsi"  => "required"            
            
        ];
        if(!empty($request->file('file'))){
            $validates += ["file"  => "required|mimes:pdf|max:5120"];
        }
        $validation = Validator::make($request->all(), $validates);
        if($validation->fails()) {
            return response()->json([
                "status"    => "warning",
                "messages"   => $validation->errors()->first()
            ], 422);
        }
        if(!empty($request->file('file'))){
            $old_file = DB::table("tb_download")->select("file")->where("id_download",$request->id)->first();
            $file = $request->file('file');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('storage/download');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0775, true);
            }
            $path = $file->move($destinationPath, $filename);
           
        }
        
        DB::beginTransaction();
        try {
            $data['nama_file'] = $request->nama_file;
            $data['deskripsi'] = $request->deskripsi;
            if(!empty($request->file('file'))){
                $data['file'] = $filename;
            }
            $data['tgl_update'] = Carbon::now();
            DB::table("tb_download")->where("id_download",$request->id)->update($data);
            if(!empty($request->file('file'))){
                $path_old = "public/download/".$old_file->file;
                if (Storage::exists($path_old)) {
                    Storage::delete($path_old);
                }
            }
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.download.view')."?id=".$request->id], 200);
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
            $old_file = DB::table("tb_download")->select("file")->where("id_download",$request->id)->first();
            DB::table("tb_download")->where("id_download",$id)->delete();
            $path_old = "public/download/".$old_file->file;
            if (Storage::exists($path_old)) {
                Storage::delete($path_old);
            }
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil dihapus.","redirect" => route('admin.download')], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }
}
