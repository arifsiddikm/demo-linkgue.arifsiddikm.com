<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->login)
                    ->orWhere('username', $request->login)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Email/username atau password salah.'])->onlyInput('login');
        }

        if (!$user->is_active) {
            return back()->withErrors(['login' => 'Akun kamu dinonaktifkan. Hubungi admin.']);
        }

        // Check email verification if enabled
        if (Setting::get('email_verification', '0') === '1'
            && !$user->email_verified_at
            && !$user->isAdmin()
        ) {
            return back()->withErrors([
                'login' => 'Email kamu belum diverifikasi. Cek inbox/spam atau minta kirim ulang di bawah.'
            ])->onlyInput('login')->with('unverified_email', $user->email);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('client.dashboard');
    }

    public function showRegister()
    {
        if (Setting::get('allow_registration', '1') === '0') {
            return redirect()->route('login')->with('error', 'Pendaftaran akun baru sedang ditutup sementara.');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        if (Setting::get('allow_registration', '1') === '0') {
            return back()->withErrors(['login' => 'Pendaftaran akun baru sedang ditutup sementara.']);
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => ['required','string','max:30','unique:users','regex:/^[a-zA-Z0-9_]+$/'],
            'email'    => 'required|email|max:191|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms'    => 'accepted',
        ], [
            'username.regex'  => 'Username hanya boleh huruf, angka, dan underscore.',
            'username.unique' => 'Username sudah dipakai.',
            'email.unique'    => 'Email sudah terdaftar.',
            'terms.accepted'  => 'Kamu harus menyetujui syarat & ketentuan.',
        ]);

        $emailVerifEnabled = Setting::get('email_verification', '0') === '1';

        $user = User::create([
            'name'              => $request->name,
            'username'          => strtolower($request->username),
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => 'user',
            'is_active'         => true,
            'email_verified_at' => $emailVerifEnabled ? null : now(),
        ]);

        // Auto-create page
        Page::create([
            'user_id'           => $user->id,
            'title'             => $user->name,
            'is_published'      => true,
            'bg_color_1'        => '#eff6ff',
            'bg_color_2'        => '#dbeafe',
            'accent_color'      => '#3b82f6',
            'card_style'        => 'rounded',
            'show_branding'     => true,
            'show_social_icons' => false,
        ]);

        // SEND verification email if enabled
        if ($emailVerifEnabled) {
            $sent = VerifyEmailController::sendVerificationEmail($user);

            if ($sent === true) {
                return redirect()->route('login')
                    ->with('success', '🎉 Akun berhasil dibuat! Link verifikasi dikirim ke ' . $user->email . '. Silakan cek inbox atau folder spam sebelum login.');
            } else {
                // Email failed but account created - show link fallback
                $hash      = sha1($user->email);
                $verifyUrl = url("/verify-email/{$user->id}/{$hash}");
                return redirect()->route('login')
                    ->with('success', 'Akun dibuat! Email verifikasi gagal terkirim.')
                    ->with('verify_link', $verifyUrl)
                    ->with('verify_email_error', $sent);
            }
        }

        // No verification needed - login directly
        Auth::login($user);
        return redirect()->route('client.dashboard')
            ->with('success', 'Selamat datang di LinkGue, '.$user->name.'! 🎉');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }
}
