<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $d['title']='Dashboard';
        $d['tot_writing']=DB::table('writings')->count();
        $d['tot_unduhans']=DB::table('unduhans')->count();
        $d['tot_galleries']=DB::table('galleries')->count();
        return view('a.pages.dashboard',$d);
    }

    public function chartData(Request $request)
    {
        $range = $request->input('range', '7days');
        $start = null;
        $end = now();

        switch ($range) {
            case 'today':
                $start = Carbon::today();
                break;
            case 'month':
                $start = now()->startOfMonth();
                break;
            case 'custom':
                $start = Carbon::parse($request->input('start'));
                $end = Carbon::parse($request->input('end'));
                break;
            default: // '7days'
                $start = now()->subDays(6)->startOfDay();
                break;
        }

        $data = DB::table('visitors')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Generate data lengkap per tanggal
        $dates = [];
        $totals = [];

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $d = $date->format('Y-m-d');
            $found = $data->firstWhere('date', $d);
            $dates[] = $d;
            $totals[] = $found ? $found->total : 0;
        }

        return response()->json([
            'dates' => $dates,
            'totals' => $totals,
        ]);
    }

    public function topPages()
    {
        $topPages = DB::table('visitors')
            ->select('url', DB::raw('COUNT(*) as visit_count'))
            ->groupBy('url')
            ->orderByDesc('visit_count')
            ->limit(5)
            ->get();

        return response()->json($topPages);
    }

    public function deviceStats()
    {
        $deviceStats = DB::table('visitors')
            ->select('device_type', DB::raw('COUNT(*) as count'))
            ->groupBy('device_type')
            ->get();

        return response()->json($deviceStats);
    }

}
