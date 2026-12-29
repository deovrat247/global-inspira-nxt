<?php
$c = require __DIR__ . '/config.php';
require __DIR__ . '/inc/layout.php';
page_top($c, 'Privacy policy | Global Inspira Nxt', 'How we use the details you send us.'); ?>
<main id="main" class="text">
<h1>Privacy policy</h1>
<p>This website is run by <?= e($c['operator']) ?>. This page explains what we do with your details.</p>
<h2>What we collect</h2>
<ul><li>Your name, mobile number and the home type you ask about.</li><li>Which ad or link brought you here, if your link includes it.</li><li>A scrambled version of your IP address, used to block spam.</li></ul>
<h2>How we use it</h2>
<p>We call or message you about Global Inspira Nxt, send the documents you ask for and arrange site visits. We share your details with the project's promoter and sales team for the same purpose. We do not sell them.</p>
<?php if ($c['meta_pixel_id']): ?><h2>Ad measurement</h2><p>This site uses the Meta Pixel. It sets cookies and tells Meta that a visit or enquiry happened, so we can measure our ads.</p><?php endif ?>
<h2>Your choices</h2>
<p>You can ask to see, correct or delete your details, or tell us to stop contacting you. Call or WhatsApp <a href="tel:<?= e($c['phone']) ?>"><?= e($c['phone_display']) ?></a>.</p>
</main>
<?php page_end($c) ?>
</body></html>
