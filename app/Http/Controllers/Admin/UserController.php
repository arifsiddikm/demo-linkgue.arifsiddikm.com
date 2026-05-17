<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount('page')
            ->when($request->search, fn($q,$s) => $q->where('name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('username','like',"%$s%"))
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('is_active', $request->status))
            ->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('page.links');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);
        $user->update($request->only('name','email','role'));
        return back()->with('success','Data pengguna berhasil diperbarui.');
    }

    public function toggle(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success','Status pengguna berhasil diubah.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) return back()->with('error','Tidak bisa menghapus akun sendiri.');
        $user->delete();
        return back()->with('success','Pengguna berhasil dihapus.');
    }
}
