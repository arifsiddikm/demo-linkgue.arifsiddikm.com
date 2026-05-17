<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class VerifyEmailController extends Controller
{
    // Show "check your email" notice
    public function notice()
    {
        if (auth()->check() && auth()->user()->email_verified_at) {
            return redirect()->route('client.dashboard');
        }
        return view('auth.verify-email');
    }

    // Handle verification link click
    public function verify(Request $request, int $id, string $hash)
    {
        $user = User::findOrFail($id);

        // Validate hash
        if (!hash_equals(sha1($user->email), $hash)) {
            abort(403, 'Link verifikasi tidak valid.');
        }

        if ($user->email_verified_at) {
            return redirect()->route('login')->with('success', 'Email sudah terverifikasi. Silakan login.');
        }

        $user->update(['email_verified_at' => now()]);

        return redirect()->route('login')
            ->with('success', '✅ Email berhasil diverifikasi! Silakan login sekarang.')
            ->with('prefill_email', $user->email);
    }

    // Resend verification email
    public function resend(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan.');
        }
        if ($user->email_verified_at) {
            return back()->with('success', 'Email sudah terverifikasi. Silakan login.');
        }

        $sent = $this->sendVerificationEmail($user);
        if ($sent === true) {
            return back()->with('success', 'Email verifikasi berhasil dikirim ulang! Cek inbox/spam.');
        }
        return back()->with('error', 'Gagal kirim email: '.$sent);
    }

    // Static helper - called from AuthController on register
    public static function sendVerificationEmail(User $user): bool|string
    {
        $hash       = sha1($user->email);
        $verifyUrl  = url("/verify-email/{$user->id}/{$hash}");

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST', 'smtp.hostinger.com');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME', '');
            $mail->Password   = env('MAIL_PASSWORD', '');
            $mail->Port       = (int) env('MAIL_PORT', 465);
            $mail->CharSet    = 'UTF-8';
            $mail->SMTPSecure = env('MAIL_PORT', 465) == 587
                ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS
                : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;

            $mail->setFrom(env('MAIL_FROM_ADDRESS', ''), env('APP_NAME', 'LinkGue'));
            $mail->addAddress($user->email, $user->name);

            $mail->isHTML(true);
            $mail->Subject = 'Verifikasi Email - ' . env('APP_NAME', 'LinkGue');
            $mail->Body    = self::buildVerifyHtml($user, $verifyUrl);
            $mail->AltBody = "Halo {$user->name},\n\nVerifikasi email kamu di sini:\n{$verifyUrl}\n\n" . env('APP_NAME', 'LinkGue');

            $mail->send();
            return true;

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Verification email error: '.$e->getMessage());
            return $e->getMessage();
        }
    }

    private static function buildVerifyHtml(User $user, string $verifyUrl): string
    {
        $appName = env('APP_NAME', 'LinkGue');
        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f0f7ff;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f7ff;padding:40px 20px;">
  <tr><td align="center">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">
      <tr><td style="background:linear-gradient(135deg,#3b82f6,#2563eb);border-radius:16px 16px 0 0;padding:32px;text-align:center;">
        <h1 style="color:#fff;font-size:22px;font-weight:800;margin:0;">🔗 {$appName}</h1>
        <p style="color:rgba(255,255,255,.8);font-size:14px;margin:6px 0 0;">Verifikasi Alamat Email</p>
      </td></tr>
      <tr><td style="background:#fff;padding:36px 32px;">
        <h2 style="color:#1e293b;font-size:20px;font-weight:700;margin:0 0 12px;">Halo, {$user->name}! 👋</h2>
        <p style="color:#475569;font-size:15px;line-height:1.65;margin:0 0 24px;">
          Terima kasih sudah mendaftar di <strong>{$appName}</strong>!
          Klik tombol di bawah untuk memverifikasi alamat email kamu dan mulai menggunakan akun.
        </p>
        <table width="100%" cellpadding="0" cellspacing="0">
          <tr><td align="center" style="padding:8px 0 28px;">
            <a href="{$verifyUrl}"
               style="display:inline-block;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-size:16px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:12px;">
              ✅ Verifikasi Email Saya
            </a>
          </td></tr>
        </table>
        <p style="color:#64748b;font-size:13px;margin:0 0 8px;">Atau buka link ini di browser:</p>
        <p style="background:#f8faff;border:1px solid #e0efff;border-radius:8px;padding:10px 12px;font-size:12px;color:#3b82f6;word-break:break-all;margin:0 0 24px;">{$verifyUrl}</p>
        <p style="color:#94a3b8;font-size:13px;margin:0;">Jika kamu tidak mendaftar, abaikan email ini.</p>
      </td></tr>
      <tr><td style="background:#f8faff;border-radius:0 0 16px 16px;padding:20px 32px;text-align:center;border-top:1px solid #e0efff;">
        <p style="color:#94a3b8;font-size:12px;margin:0;">&copy; {$appName} — Platform Bio Link Indonesia</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
HTML;
    }
}
