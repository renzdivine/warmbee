<?php
/**
 * SMTP Email Configuration for WarmBee
 * Uses Hostinger SMTP to send verification emails
 */

define('SMTP_HOST', 'smtp.hostinger.com');
define('SMTP_PORT', 465);
define('SMTP_USER', 'warmbee@bsit2a.com');
define('SMTP_PASS', 'WarmBee_123');
define('SMTP_FROM_NAME', 'WarmBee');
define('SMTP_FROM_EMAIL', 'warmbee@bsit2a.com');

/**
 * Send email via SMTP using fsockopen (no PHPMailer needed)
 */
function smtpSendEmail(string $to, string $subject, string $htmlBody): bool {
    $host = SMTP_HOST;
    $port = SMTP_PORT;
    $user = SMTP_USER;
    $pass = SMTP_PASS;
    $from = SMTP_FROM_EMAIL;
    $fromName = SMTP_FROM_NAME;

    // Connect via SSL
    $socket = @fsockopen('ssl://' . $host, $port, $errno, $errstr, 10);
    if (!$socket) return false;

    $response = fgets($socket, 512);
    if (substr($response, 0, 3) !== '220') { fclose($socket); return false; }

    // EHLO
    fwrite($socket, "EHLO " . $host . "\r\n");
    $response = '';
    while ($line = fgets($socket, 512)) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // AUTH LOGIN
    fwrite($socket, "AUTH LOGIN\r\n");
    fgets($socket, 512);

    fwrite($socket, base64_encode($user) . "\r\n");
    fgets($socket, 512);

    fwrite($socket, base64_encode($pass) . "\r\n");
    $authResponse = fgets($socket, 512);
    if (substr($authResponse, 0, 3) !== '235') { fclose($socket); return false; }

    // MAIL FROM
    fwrite($socket, "MAIL FROM:<{$from}>\r\n");
    fgets($socket, 512);

    // RCPT TO
    fwrite($socket, "RCPT TO:<{$to}>\r\n");
    fgets($socket, 512);

    // DATA
    fwrite($socket, "DATA\r\n");
    fgets($socket, 512);

    // Build message
    $boundary = md5(uniqid(time()));
    $headers  = "From: {$fromName} <{$from}>\r\n";
    $headers .= "To: {$to}\r\n";
    $headers .= "Subject: {$subject}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "X-Mailer: WarmBee/2.0\r\n";
    $headers .= "\r\n";

    // Escape any lone dots at start of line
    $body = str_replace("\r\n.\r\n", "\r\n..\r\n", $htmlBody);

    fwrite($socket, $headers . $body . "\r\n.\r\n");
    $dataResponse = fgets($socket, 512);

    // QUIT
    fwrite($socket, "QUIT\r\n");
    fclose($socket);

    return substr($dataResponse, 0, 3) === '250';
}
