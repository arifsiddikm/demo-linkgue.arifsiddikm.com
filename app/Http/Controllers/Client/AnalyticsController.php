<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\Analytics;
use Carbon\Carbon;
class AnalyticsController extends Controller {
    public function index() {
        $page=auth()->user()->page; $labels=$views=$clicks=[];
        for($i=29;$i>=0;$i--){$day=Carbon::now()->subDays($i);$labels[]=$day->format('d M');$views[]=$page?Analytics::where('page_id',$page->id)->where('type','view')->whereDate('created_at',$day)->count():0;$clicks[]=$page?Analytics::where('page_id',$page->id)->where('type','click')->whereDate('created_at',$day)->count():0;}
        $topLinks=$page?$page->links()->orderBy('total_clicks','desc')->take(10)->get():collect();
        return view('client.analytics.index',compact('labels','views','clicks','topLinks','page'));
    }
}
