<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DataTables;
use Validator;
class ArtikelController extends Controller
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
            $query = DB::table("tb_artikel")->select('id_artikel',"judul","tgl_update","kategori")->orderBy("id_artikel","desc")->get();
            return  Datatables::of($query)->make(true);
        }else{
            return view("artikel.index");
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = DB::table("tb_artikel")->select('kategori')->distinct()->orderBy("kategori")->get();
        return view("artikel.tambah",compact("kategoris"));
    }

   
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validates 	= [
            "judul"  => "required",
            "isi"  => "required",
            "publish"  => "required",
            
        ];
        if(empty($request->kategori) && empty($request->kategorib)){
            $validates += ["kategori" => "required"];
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
            $kategori = empty($request->kategori) ? $request->kategorib : $request->kategori;
            $data['judul'] = $request->judul;
            $data['isi'] = $request->isi;
            $data['kategori'] = $kategori;
            $data['publish'] = $request->publish;
            $data['tgl_update'] = Carbon::now();
            $id = DB::table("tb_artikel")->insertGetId($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.artikel.view')."?id=".$id], 200);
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
        $data = DB::table("tb_artikel")->where("id_artikel",$id)->first();
        return view("artikel.view",compact("data","id"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DB::table("tb_artikel")->where("id_artikel",$id)->first();
        $kategoris = DB::table("tb_artikel")->select('kategori')->distinct()->orderBy("kategori")->get();
        return view("artikel.edit",compact("data","id","kategoris"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validates  = [
            "judul"  => "required",
            "isi"  => "required",
            
        ];
        if(empty($request->kategori) && empty($request->kategorib)){
            $validates += ["kategori" => "required"];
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
            $kategori = empty($request->kategori) ? $request->kategorib : $request->kategori;
            $data['judul'] = $request->judul;
            $data['isi'] = $request->isi;
            $data['kategori'] = $kategori;
            $data['tgl_update'] = Carbon::now();
            DB::table("tb_artikel")->where("id_artikel",$request->id)->update($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil disimpan.","redirect" => route('admin.artikel.view')."?id=".$request->id], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }

    /**
     * Publih the specified resource in storage.
     */
    public function publish(Request $request)
    {
        $validates  = [
            "id"  => "required",
            "status"  => "required",
            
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
            $data['publish'] = $request->status;
            DB::table("tb_artikel")->where("id_artikel",$request->id)->update($data);
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil update.","redirect" => route('admin.artikel.view')."?id=".$request->id], 200);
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
            DB::table("tb_artikel")->where("id_artikel",$id)->delete();
            DB::commit();
            return response()->json(['status'=>'success', 'messages'=>"Data berhasil dihapus.","redirect" => route('admin.artikel')], 200);
        } catch(QueryException $e) { 
            DB::rollback();
            return response()->json(['status'=>'error','messages'=> $e->errorInfo ], 500);
        }
    }
}
