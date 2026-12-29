<?php
$c = require __DIR__ . '/config.php';
require __DIR__ . '/inc/layout.php';

function form(array $c, string $id, string $button): void { ?>
<form action="enquire.php" method="post" class="lead" id="<?= $id ?>-form">
  <label for="<?= $id ?>-name">Your name</label>
  <input id="<?= $id ?>-name" name="name" autocomplete="name" required maxlength="80">
  <label for="<?= $id ?>-phone">Mobile number</label>
  <input id="<?= $id ?>-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20" aria-describedby="<?= $id ?>-err">
  <p class="err" id="<?= $id ?>-err" role="alert"></p>
  <p class="hp" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></p>
  <input type="hidden" name="interest" value="Price list">
  <button><?= e($button) ?></button>
  <small>By sending this you agree that <?= e($c['operator']) ?> may call or WhatsApp you about this project. <a href="privacy.php">Privacy policy</a></small>
</form>
<?php }

$groups = [];
foreach ($c['homes'] as $h) $groups[$h[0]][] = $h;
$start = $c['homes'][0][3];
$largest = max(array_column($c['homes'], 2));

$amenities = [
    'Move'   => ['Swimming pool', 'Gym', 'Jogging track', 'Sports court'],
    'Unwind' => ['Yoga and meditation area', 'Landscaped garden', 'Library', 'Party lawn'],
    'Family' => ["Children's play area", "Kids' pool", 'Amphitheatre', 'Clubhouse'],
    'Work'   => ['Business centre', 'EV charging', 'Guest rooms', 'Digital door locks'],
];

// Road distance from the location on the MahaRERA register, OpenStreetMap routing, 29 Dec 2026
$places = [
    ['Infosys Phase 2', 2.4], ['Wipro Circle', 2.8], ['Grand Highstreet', 4.3],
    ['Ruby Hall Clinic, Hinjewadi', 7.4], ['Wakad Chowk', 7.5], ['Pune Junction station', 22.8], ['Pune Airport', 29.2],
];

$faq = [
    ['Is Global Inspira Nxt registered with MahaRERA?', "Yes. The number is {$c['rera']} and the promoter is {$c['rera_promoter']}. Scan the QR code at the top of this page to open the project's entry. An earlier phase, Global Inspira, has a different number, so check that any paper you sign shows the Nxt number."],
    ['When will the homes be ready?', "The completion date we have is {$c['completion']}. Check it on the project's MahaRERA page before you book."],
    ['What does the price include?', 'Prices here are indicative. Ask for a cost sheet that lists the agreement value, stamp duty, registration, GST, parking and other charges for the exact home you want.'],
    ['What happens after I send my number?', 'We call you to understand what you need, send the price list and plans on WhatsApp, and book a site visit if you want one.'],
    ['Can I get a home loan?', 'Banks decide this from your income and credit history. Ask us which lenders have approved the project.'],
];

page_top($c, 'Global Inspira Nxt, Hinjewadi Phase 2: 2, 3 and 4 BHK homes', "New launch in Hinjewadi Phase 2, Pune. 2, 3 and 4 BHK homes from {$start}*. MahaRERA {$c['rera']}. Get the price list and floor plans.");
?>
<main id="main">

<section class="hero">
  <?php include __DIR__ . '/inc/towers.svg.php' ?>
  <div class="say">
    <h1>New 2, 3 and 4 BHK homes in Hinjewadi Phase 2</h1>
    <p class="from">From <b><?= e($start) ?>*</b></p>
    <p>About 2.4 km by road from Infosys Phase 2. New launch, <?= (int)$c['towers'] ?> towers, <?= (int)$c['units'] ?> homes.</p>
  </div>
  <div class="card" id="enquire">
    <h2>Get the price list and floor plans</h2>
    <?php form($c, 'hero', 'Send me the price list') ?>
  </div>
</section>

