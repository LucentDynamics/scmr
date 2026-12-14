<?php
/**
 * Delivers a valuation enquiry.
 * Uses SMTP when a host is set below. Otherwise uses PHP mail(), which is what
 * most hosting panels send through their own mail server.
 * This file only defines functions. It does not send anything on its own.
 */

function scmr_mail_config(): array
{
    return [
        'to' => 'info@southerncountiesmodelrailways.com',
        'from_address' => 'info@southerncountiesmodelrailways.com',
        'from_name' => 'Southern Counties Model Railways',
        'smtp' => [
            'host' => '',
            'port' => 587,
            'encryption' => 'tls',
            'username' => '',
            'password' => '',
        ],
    ];
}

function scmr_send_enquiry(array $enquiry): bool
{
    $config = scmr_mail_config();
    $subject = 'Website valuation enquiry';
    $body = implode("\n", [
        'A valuation enquiry was sent from the website.',
        '',
        'Name: ' . $enquiry['name'],
        'Email: ' . $enquiry['email'],
        'Phone: ' . ($enquiry['phone'] !== '' ? $enquiry['phone'] : 'Not given'),
        'Area or postcode: ' . $enquiry['area'],
        '',
        'Items to sell:',
        $enquiry['items'],
        '',
        'Message:',
        $enquiry['message'] !== '' ? $enquiry['message'] : 'Not given',
    ]);

    if ($config['smtp']['host'] !== '') {
        return scmr_smtp_deliver($config, $subject, $body, $enquiry['email']);
    }

    return scmr_php_mail_deliver($config, $subject, $body, $enquiry['email']);
}

function scmr_php_mail_deliver(array $config, string $subject, string $body, string $replyTo): bool
{
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . scmr_mail_header_name($config['from_name']) . ' <' . $config['from_address'] . '>',
        'Reply-To: ' . $replyTo,
    ];

    return mail($config['to'], $subject, $body, implode("\r\n", $headers));
}

function scmr_mail_header_name(string $name): string
{
    $clean = str_replace(['"', "\r", "\n"], '', $name);

    return '"' . $clean . '"';
}

function scmr_smtp_deliver(array $config, string $subject, string $body, string $replyTo): bool
{
    $smtp = $config['smtp'];
    $remote = ($smtp['encryption'] === 'ssl' ? 'ssl://' : 'tcp://') . $smtp['host'] . ':' . (int) $smtp['port'];
    $socket = @stream_socket_client($remote, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
    if ($socket === false) {
        return false;
    }

    stream_set_timeout($socket, 20);
    $ok = scmr_smtp_expect($socket, [220])
        && scmr_smtp_command($socket, 'EHLO southerncountiesmodelrailways.com', [250]);

    if ($ok && $smtp['encryption'] === 'tls') {
        $ok = scmr_smtp_command($socket, 'STARTTLS', [220])
            && stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)
            && scmr_smtp_command($socket, 'EHLO southerncountiesmodelrailways.com', [250]);
    }

    if ($ok && $smtp['username'] !== '') {
        $ok = scmr_smtp_command($socket, 'AUTH LOGIN', [334])
            && scmr_smtp_command($socket, base64_encode($smtp['username']), [334])
            && scmr_smtp_command($socket, base64_encode($smtp['password']), [235]);
    }

    $from = $config['from_address'];
    $to = $config['to'];
    $message = scmr_smtp_message($config, $subject, $body, $replyTo);
    $ok = $ok
        && scmr_smtp_command($socket, 'MAIL FROM:<' . $from . '>', [250])
        && scmr_smtp_command($socket, 'RCPT TO:<' . $to . '>', [250, 251])
        && scmr_smtp_command($socket, 'DATA', [354])
        && scmr_smtp_command($socket, $message . "\r\n.", [250]);

    scmr_smtp_command($socket, 'QUIT', [221]);
    fclose($socket);

    return $ok;
}

function scmr_smtp_message(array $config, string $subject, string $body, string $replyTo): string
{
    $headers = [
        'Date: ' . date(DATE_RFC2822),
        'From: ' . scmr_mail_header_name($config['from_name']) . ' <' . $config['from_address'] . '>',
        'To: <' . $config['to'] . '>',
        'Reply-To: <' . $replyTo . '>',
        'Subject: ' . $subject,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    $safeBody = preg_replace("/\r\n|\r|\n/", "\r\n", $body);
    $safeBody = preg_replace('/^\./m', '..', $safeBody);

    return implode("\r\n", $headers) . "\r\n\r\n" . $safeBody;
}

function scmr_smtp_command($socket, string $command, array $expected): bool
{
    fwrite($socket, $command . "\r\n");

    return scmr_smtp_expect($socket, $expected);
}

function scmr_smtp_expect($socket, array $expected): bool
{
    $response = '';
    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    if ($response === '' || strlen($response) < 3) {
        return false;
    }

    return in_array((int) substr($response, 0, 3), $expected, true);
}
