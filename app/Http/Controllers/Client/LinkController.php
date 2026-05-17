<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LinkController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $page  = $user->page ?? Page::create([
            'user_id'      => $user->id,
            'title'        => $user->name,
            'is_published' => true,
        ]);
        $links = $page->links()->orderBy('sort_order')->get();
        return view('client.pages.index', compact('links', 'page'));
    }

    public function store(Request $request)
    {
        $isSocial = $request->boolean('is_social');

        $request->validate([
            'title'           => 'required|string|max:191',
            'url'             => ['required', 'string', 'max:500', $isSocial ? 'min:1' : 'url'],
            'link_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hover_animation' => 'nullable|string|max:30',
        ]);

        $page = auth()->user()->page;
        $max  = $page->links()->max('sort_order') ?? 0;

        $linkImage = null;
        if ($request->hasFile('link_image')) {
            $fn = time().'_link.'.$request->link_image->extension();
            $request->link_image->storeAs('link-images', $fn, 'public');
            $linkImage = $fn;
        }

        $page->links()->create([
            'title'           => $request->title,
            'url'             => $request->url,
            'icon'            => $request->icon,
            'icon_bg'         => $request->icon_bg    ?? '#eff6ff',
            'icon_color'      => $request->icon_color ?? '#3b82f6',
            'link_image'      => $linkImage,
            'hover_animation' => $request->hover_animation ?? 'none',
            'is_active'       => $request->boolean('is_active', true),
            'is_social'       => $isSocial,
            'sort_order'      => $max + 1,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => $isSocial ? 'Ikon sosial berhasil ditambahkan!' : 'Link berhasil ditambahkan!']);
        }
        return back()->with('success', $isSocial ? 'Ikon sosial berhasil ditambahkan!' : 'Link berhasil ditambahkan!');
    }

    public function edit(Link $link)
    {
        if ($link->page->user_id !== auth()->id()) abort(403);
        return response()->json($link);
    }

    public function update(Request $request, Link $link)
    {
        if ($link->page->user_id !== auth()->id()) abort(403);

        $isSocial = $request->boolean('is_social', (bool) $link->is_social);

        $request->validate([
            'title'           => 'required|string|max:191',
            'url'             => ['required', 'string', 'max:500', $isSocial ? 'min:1' : 'url'],
            'link_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hover_animation' => 'nullable|string|max:30',
        ]);

        $linkImage = $link->link_image;

        if ($request->remove_link_image == '1') {
            if ($linkImage) Storage::disk('public')->delete('link-images/'.$linkImage);
            $linkImage = null;
        }

        if ($request->hasFile('link_image')) {
            if ($linkImage) Storage::disk('public')->delete('link-images/'.$linkImage);
            $fn = time().'_link.'.$request->link_image->extension();
            $request->link_image->storeAs('link-images', $fn, 'public');
            $linkImage = $fn;
        }

        $link->update([
            'title'           => $request->title,
            'url'             => $request->url,
            'icon'            => $request->icon,
            'icon_bg'         => $request->icon_bg    ?? '#eff6ff',
            'icon_color'      => $request->icon_color ?? '#3b82f6',
            'link_image'      => $linkImage,
            'hover_animation' => $request->hover_animation ?? 'none',
            'is_active'       => $request->boolean('is_active'),
            'is_social'       => $isSocial,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Link berhasil diperbarui!']);
        }
        return back()->with('success', 'Link berhasil diperbarui!');
    }

    public function destroy(Link $link)
    {
        if ($link->page->user_id !== auth()->id()) abort(403);
        if ($link->link_image) Storage::disk('public')->delete('link-images/'.$link->link_image);
        $link->delete();
        return back()->with('success', 'Link dihapus.');
    }

    public function toggle(Request $request, Link $link)
    {
        if ($link->page->user_id !== auth()->id()) abort(403);
        $link->update(['is_active' => $request->boolean('is_active')]);
        return response()->json(['ok' => true]);
    }

    public function reorder(Request $request)
    {
        $page = auth()->user()->page;
        foreach ($request->order as $i => $id) {
            $page->links()->where('id', $id)->update(['sort_order' => $i + 1]);
        }
        return response()->json(['ok' => true]);
    }
}
