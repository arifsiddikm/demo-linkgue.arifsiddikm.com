<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Analytics;
use App\Models\Link;

class PublicPageController extends Controller
{
    public function show(string $username)
    {
        $user = User::where('username', $username)
                    ->where('is_active', true)
                    ->firstOrFail();

        $page = $user->page;

        // If no page or not published, show a "coming soon" view
        if (!$page || !$page->is_published) {
            return view('public.coming-soon', compact('user'));
        }

        $links = $page->links()
                    ->where('is_active', true)
                    ->where('is_social', false)
                    ->orderBy('sort_order')
                    ->get();

        $socialLinks = $page->links()
                    ->where('is_active', true)
                    ->where('is_social', true)
                    ->orderBy('sort_order')
                    ->get();

        return view('public.page', compact('user', 'page', 'links', 'socialLinks'));
    }

    public function trackClick(int $linkId)
    {
        $link = Link::find($linkId);
        if ($link) {
            $link->increment('total_clicks');
            if ($link->page) {
                $link->page->increment('total_clicks');
            }
            Analytics::create([
                'page_id'    => $link->page_id,
                'link_id'    => $linkId,
                'type'       => 'click',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'referer'    => request()->header('referer'),
                'created_at' => now(),
            ]);
        }
        return response()->json(['ok' => true]);
    }

    public function trackView(string $username)
    {
        $user = User::where('username', $username)->first();
        if ($user && $user->page) {
            $user->page->increment('total_views');
            Analytics::create([
                'page_id'    => $user->page->id,
                'type'       => 'view',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'referer'    => request()->header('referer'),
                'created_at' => now(),
            ]);
        }
        return response()->json(['ok' => true]);
    }
}
