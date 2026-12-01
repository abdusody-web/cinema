<?php
require_once 'config.php';

// إرسال إيميل عن طريق Gmail SMTP
function sendMail($to, $subject, $body) {
    global $gmail, $appPassword;
    if ($gmail == '' || $appPassword == '') return 'اكتب الإيميل والباسورد في config.php';

    $sock = @stream_socket_client('tcp://smtp.gmail.com:587', $errno, $errstr, 10);
    if (!$sock) return "فشل الاتصال: $errstr";

    $send = function ($cmd) use ($sock) { fwrite($sock, $cmd . "\r\n"); };
    $read = function () use ($sock) {
        $res = '';
        while (($line = fgets($sock)) !== false) {
            $res .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $res;
    };

    $read();
    $send('EHLO localhost'); $read();
    $send('STARTTLS'); $read();
    if (!stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) return 'فشل تشفير TLS';
    $send('EHLO localhost'); $read();
    $send('AUTH LOGIN'); $read();
    $send(base64_encode($gmail)); $read();
    $send(base64_encode($appPassword));
    $res = $read();
    if (substr($res, 0, 3) != '235') return "فشل تسجيل الدخول: $res";

    $send("MAIL FROM:<$gmail>"); $read();
    $send("RCPT TO:<$to>"); $read();
    $send('DATA'); $read();
    $headers = "From: =?UTF-8?B?" . base64_encode('سينما كلية علوم') . "?= <$gmail>\r\n"
             . "To: <$to>\r\n"
             . "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n"
             . "MIME-Version: 1.0\r\n"
             . "Content-Type: text/plain; charset=UTF-8\r\n"
             . "Content-Transfer-Encoding: base64\r\n\r\n";
    $send($headers . chunk_split(base64_encode($body)) . ".");
    $res = $read();
    $send('QUIT'); fclose($sock);
    return substr($res, 0, 3) == '250' ? '' : "فشل الإرسال: $res";
}
