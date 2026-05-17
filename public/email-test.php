<?php
/**
 * LinkGue - Email Debug Test
 * Akses: http://localhost:8000/email-test.php
 * HAPUS FILE INI SETELAH SELESAI TESTING!
 */

// Load Laravel env
$envPath = dirname(__DIR__).'/.env';
$env = [];
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
    }
}

$cfg = [
    'host'       => $env['MAIL_HOST']         ?? 'smtp.hostinger.com',
    'port'       => (int)($env['MAIL_PORT']   ?? 465),
    'username'   => $env['MAIL_USERNAME']      ?? '',
    'password'   => $env['MAIL_PASSWORD']      ?? '',
    'encryption' => $env['MAIL_ENCRYPTION']    ?? 'ssl',
    'from'       => $env['MAIL_FROM_ADDRESS']  ?? '',
    'from_name'  => str_replace('${APP_NAME}', $env['APP_NAME'] ?? 'LinkGue', $env['MAIL_FROM_NAME'] ?? 'LinkGue'),
    'admin'      => $env['ADMIN_EMAIL']        ?? '',
];

$result   = null;
$testTo   = $_POST['test_to']   ?? $cfg['admin'];
$testSend = isset($_POST['send']);

// ── Send test ──────────────────────────────────────────────────────────────
if ($testSend && $testTo) {
    $vendorPM = dirname(__DIR__).'/vendor/phpmailer/phpmailer/src/PHPMailer.php';
    if (!file_exists($vendorPM)) {
        $result = ['ok' => false, 'msg' => 'PHPMailer belum di-install. Jalankan: composer require phpmailer/phpmailer'];
    } else {
        require_once $vendorPM;
        require_once dirname($vendorPM).'/SMTP.php';
        require_once dirname($vendorPM).'/Exception.php';

        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->SMTPDebug  = 0;
            $mail->isSMTP();
            $mail->Host       = $cfg['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $cfg['username'];
            $mail->Password   = $cfg['password'];
            $mail->Port       = $cfg['port'];
            $mail->CharSet    = 'UTF-8';

            if ($cfg['encryption'] === 'ssl') {
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($cfg['encryption'] === 'tls') {
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->setFrom($cfg['from'], $cfg['from_name']);
            $mail->addAddress($testTo);
            $mail->isHTML(true);
            $mail->Subject = '✅ Test Email LinkGue - ' . date('d M Y H:i:s');
            $mail->Body    = '<h2 style="color:#3b82f6;">Test Email Berhasil! 🎉</h2>
                <p>Email ini dikirim dari debug tool <strong>LinkGue</strong>.</p>
                <ul>
                    <li>Host: <code>'.$cfg['host'].'</code></li>
                    <li>Port: <code>'.$cfg['port'].'</code></li>
                    <li>Encryption: <code>'.$cfg['encryption'].'</code></li>
                    <li>From: <code>'.$cfg['from'].'</code></li>
                    <li>Waktu: <code>'.date('d M Y H:i:s').'</code></li>
                </ul>';
            $mail->AltBody = 'Test Email LinkGue berhasil dikirim. Host: '.$cfg['host'].' Port: '.$cfg['port'];

            $mail->send();
            $result = ['ok' => true, 'msg' => 'Email berhasil dikirim ke <strong>'.$testTo.'</strong>! Cek inbox/spam.'];
        } catch (PHPMailer\PHPMailer\Exception $e) {
            $result = ['ok' => false, 'msg' => 'PHPMailer Error: ' . $e->getMessage()];
        } catch (Throwable $e) {
            $result = ['ok' => false, 'msg' => 'Error: ' . $e->getMessage()];
        }
    }
}

// ── SMTP Socket Test ────────────────────────────────────────────────────────
function testSmtpSocket(string $host, int $port): array {
    $start = microtime(true);
    $sock  = @fsockopen(
        ($port === 465 ? 'ssl://' : '') . $host,
        $port, $errno, $errstr, 5
    );
    $ms = round((microtime(true) - $start) * 1000);
    if ($sock) { fclose($sock); return ['ok' => true,  'ms' => $ms, 'msg' => "Terhubung ({$ms}ms)"]; }
    return ['ok' => false, 'ms' => $ms, 'msg' => "Gagal: [{$errno}] {$errstr}"];
}

$socketTest = testSmtpSocket($cfg['host'], $cfg['port']);

// ── PHPMailer check ─────────────────────────────────────────────────────────
$pmInstalled = file_exists(dirname(__DIR__).'/vendor/phpmailer/phpmailer/src/PHPMailer.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Email Debug - LinkGue</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Segoe UI',Arial,sans-serif;background:#f0f7ff;padding:2rem;color:#1e293b}
  .wrap{max-width:720px;margin:0 auto}
  h1{font-size:1.4rem;font-weight:800;color:#1e293b;margin-bottom:.3rem}
  .subtitle{font-size:.85rem;color:#64748b;margin-bottom:1.5rem}
  .warn{background:#fef3c7;border:1px solid #fde68a;border-radius:8px;padding:.65rem 1rem;font-size:.82rem;color:#92400e;margin-bottom:1.5rem}
  .card{background:#fff;border:1.5px solid #e0efff;border-radius:14px;padding:1.5rem;margin-bottom:1.25rem;box-shadow:0 2px 10px rgba(59,130,246,.05)}
  .card h2{font-size:.95rem;font-weight:700;color:#1e293b;margin-bottom:1rem;padding-bottom:.65rem;border-bottom:1px solid #e0efff}
  .row{display:flex;justify-content:space-between;align-items:center;padding:.45rem 0;border-bottom:1px solid #f0f4ff;font-size:.88rem}
  .row:last-child{border-bottom:none}
  .row .label{color:#64748b;font-weight:500}
  .row .val{font-family:monospace;color:#1e293b;font-size:.85rem;max-width:380px;word-break:break-all;text-align:right}
  .badge{display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .7rem;border-radius:50px;font-size:.75rem;font-weight:700}
  .ok{background:#d1fae5;color:#065f46}
  .fail{background:#fee2e2;color:#991b1b}
  .warn-badge{background:#fef3c7;color:#92400e}
  .alert{padding:.85rem 1rem;border-radius:10px;font-size:.88rem;margin-bottom:1.25rem;display:flex;gap:.6rem;align-items:flex-start}
  .alert-ok{background:#d1fae5;color:#065f46;border:1px solid #a7f3d0}
  .alert-fail{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
  .form-input{width:100%;padding:.6rem .9rem;border:1.5px solid #bfdbfe;border-radius:8px;font-size:.9rem;outline:none;font-family:inherit}
  .form-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.15)}
  .btn{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.4rem;border-radius:9px;font-size:.9rem;font-weight:600;cursor:pointer;border:none;transition:all .2s;font-family:inherit}
  .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;box-shadow:0 2px 8px rgba(59,130,246,.3)}
  .btn-primary:hover{transform:translateY(-1px);box-shadow:0 4px 14px rgba(59,130,246,.4)}
  .btn-danger{background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff}
  code{background:#f1f5f9;padding:.1rem .4rem;border-radius:4px;font-size:.82rem;color:#1e293b}
  .step{display:flex;gap:.75rem;align-items:flex-start;padding:.6rem 0}
  .step-num{width:24px;height:24px;border-radius:50%;background:#3b82f6;color:#fff;font-size:.72rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:.1rem}
  .step-text{font-size:.85rem;color:#374151;line-height:1.5}
  .hint{font-size:.78rem;color:#94a3b8;margin-top:.25rem}
</style>
</head>
<body>
<div class="wrap">

  <h1>🔧 Email Debug Tool — LinkGue</h1>
  <p class="subtitle">Halaman ini untuk debugging konfigurasi SMTP email.</p>
  <div class="warn">⚠️ <strong>PENTING:</strong> Hapus file <code>public/email-test.php</code> setelah selesai testing! File ini menampilkan kredensial SMTP.</div>

  <?php if ($result): ?>
  <div class="alert <?= $result['ok'] ? 'alert-ok' : 'alert-fail' ?>">
    <span style="font-size:1.2rem"><?= $result['ok'] ? '✅' : '❌' ?></span>
    <div><?= $result['msg'] ?></div>
  </div>
  <?php endif; ?>

  <!-- ENV Config -->
  <div class="card">
    <h2>📋 Konfigurasi dari .env</h2>
    <?php foreach ([
      'MAIL_HOST'         => $cfg['host'],
      'MAIL_PORT'         => $cfg['port'],
      'MAIL_ENCRYPTION'   => $cfg['encryption'],
      'MAIL_USERNAME'     => $cfg['username'],
      'MAIL_PASSWORD'     => str_repeat('●', min(strlen($cfg['password']), 8)) . ' (' . strlen($cfg['password']) . ' chars)',
      'MAIL_FROM_ADDRESS' => $cfg['from'],
      'MAIL_FROM_NAME'    => str_replace('${APP_NAME}', $env['APP_NAME'] ?? 'LinkGue', $cfg['from_name']),
      'ADMIN_EMAIL'       => $cfg['admin'],
    ] as $k => $v): ?>
    <div class="row">
      <span class="label"><?= $k ?></span>
      <span class="val"><?= htmlspecialchars($v ?: '(kosong)') ?></span>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Status Checks -->
  <div class="card">
    <h2>🔍 Status Checks</h2>

    <!-- Socket test -->
    <div class="row">
      <span class="label">SMTP Socket (<?= $cfg['host'] ?>:<?= $cfg['port'] ?>)</span>
      <span class="badge <?= $socketTest['ok'] ? 'ok' : 'fail' ?>">
        <?= $socketTest['ok'] ? '✅ ' : '❌ ' ?><?= htmlspecialchars($socketTest['msg']) ?>
      </span>
    </div>

    <!-- PHPMailer -->
    <div class="row">
      <span class="label">PHPMailer Library</span>
      <span class="badge <?= $pmInstalled ? 'ok' : 'fail' ?>">
        <?= $pmInstalled ? '✅ Terinstall' : '❌ Belum install — jalankan: composer require phpmailer/phpmailer' ?>
      </span>
    </div>

    <!-- Config completeness -->
    <div class="row">
      <span class="label">Kredensial Lengkap</span>
      <span class="badge <?= ($cfg['username'] && $cfg['password'] && $cfg['from']) ? 'ok' : 'fail' ?>">
        <?= ($cfg['username'] && $cfg['password'] && $cfg['from']) ? '✅ Lengkap' : '❌ Ada yang kosong' ?>
      </span>
    </div>

    <!-- Encryption recommendation -->
    <div class="row">
      <span class="label">Konfigurasi Port/Enkripsi</span>
      <?php
        $portOk = ($cfg['port'] === 465 && $cfg['encryption'] === 'ssl')
               || ($cfg['port'] === 587 && $cfg['encryption'] === 'tls');
      ?>
      <span class="badge <?= $portOk ? 'ok' : 'warn-badge' ?>">
        <?= $portOk ? '✅ Sesuai' : '⚠️ Port 465→ssl atau 587→tls' ?>
      </span>
    </div>
  </div>

  <!-- Send Test -->
  <div class="card">
    <h2>📨 Kirim Test Email</h2>
    <form method="POST">
      <div style="display:flex;gap:.65rem;margin-bottom:.85rem;">
        <input type="email" name="test_to" class="form-input"
               value="<?= htmlspecialchars($testTo) ?>" placeholder="Kirim ke email..." required>
        <button type="submit" name="send" class="btn btn-primary" style="white-space:nowrap">
          🚀 Kirim Test
        </button>
      </div>
      <div class="hint">Email test akan dikirim menggunakan konfigurasi SMTP dari .env di atas.</div>
    </form>
  </div>

  <!-- Troubleshoot -->
  <div class="card">
    <h2>🛠️ Troubleshoot Umum</h2>

    <div style="margin-bottom:1rem;">
      <div style="font-size:.85rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Jika Socket GAGAL terhubung:</div>
      <div class="step"><div class="step-num">1</div><div class="step-text">Coba ganti port: <code>MAIL_PORT=587</code> dan <code>MAIL_ENCRYPTION=tls</code> di .env</div></div>
      <div class="step"><div class="step-num">2</div><div class="step-text">Pastikan hosting/VPS tidak blokir port SMTP (465/587). Beberapa shared hosting memblokir outbound SMTP.</div></div>
      <div class="step"><div class="step-num">3</div><div class="step-text">Cek apakah akun email Hostinger aktif dan belum suspend di cPanel Hostinger.</div></div>
    </div>

    <div style="margin-bottom:1rem;">
      <div style="font-size:.85rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Jika Socket OK tapi Email Gagal:</div>
      <div class="step"><div class="step-num">1</div><div class="step-text">Pastikan username = alamat email lengkap: <code>noreply@arifsiddikm.com</code> (bukan hanya <code>noreply</code>)</div></div>
      <div class="step"><div class="step-num">2</div><div class="step-text">Cek password email di cPanel Hostinger → Email Accounts → Manage password.</div></div>
      <div class="step"><div class="step-num">3</div><div class="step-text">Pastikan PHPMailer terinstall: <code>composer require phpmailer/phpmailer</code></div></div>
    </div>

    <div>
      <div style="font-size:.85rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Alternatif: Gunakan Gmail SMTP (lebih stabil untuk dev):</div>
      <pre style="background:#f8faff;border:1px solid #e0efff;border-radius:8px;padding:.85rem;font-size:.78rem;overflow-x:auto;color:#374151;">MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailkamu@gmail.com
MAIL_PASSWORD=xxxx-xxxx-xxxx-xxxx  # App Password (bukan password biasa)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=emailkamu@gmail.com</pre>
      <div class="hint" style="margin-top:.4rem;">Aktifkan 2FA di Gmail → Security → App Passwords → buat app password.</div>
    </div>
  </div>

  <div style="text-align:center;font-size:.78rem;color:#94a3b8;margin-top:.5rem;">
    <strong>⚠️ Hapus file ini setelah selesai!</strong>
    <code>rm public/email-test.php</code>
  </div>

</div>
</body>
</html>
