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
class VideoController extends Controller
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
            $query = DB::table("tb_video")->select('id_video',"nama_video","deskripsi")->orderBy("id_video","desc")->get();
            return  Datatables::of($query)->make(true);
        }else{
            return view("video.index");
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("video.tambah");
    }

   

    public function store(Request $request)
    {
        $validates 	= [
            "nama_video"  => "required",
            "deskripsi"  => "required",
            "link"  => "required",
            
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
            $data['nama_video'] = $request->nama_video;
            $data['deskripsi'] = $request->deskripsi;
            $data['link'] = $request->link;
            $data['tgl_update'] = Carbon::now();
            $id = DB::table("tb_video")->insertGetId($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.video.view')."?id=".$id], 200);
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
        $data = DB::table("tb_video")->where("id_video",$id)->first();
        return view("video.view",compact("data","id"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_video")->where("id_video",$id)->first();
        return view("video.edit",compact("data","id"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validates  = [
            "nama_video"  => "required",
            "deskripsi"  => "required",
            "link"  => "required",            
            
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
            $data['nama_video'] = $request->nama_video;
            $data['deskripsi'] = $request->deskripsi;
            $data['link'] = $request->link;
            $data['tgl_update'] = Carbon::now();
            DB::table("tb_video")->where("id_video",$request->id)->update($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.video.view')."?id=".$request->id], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }

    public function update_urutan(Request $request)
    {
        $validates  = [
            "id_video"  => "required",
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
            DB::table("tb_video")->where("id_video",$request->id_video)->update($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.video.view')."?id=".$request->id_video], 200);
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
            DB::table("tb_video")->where("id_video",$id)->delete();
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil dihapus.","redirect" => route('admin.video')], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }
}