<section class="band" id="homes">
  <h2>Compare the homes at the same scale</h2>
  <p class="lead-in">Each square shows carpet area, the space inside your walls.</p>
  <div class="homes">
  <?php foreach ($groups as $type => $list):
      $sizes = array_column($list, 2); $max = max($sizes); $first = $list[0]; $last = end($list); ?>
    <article>
      <div class="plot"><div style="width:<?= round(sqrt($max / $largest) * 100, 1) ?>%"><span><?= number_format($max) ?> sq ft</span></div></div>
      <h3><?= e($type) ?></h3>
      <p class="price"><?= count($list) > 1 ? e($first[3]) . '* to ' . e($last[3]) . '*' : e($first[3]) . '*' ?></p>
      <ul>
      <?php foreach ($list as $h): ?><li><span><?= e($h[1]) ?></span><span><?= number_format($h[2]) ?> sq ft</span><span><?= e($h[3]) ?>*</span></li>
      <?php endforeach ?>
      </ul>
      <a class="btn" href="#enquire" data-interest="<?= e($type) ?>">Get <?= e($type) ?> plans</a>
    </article>
  <?php endforeach ?>
  </div>
  <p class="note">*Indicative prices, December 2026. They can change and depend on floor and availability. Ask for a full cost sheet.</p>
</section>

<section class="band olive" id="amenities">
  <h2>What you get outside your front door</h2>
  <div class="amen">
  <?php foreach ($amenities as $k => $list): ?>
    <div><h3><?= e($k) ?></h3><ul><?php foreach ($list as $a): ?><li><?= e($a) ?></li><?php endforeach ?></ul></div>
  <?php endforeach ?>
  </div>
  <a class="btn" href="#enquire" data-interest="Brochure">Get the brochure</a>
</section>

<section class="band" id="location">
  <h2>Close to the offices in Hinjewadi</h2>
  <div class="loc">
    <ol class="dist">
    <?php foreach ($places as [$n, $km]): ?>
      <li><span><?= e($n) ?></span><i style="width:<?= round($km / 29.2 * 100, 1) ?>%"></i><b><?= $km ?> km</b></li>
    <?php endforeach ?>
    </ol>
    <div>
      <h3>Metro Line 3 now serves Hinjewadi</h3>
      <p>The first section opened in November 2026, running from Maan in Hinjewadi towards Balewadi. More stations are still to open on the way to Shivajinagar.</p>
      <p><a class="btn quiet" href="https://www.google.com/maps/dir/?api=1&amp;destination=18.59596118229097,73.7032398744554" target="_blank" rel="noopener">Open directions in Google Maps</a></p>
      <p class="note">Road distances from the location on the MahaRERA register, measured with OpenStreetMap.</p>
    </div>
  </div>
</section>

<section class="band visit">
  <div>
    <h2>See the site before you decide</h2>
    <p>Tell us a day that suits you. We will confirm the time and send the location on WhatsApp.</p>
    <p class="acts"><a class="btn" href="#enquire" data-interest="Site visit">Book a site visit</a>
    <a class="btn quiet" data-track="Contact" href="<?= e(wa_link($c, 'Hi, I would like to know more about Global Inspira Nxt, Hinjewadi.')) ?>" target="_blank" rel="noopener">Ask on WhatsApp</a></p>
  </div>
  <dl>
    <div><dt>MahaRERA number</dt><dd><?= e($c['rera']) ?></dd></div>
    <div><dt>Promoter</dt><dd><?= e($c['rera_promoter']) ?></dd></div>
    <div><dt>Completion date</dt><dd><?= e($c['completion']) ?></dd></div>
    <div><dt>Location</dt><dd>Hinjewadi Phase 2, Mulshi, Pune 411057</dd></div>
  </dl>
</section>

<section class="band" id="faq">
  <h2>Questions buyers ask</h2>
  <div class="faq">
  <?php foreach ($faq as $i => [$q, $a]): ?>
    <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
  <?php endforeach ?>
  </div>
</section>
</main>

<?php page_end($c) ?>

<div class="bar">
  <a href="tel:<?= e($c['phone']) ?>" data-track="Contact">Call</a>
  <a href="<?= e(wa_link($c, 'Hi, please send me the Global Inspira Nxt price list.')) ?>" target="_blank" rel="noopener" data-track="Contact">WhatsApp</a>
  <a class="main" href="#enquire" data-interest="Price list">Get price list</a>
</div>

<dialog id="ask" aria-labelledby="ask-title">
  <button class="x" type="button" aria-label="Close">×</button>
  <h2 id="ask-title">Get the price list</h2>
  <p>Leave your number and we will send it on WhatsApp.</p>
  <?php form($c, 'ask', 'Send it to me') ?>
</dialog>
<script src="<?= asset('app.js') ?>" defer></script>
</body></html>
