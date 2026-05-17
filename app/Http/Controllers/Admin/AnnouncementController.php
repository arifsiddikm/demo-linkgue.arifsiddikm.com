<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(15);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $request->validate(['title'=>'required|max:200','content'=>'required','type'=>'required']);
        Announcement::create($request->only('title','content','type','is_active'));
        return back()->with('success','Pengumuman berhasil ditambahkan.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success','Pengumuman dihapus.');
    }
}
