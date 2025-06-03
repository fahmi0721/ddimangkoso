<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Visitor;
use DataTables;
use Validator;
class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }

    public function index(){
        $perCountry = Visitor::select('city', DB::raw('count(*) as total'))
        ->groupBy('city')
        ->orderByDesc('total')
        ->get();

        $locations = Visitor::select('country', 'city', 'lat', 'lon')->get();

        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();
        $now = Carbon::now();

        // Statistik hari ini
        $countToday = Visitor::whereDate('created_at', $today)->count();

        // Statistik bulan ini
        $countMonth = Visitor::whereBetween('created_at', [$startOfMonth, $now])->count();

        // Statistik tahun ini
        $countYear = Visitor::whereBetween('created_at', [$startOfYear, $now])->count();

        // Statistik pengunjung online (aktif 5 menit terakhir)
        $onlineThreshold = $now->subMinutes(5);
        $countOnline = Visitor::where('created_at', '>=', $onlineThreshold)->count();
        return view("index",compact('perCountry', 'locations','countToday', 'countMonth', 'countYear', 'countOnline'));
    }


    
}
