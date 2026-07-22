<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$autoloadCandidates = [
    __DIR__ . '/../vendor/autoload.php',
    __DIR__ . '/../../vendor/autoload.php',
    __DIR__ . '/../../../vendor/autoload.php',
    __DIR__ . '/../../../../vendor/autoload.php',
];

$autoloadFound = false;
foreach ($autoloadCandidates as $candidate) {
    if (file_exists($candidate)) {
        require_once $candidate;
        $autoloadFound = true;
        break;
    }
}

if (! $autoloadFound) {
    trigger_error('Composer autoload.php not found. Checked: ' . implode(', ', $autoloadCandidates), E_USER_ERROR);
}

function send_email($toEmail, $subject, $htmlBody, $textBody = '') {
    $config = require __DIR__ . '/../config/config.php';
    $smtp = $config['smtp'];
    $mail = new PHPMailer(true);
    try {
        // If SMTP host is not configured (or left as placeholder), fall back to PHP mail()
        $host = trim((string) ($smtp['host'] ?? ''));
        if ($host === '' || stripos($host, 'example.com') !== false) {
            $headers = [];
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-type: text/html; charset=UTF-8';
            $headers[] = 'From: ' . ($smtp['from_name'] ?? 'GharRide') . ' <' . ($smtp['from_email'] ?? 'no-reply@gharride.com') . '>';
            $ok = @mail($toEmail, $subject, $htmlBody, implode("\r\n", $headers));
            if ($ok) {
                return ['success' => true, 'error' => null, 'method' => 'mail'];
            }
            return ['success' => false, 'error' => 'PHP mail() failed', 'method' => 'mail'];
        }

        // Use SMTP with PHPMailer
        $mail->isSMTP();
        $mail->Host = $smtp['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $smtp['user'];
        $mail->Password = $smtp['pass'];
        $secure = strtolower((string) ($smtp['secure'] ?? ''));
        if ($secure === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }
        $mail->Port = (int) ($smtp['port'] ?? 587);

        $mail->setFrom($smtp['from_email'], $smtp['from_name']);
        $mail->addAddress($toEmail);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $textBody ?: strip_tags($htmlBody);

        $mail->send();
        return ['success' => true, 'error' => null, 'method' => 'smtp'];
    } catch (Exception $ex) {
        return ['success' => false, 'error' => $mail->ErrorInfo ?: $ex->getMessage()];
    }
}

function render_email_template($title, $bodyHtml) {
    $config = require __DIR__ . '/../config/config.php';
    $appUrl = rtrim($config['app']['base_url'] ?? '', '/');
    $brand = htmlspecialchars($config['smtp']['from_name'] ?? 'GharRide', ENT_QUOTES, 'UTF-8');
    // Use the frontend logo so emails match site branding
    $logoUrl = $appUrl . '/frontend/assets/images/gharride_logo.png';

    $template = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<style>body{font-family:Arial,Helvetica,sans-serif;background:#f6f8fa;margin:0;padding:0;color:#111} .container{max-width:680px;margin:20px auto;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,0.08)} .header{background:#151525;color:#fff;padding:18px 24px;display:flex;align-items:center;gap:12px} .header img{height:36px;border-radius:6px} .brand-name{font-size:18px;font-weight:700;letter-spacing:-0.2px} .brand-name span{color:#c9a84c} .content{padding:26px 24px} h1{font-size:20px;margin:0 0 10px} p{margin:8px 0 12px;color:#333;line-height:1.6} .footer{padding:16px 24px;background:#f2f4f7;color:#6b7280;font-size:13px}</style>'
        . '</head><body><div class="container"><div class="header">'
        . '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') . '" alt="' . $brand . '" />'
        . '<div class="brand-name">Ghar<span>Ride</span></div></div><div class="content">'
        . '<h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1>'
        . $bodyHtml
        . '</div><div class="footer">If you did not expect this message, please ignore it or contact support at ' . htmlspecialchars($config['smtp']['from_email'] ?? '', ENT_QUOTES, 'UTF-8') . '.</div></div></body></html>';

    return $template;
}

