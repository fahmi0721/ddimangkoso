<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DataTables;
use Validator;
class EjurnalController extends Controller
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
            $query = DB::table("tb_daftar_jurnal")->select("id_jurnal",'nama_dosen',"nama_jurnal","link","studi", DB::raw("
                    CASE kategori
                        WHEN '0' THEN 'PAI'
                        WHEN '1' THEN 'AS'
                        WHEN '2' THEN 'PBA'
                        WHEN '3' THEN 'Ekonomi Syariah'
                        WHEN '4' THEN 'KPI'
                        ELSE 'unknown'
                    END AS kategori_label
                ")
        )->orderBy("id_jurnal","desc")->get();
            return  Datatables::of($query)->make(true);
        }else{
            return view("e_jurnal.index");
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("e_jurnal.tambah");
    }

   
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validates  = [
            "kategori"  => "required",
            "nama_dosen"  => "required",
            "nama_jurnal"  => "required",
            "link"  => "required",
            "studi"  => "required",
            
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
            $data['kategori'] = $request->kategori;
            $data['nama_dosen'] = $request->nama_dosen;
            $data['nama_jurnal'] = $request->nama_jurnal;
            $data['link'] = $request->link;
            $data['studi'] = $request->studi;
            $data['tgl_update'] = Carbon::now();
            $id = DB::table("tb_daftar_jurnal")->insertGetId($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.e_jurnal.view')."?id=".$id], 200);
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
        $data = DB::table("tb_daftar_jurnal")->select("id_jurnal",'nama_dosen',"nama_jurnal","link","studi", DB::raw("
                    CASE kategori
                        WHEN '0' THEN 'PAI'
                        WHEN '1' THEN 'AS'
                        WHEN '2' THEN 'PBA'
                        WHEN '3' THEN 'Ekonomi Syariah'
                        WHEN '4' THEN 'KPI'
                        ELSE 'unknown'
                    END AS kategori_label
                "))->where("id_jurnal",$id)->first();
        return view("e_jurnal.view",compact("data","id"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_daftar_jurnal")->where("id_jurnal",$id)->first();
        return view("e_jurnal.edit",compact("data","id"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validates  = [
            "kategori"  => "required",
            "nama_dosen"  => "required",
            "nama_jurnal"  => "required",
            "link"  => "required",
            "studi"  => "required",
            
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
            $data['kategori'] = $request->kategori;
            $data['nama_dosen'] = $request->nama_dosen;
            $data['nama_jurnal'] = $request->nama_jurnal;
            $data['link'] = $request->link;
            $data['studi'] = $request->studi;
            DB::table("tb_daftar_jurnal")->where("id_jurnal",$request->id)->update($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.e_jurnal.view')."?id=".$request->id], 200);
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
            DB::table("tb_daftar_jurnal")->where("id_jurnal",$id)->delete();
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil dihapus.","redirect" => route('admin.e_jurnal')], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }
}
