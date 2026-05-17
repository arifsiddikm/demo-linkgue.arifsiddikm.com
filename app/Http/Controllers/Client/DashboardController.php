<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\Analytics;
use Carbon\Carbon;
class DashboardController extends Controller {
    public function index() {
        $user = auth()->user(); $page = $user->page;
        $stats = ['total_views'=>$page?$page->total_views:0,'total_clicks'=>$page?$page->total_clicks:0,'total_links'=>$page?$page->links()->count():0,'views_today'=>$page?Analytics::where('page_id',$page->id)->where('type','view')->whereDate('created_at',today())->count():0];
        $labels=$views=$clicks=[];
        for($i=6;$i>=0;$i--){$day=Carbon::now()->subDays($i);$labels[]=$day->format('d M');$views[]=$page?Analytics::where('page_id',$page->id)->where('type','view')->whereDate('created_at',$day)->count():0;$clicks[]=$page?Analytics::where('page_id',$page->id)->where('type','click')->whereDate('created_at',$day)->count():0;}
        return view('client.dashboard.index',compact('stats'))->with(['chart_labels'=>$labels,'chart_views'=>$views,'chart_clicks'=>$clicks]);
    }
}
