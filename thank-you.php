<?php
$c = require __DIR__ . '/config.php';
require __DIR__ . '/inc/layout.php';
$ref = isset($_GET['ref']) && is_string($_GET['ref']) && preg_match('/^[a-f0-9]{16}$/', $_GET['ref']) ? $_GET['ref'] : '';
page_top($c, 'Thank you | Global Inspira Nxt', 'We have your number.', false); ?>
<main id="main" class="thanks"><div class="text">
<h1>Thank you. We have your number.</h1>
<p>We will call you and send the price list and floor plans on WhatsApp.</p>
<p>Want them sooner? Send us a message now and tell us which home you are looking for.</p>
<p class="acts"><a class="btn" data-track="Contact" href="<?= e(wa_link($c, 'Hi, I just filled the form for Global Inspira Nxt. Please send me the price list.')) ?>">Message us on WhatsApp</a>
<a class="btn quiet" href="./">Back to the project</a></p>
</div></main>
<?php page_end($c) ?>
<script src="<?= asset('app.js') ?>" defer></script>
<?php if ($ref && $c['meta_pixel_id']): ?>
<script>
try { if (!sessionStorage.getItem('lead-<?= $ref ?>')) { fbq('track', 'Lead', {}, {eventID: '<?= $ref ?>'}); sessionStorage.setItem('lead-<?= $ref ?>', 1); } } catch (e) {}
</script>
<?php endif ?>
</body></html>
