<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $pages = Page::with('user')
            ->when($request->search, fn($q,$s) => $q->where('title','like',"%$s%")->orWhereHas('user', fn($uq) => $uq->where('username','like',"%$s%")))
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('is_published', $request->status))
            ->orderBy('total_views','desc')->paginate(20);
        return view('admin.pages.index', compact('pages'));
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return back()->with('success','Halaman berhasil dihapus.');
    }
}
