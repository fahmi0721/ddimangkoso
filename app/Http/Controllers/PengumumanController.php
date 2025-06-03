<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DataTables;
use Validator;
class PengumumanController extends Controller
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
            $query = DB::table("tb_pengumuman")->select('id_pengumuman',"judul","tgl_update")->orderBy("id_pengumuman","desc")->get();
            return  Datatables::of($query)->make(true);
        }else{
            return view("pengumuman.index");
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("pengumuman.tambah");
    }

   
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validates 	= [
            "judul"  => "required",
            "deskripsi"  => "required",
            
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
            $data['judul'] = $request->judul;
            $data['deskripsi'] = $request->deskripsi;
            $data['tgl_update'] = Carbon::now();
            $id = DB::table("tb_pengumuman")->insertGetId($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.pengumuman.view')."?id=".$id], 200);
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
        $data = DB::table("tb_pengumuman")->where("id_pengumuman",$id)->first();
        return view("pengumuman.view",compact("data","id"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_pengumuman")->where("id_pengumuman",$id)->first();
        return view("pengumuman.edit",compact("data","id"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validates  = [
            "judul"  => "required",
            "deskripsi"  => "required",
            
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
            $data['judul'] = $request->judul;
            $data['deskripsi'] = $request->deskripsi;
            $data['tgl_update'] = Carbon::now();
            DB::table("tb_pengumuman")->where("id_pengumuman",$request->id)->update($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.pengumuman.view')."?id=".$request->id], 200);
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
            DB::table("tb_pengumuman")->where("id_pengumuman",$id)->delete();
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil dihapus.","redirect" => route('admin.pengumuman')], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }
}
