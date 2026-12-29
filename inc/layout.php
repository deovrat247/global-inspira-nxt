<?php
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function wa_link(array $c, string $text): string {
    return 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($text);
}

function asset(string $f): string {
    return 'assets/' . $f . '?v=' . @filemtime(__DIR__ . '/../assets/' . $f);
}

function missing(array $c): array {
    $m = [];
    if (!$c['agent_rera']) $m[] = 'MahaRERA agent number';
    if (!$c['lead_email']) $m[] = 'email address for leads';
    if (!$c['meta_pixel_id']) $m[] = 'Meta Pixel ID';
    $m[] = 'client sign-off on amenities, brochure and photos';
    return $m;
}

function page_top(array $c, string $title, string $desc, bool $index = true): void { ?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!$c['live'] || !$index): ?><meta name="robots" content="noindex">
<?php endif ?>
<meta name="theme-color" content="#2f3b16">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="<?= asset('icon.svg') ?>" type="image/svg+xml">
<link rel="preload" href="assets/anek-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('style.css') ?>">
<?php if ($c['meta_pixel_id']): ?>
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init',<?= json_encode($c['meta_pixel_id']) ?>);fbq('track','PageView');
</script>
<?php endif ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php if (!$c['live']): ?><p class="draft"><b>Draft, not public.</b> Still needed: <?= e(implode('; ', missing($c))) ?>.</p><?php endif ?>
<header class="top">
  <a class="brand" href="./">Global Inspira <b>Nxt</b></a>
  <nav aria-label="Sections">
    <a href="./#homes">Prices</a><a href="./#loan">Loan calculator</a><a href="./#amenities">Amenities</a><a href="./#location">Location</a><a href="./#faq">Questions</a>
  </nav>
  <a class="call" href="tel:<?= e($c['phone']) ?>" data-track="Contact"><?= e($c['phone_display']) ?></a>
  <a class="rera" href="<?= e($c['rera_url']) ?>" target="_blank" rel="noopener">
    <span>MahaRERA <b><?= e($c['rera']) ?></b> <i>maharera.maharashtra.gov.in</i></span>
    <img src="<?= asset('maharera-qr.svg') ?>" width="72" height="72" alt="QR code for this project's MahaRERA page">
  </a>
</header>
<?php }

function page_end(array $c): void { ?>
<footer>
  <div>
    <p class="brand">Global Inspira <b>Nxt</b></p>
    <p>Hinjewadi Phase 2, Mulshi, Pune 411057</p>
    <p><a href="tel:<?= e($c['phone']) ?>" data-track="Contact"><?= e($c['phone_display']) ?></a> · <a href="privacy.php">Privacy policy</a></p>
  </div>
  <div class="legal">
    <p>MahaRERA project registration <b><?= e($c['rera']) ?></b>, promoter <?= e($c['rera_promoter']) ?>. Details at <a href="https://maharera.maharashtra.gov.in" target="_blank" rel="noopener">maharera.maharashtra.gov.in</a>.<?php if ($c['agent_rera']): ?> Agent registration <b><?= e($c['agent_rera']) ?></b>.<?php endif ?></p>
    <p>This website is run by <?= e($c['operator']) ?> to market the project. It is not the promoter's or MahaRERA's website. Prices, sizes, plans and amenities are indicative and can change. The building picture is an illustration, not a view of the project. Nothing here is an offer or contract; rely on the registered documents and the agreement for sale.</p>
  </div>
</footer>
<?php }
