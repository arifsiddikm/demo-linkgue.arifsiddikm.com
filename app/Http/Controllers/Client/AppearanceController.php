<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppearanceController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $page  = $user->page;
        $links = $page ? $page->links()->where('is_active', true)->orderBy('sort_order')->get() : collect();
        return view('client.appearance.index', compact('page', 'links'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'title'        => 'nullable|max:191',
            'bio'          => 'nullable|max:500',
            'username'     => ['nullable','string','max:30','regex:/^[a-zA-Z0-9_]+$/','unique:users,username,'.$user->id],
            'avatar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bg_image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'bg_color_1'   => 'nullable|max:20',
            'bg_color_2'   => 'nullable|max:20',
            'accent_color' => 'nullable|max:20',
            'card_style'   => 'nullable|in:rounded,pill,square',
        ], [
            'username.regex'  => 'Username hanya huruf, angka, dan underscore.',
            'username.unique' => 'Username sudah dipakai.',
        ]);

        $page = $user->page;

        // Avatar upload
        if ($request->hasFile('avatar')) {
            $fn = time().'_av.'.$request->avatar->extension();
            $request->avatar->storeAs('avatars', $fn, 'public');
            if ($user->avatar) Storage::disk('public')->delete('avatars/'.$user->avatar);
            $user->update(['avatar' => $fn]);
        }

        // Username update
        if ($request->filled('username') && $request->username !== $user->username) {
            $user->update(['username' => strtolower(trim($request->username))]);
        }

        // Background image handling
        $bgImage = $page->bg_image ?? null;

        if ($request->remove_bg_image == '1') {
            if ($bgImage) Storage::disk('public')->delete('backgrounds/'.$bgImage);
            $bgImage = null;
        }

        if ($request->hasFile('bg_image')) {
            if ($bgImage) Storage::disk('public')->delete('backgrounds/'.$bgImage);
            $fn2 = time().'_bg.'.$request->bg_image->extension();
            $request->bg_image->storeAs('backgrounds', $fn2, 'public');
            $bgImage = $fn2;
        }

        // Update page
        $page->update([
            'title'             => $request->title ?: $user->name,
            'bio'               => $request->bio,
            'bg_color_1'        => $request->bg_color_1   ?? '#eff6ff',
            'bg_color_2'        => $request->bg_color_2   ?? '#dbeafe',
            'accent_color'      => $request->accent_color ?? '#3b82f6',
            'card_style'        => $request->card_style   ?? 'rounded',
            'bg_image'          => $bgImage,
            'show_branding'     => $request->boolean('show_branding'),
            'show_social_icons' => $request->boolean('show_social_icons'),
            'is_published'      => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Tampilan berhasil disimpan! 🎉');
    }
}
