<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        // Always show success to prevent email enumeration
        if (!$user) {
            return back()->with('success', 'Jika email terdaftar, link reset akan dikirim ke inbox kamu.');
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetUrl = url('/reset-password/'.$token.'?email='.urlencode($request->email));

        $sent = $this->sendResetEmail($user, $resetUrl);

        if ($sent === true) {
            return back()->with('success', 'Link reset password berhasil dikirim! Cek inbox atau folder spam kamu.');
        }

        // Fallback: show link directly (dev/debug mode)
        return back()
            ->with('reset_link', $resetUrl)
            ->with('error', 'Email gagal terkirim. Error: '.$sent.' | Gunakan link di bawah ini untuk reset password:');
    }

    private function sendResetEmail(User $user, string $resetUrl): bool|string
    {
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

            // SMTP Config - Hostinger SSL
            $mail->isSMTP();
            $mail->Host        = env('MAIL_HOST', 'smtp.hostinger.com');
            $mail->SMTPAuth    = true;
            $mail->Username    = env('MAIL_USERNAME', 'noreply@arifsiddikm.com');
            $mail->Password    = env('MAIL_PASSWORD', '');
            $mail->SMTPSecure  = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS; // SSL
            $mail->Port        = (int) env('MAIL_PORT', 465);
            $mail->CharSet     = 'UTF-8';

            // Sender & Recipient
            $mail->setFrom(
                env('MAIL_FROM_ADDRESS', 'noreply@arifsiddikm.com'),
                env('MAIL_FROM_NAME', 'LinkGue')
            );
            $mail->addAddress($user->email, $user->name);
            $mail->addReplyTo(env('ADMIN_EMAIL', 'arifsiddikmuharam@gmail.com'), 'LinkGue Support');

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Reset Password - LinkGue';
            $mail->Body    = $this->buildEmailHtml($user, $resetUrl);
            $mail->AltBody = "Halo {$user->name},\n\nKamu meminta reset password. Buka link ini:\n{$resetUrl}\n\nLink berlaku 60 menit.\n\nLinkGue";

            $mail->send();
            return true;

        } catch (\PHPMailer\PHPMailer\Exception $e) {
            \Illuminate\Support\Facades\Log::error('PHPMailer Error: '.$e->getMessage());
            return $e->getMessage();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Mail Error: '.$e->getMessage());
            return $e->getMessage();
        }
    }

    private function buildEmailHtml(User $user, string $resetUrl): string
    {
        $appName = config('app.name', 'LinkGue');
        $appUrl  = config('app.url');

        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f0f7ff;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f7ff;padding:40px 20px;">
  <tr><td align="center">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">

      <!-- Header -->
      <tr><td style="background:linear-gradient(135deg,#3b82f6,#2563eb);border-radius:16px 16px 0 0;padding:32px;text-align:center;">
        <div style="width:48px;height:48px;background:rgba(255,255,255,.2);border-radius:12px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
          <span style="font-size:24px;">🔗</span>
        </div>
        <h1 style="color:#fff;font-size:22px;font-weight:800;margin:0;letter-spacing:-0.5px;">{$appName}</h1>
        <p style="color:rgba(255,255,255,.8);font-size:14px;margin:6px 0 0;">Reset Password</p>
      </td></tr>

      <!-- Body -->
      <tr><td style="background:#ffffff;padding:36px 32px;">
        <h2 style="color:#1e293b;font-size:20px;font-weight:700;margin:0 0 12px;">Halo, {$user->name}! 👋</h2>
        <p style="color:#475569;font-size:15px;line-height:1.65;margin:0 0 24px;">
          Kamu baru saja meminta reset password untuk akun <strong>LinkGue</strong> kamu.
          Klik tombol di bawah untuk membuat password baru.
        </p>

        <!-- CTA Button -->
        <table width="100%" cellpadding="0" cellspacing="0">
          <tr><td align="center" style="padding:8px 0 28px;">
            <a href="{$resetUrl}"
               style="display:inline-block;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-size:16px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:12px;letter-spacing:0.2px;">
              🔐 Reset Password Saya
            </a>
          </td></tr>
        </table>

        <!-- Warning -->
        <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:10px;padding:14px 16px;margin-bottom:24px;">
          <p style="color:#92400e;font-size:13px;margin:0;line-height:1.5;">
            ⏰ <strong>Link berlaku selama 60 menit.</strong> Setelah itu kamu perlu request ulang.
          </p>
        </div>

        <!-- Fallback link -->
        <p style="color:#64748b;font-size:13px;line-height:1.5;margin:0 0 8px;">
          Jika tombol di atas tidak bisa diklik, salin dan buka link ini di browser:
        </p>
        <p style="background:#f8faff;border:1px solid #e0efff;border-radius:8px;padding:10px 12px;font-size:12px;color:#3b82f6;word-break:break-all;margin:0 0 24px;">
          {$resetUrl}
        </p>

        <p style="color:#94a3b8;font-size:13px;margin:0;">
          Jika kamu tidak meminta reset password, abaikan email ini. Password kamu tidak akan berubah.
        </p>
      </td></tr>

      <!-- Footer -->
      <tr><td style="background:#f8faff;border-radius:0 0 16px 16px;padding:20px 32px;text-align:center;border-top:1px solid #e0efff;">
        <p style="color:#94a3b8;font-size:12px;margin:0;">
          &copy; {date('Y')} {$appName} &mdash; Platform Bio Link Indonesia
          <br><a href="{$appUrl}" style="color:#3b82f6;text-decoration:none;">{$appUrl}</a>
        </p>
      </td></tr>

    </table>
  </td></tr>
</table>
</body>
</html>
HTML;
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Token tidak valid atau sudah kadaluarsa.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Link sudah kadaluarsa. Silakan minta link baru.']);
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru kamu.');
    }
}
