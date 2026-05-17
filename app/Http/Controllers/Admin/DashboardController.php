<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Page;
use App\Models\Analytics;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'    => User::where('role','user')->count(),
            'new_users_today'=> User::whereDate('created_at', today())->count(),
            'total_pages'    => Page::count(),
            'active_pages'   => Page::where('is_published', true)->count(),
            'total_clicks'   => Analytics::where('type','click')->count(),
            'total_views'    => Analytics::where('type','view')->count(),
        ];

        $recent_users = User::where('role','user')->latest()->take(8)->get();
        $popular_pages = Page::with('user')->orderBy('total_views','desc')->take(10)->get();

        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $labels[] = $day->format('d M');
            $data[] = Analytics::where('type','click')->whereDate('created_at', $day)->count();
        }

        return view('admin.dashboard', compact('stats','recent_users','popular_pages'))
            ->with(['chart_labels' => $labels, 'chart_data' => $data]);
    }

    public function notifications()
    {
        return view('admin.notifications');
    }
}
