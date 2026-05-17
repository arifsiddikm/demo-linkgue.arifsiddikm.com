<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        return view('client.profile.index');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => ['required','string','max:30','regex:/^[a-zA-Z0-9_]+$/','unique:users,username,'.$user->id],
            'email'    => 'required|email|unique:users,email,'.$user->id,
        ],[
            'username.regex' => 'Username hanya boleh huruf, angka, underscore.',
        ]);
        $user->update($request->only('name','username','email'));
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);
        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }
        auth()->user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password berhasil diubah.');
    }

    public function deleteAccount(Request $request)
    {
        $request->validate(['confirm_delete' => 'required|in:HAPUS']);
        $user = auth()->user();
        if ($user->avatar) Storage::disk('public')->delete('avatars/'.$user->avatar);
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        return redirect()->route('home')->with('success', 'Akun berhasil dihapus.');
    }

    public function settings()
    {
        return view('client.settings.index');
    }
}
