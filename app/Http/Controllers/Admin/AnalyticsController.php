<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Analytics;
use App\Models\Page;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        $labels = [];
        $views = [];
        $clicks = [];
        for ($i=29;$i>=0;$i--) {
            $day = Carbon::now()->subDays($i);
            $labels[] = $day->format('d M');
            $views[]   = Analytics::where('type','view')->whereDate('created_at',$day)->count();
            $clicks[]  = Analytics::where('type','click')->whereDate('created_at',$day)->count();
        }
        $popular = Page::with('user')->orderBy('total_clicks','desc')->take(10)->get();
        return view('admin.analytics.index', compact('labels','views','clicks','popular'));
    }
}
