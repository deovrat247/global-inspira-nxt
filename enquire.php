<?php
$c = require __DIR__ . '/config.php';
require __DIR__ . '/inc/layout.php';

function clean(string $key, int $max = 200): string {
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) return '';
    $v = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v) ?? '';
    return trim(mb_substr($v, 0, $max));
}

function phone_e164(string $raw): ?string {
    $s = preg_replace('/[\s().-]/', '', $raw);
    if (preg_match('/^(?:\+?91|0)?([6-9]\d{9})$/', $s, $m)) return '+91' . $m[1];
    if (preg_match('/^\+(?!91)[1-9]\d{7,14}$/', $s)) return $s;
    return null;
}

function stop(array $c, int $code, string $title, string $text): never {
    http_response_code($code);
    page_top($c, $title, $title, false); ?>
<main id="main" class="thanks"><div class="text"><h1><?= e($title) ?></h1><p><?= e($text) ?></p>
<p class="acts"><a class="btn" href="./#enquire">Back to the form</a>
<a class="btn quiet" href="<?= e(wa_link($c, 'Hi, please send me the Global Inspira Nxt price list.')) ?>">Ask on WhatsApp</a></p></div></main>
<?php page_end($c); echo '</body></html>'; exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ./#enquire', true, 303); exit; }

// Bots fill the hidden field. Send them on without saving or counting a lead.
if (clean('website') !== '') { header('Location: thank-you.php', true, 303); exit; }

$name  = clean('name', 80);
$phone = phone_e164(clean('phone', 30));
if ($name === '' || $phone === null) {
    stop($c, 422, 'Please check your details', 'We need your name and a 10-digit mobile number. Outside India, start with + and the country code.');
}

$dir = dirname($c['lead_file']);
if (!is_dir($dir)) @mkdir($dir, 0700, true);

// Limit floods. Kept high because many mobile users in India share one IP address.
$ipKey = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . __DIR__);
$rate  = $dir . '/rate-' . substr($ipKey, 0, 24) . '.txt';
$hits  = array_filter(array_map('intval', explode(',', (string)@file_get_contents($rate))), fn($t) => $t > time() - 600);
if (count($hits) >= 30) stop($c, 429, 'Please try again in a few minutes', 'We received a lot of requests from your network. WhatsApp works right away.');
$hits[] = time();
@file_put_contents($rate, implode(',', $hits), LOCK_EX);

$lead = [
    'id'       => bin2hex(random_bytes(8)),
    'time'     => (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s'),
    'name'     => $name,
    'phone'    => $phone,
    'interest' => clean('interest', 60),
];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid', 'gclid'] as $k) {
    if (($v = clean($k)) !== '') $lead[$k] = $v;
}

// The first line stops the file from being readable over the web.
$row = json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
$row = str_replace('<?', '< ?', $row) . "\n";
if (!is_file($c['lead_file'])) @file_put_contents($c['lead_file'], "<?php http_response_code(404); exit; ?>\n", LOCK_EX);
$saved = @file_put_contents($c['lead_file'], $row, FILE_APPEND | LOCK_EX) === strlen($row);

$mailed = false;
if ($c['lead_email']) {
    $body = '';
    foreach ($lead as $k => $v) $body .= str_pad($k, 14) . $v . "\n";
    $body .= "\nWhatsApp: https://wa.me/" . ltrim($phone, '+') . "\n";
    $mailed = @mail($c['lead_email'], '=?UTF-8?B?' . base64_encode("New lead: $name, $phone") . '?=', $body,
        ['From' => 'Global Inspira Nxt <' . $c['mail_from'] . '>', 'Content-Type' => 'text/plain; charset=UTF-8']);
}

$hooked = false;
if ($c['lead_webhook'] && function_exists('curl_init')) {
    $h = curl_init($c['lead_webhook']);
    curl_setopt_array($h, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($lead), CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 5]);
    curl_exec($h);
    $code = curl_getinfo($h, CURLINFO_HTTP_CODE);
    $hooked = $code >= 200 && $code < 300;
}

if (!$saved) error_log('Global Inspira Nxt: could not write the lead file');
if (!$saved && !$mailed && !$hooked) {
    stop($c, 500, 'We could not save your number', 'Something went wrong on our side. Please send us a WhatsApp message or call instead.');
}
header('Location: thank-you.php?ref=' . $lead['id'], true, 303);
