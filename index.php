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
$start = $c['homes'][0][4];
$largest = max(array_column($c['homes'], 3));
$area = fn($h) => number_format($h[2]) . ($h[3] > $h[2] ? ' to ' . number_format($h[3]) : '') . ' sq ft';

// "₹1.50 crore" => 15000000, so the calculator always uses the prices shown on the page
$rupees = fn(string $p): int => (int)round((float)preg_replace('/[^\d.]/', '', $p) * (str_contains($p, 'crore') ? 1e7 : 1e5));

$amenities = [
    'Move'   => ['Swimming pool', 'Gym', 'Jogging track', 'Sports court'],
    'Unwind' => ['Yoga and meditation area', 'Landscaped garden', 'Library', 'Party lawn'],
    'Family' => ["Children's play area", "Kids' pool", 'Amphitheatre', 'Clubhouse'],
    'Work'   => ['Business centre', 'EV charging', 'Guest rooms', 'Digital door locks'],
];

// From the earlier Global Inspira brochure (2 towers, 22 floors). Replace with Nxt images when the client sends them.
$pictures = [
    ['pool', 'Swimming pool with aqua gym'], ['gym', 'Gym'], ['play', "Children's play area"],
    ['lawn', 'Amphitheatre and barbecue area'], ['hall', 'Multipurpose hall'], ['business', 'Business centre'],
];

// Road distance from the location on the MahaRERA register, OpenStreetMap routing, 29 Dec 2026
$places = [
    ['Infosys Phase 2', 2.4], ['Wipro Circle', 2.8], ['Grand Highstreet', 4.3],
    ['Ruby Hall Clinic, Hinjewadi', 7.4], ['Wakad Chowk', 7.5], ['Pune Junction station', 22.8], ['Pune Airport', 29.2],
];

$faq = [
    ['Is Global Inspira Nxt registered with MahaRERA?', "Yes. The number is {$c['rera']} and the promoter is {$c['rera_promoter']}. Scan the QR code at the top of this page to open the project's entry. An earlier phase, Global Inspira, has a different number, so check that any paper you sign shows the Nxt number."],
    ['When will the homes be ready?', "Possession is planned for {$c['completion']}. You can check the registered date on the project's MahaRERA page."],
    ['How much do I pay to book?', "The booking amount is {$c['booking']['2 BHK']} for a 2 BHK and {$c['booking']['3 and 4 BHK']} for a 3 or 4 BHK. The developer's cost sheet says it is non-refundable, so read the booking form before you pay. Pay by cheque in favour of {$c['rera_promoter']}, the promoter registered with MahaRERA."],
    ['What does the price include?', "The developer's cost sheet gives a package price that includes stamp duty, registration, GST and parking: one space with a 2 or 3 BHK, two tandem spaces with a 4 BHK duplex. Legal fees of ₹15,000, electricity and society charges of ₹7,500 and maintenance of ₹7.50 per sq ft are extra. Higher floors cost more."],
    ['How are payments spread out?', '10% on booking, 10% on agreement and 10% when the plinth is complete. The rest is paid in stages as the building goes up, with the last 5% at possession.'],
    ['What happens after I send my number?', 'We call you to understand what you need, send the price list and plans on WhatsApp, and book a site visit if you want one.'],
    ['Can I get a home loan?', 'Banks decide this from your income and credit history. Use the loan calculator on this page to estimate the monthly payment, and ask us which lenders have approved the project.'],
];

page_top($c, 'Global Inspira Nxt, Hinjewadi Phase 2: 2, 3 and 4 BHK homes', "New launch in Hinjewadi Phase 2, Pune. 2, 3 and 4 BHK homes from {$start}*. MahaRERA {$c['rera']}. Get the price list and floor plans.");
?>
<main id="main">

<section class="hero">
  <?php include __DIR__ . '/inc/towers.svg.php' ?>
  <div class="say">
    <h1>New 2, 3 and 4 BHK homes in Hinjewadi Phase 2</h1>
    <p class="from">From <b><?= e($start) ?>*</b></p>
    <p>About 2.4 km by road from Infosys Phase 2. Bookings are open. Possession planned for <?= e($c['completion']) ?>.</p>
  </div>
  <div class="card" id="enquire">
    <h2>Get the price list and floor plans</h2>
    <?php form($c, 'hero', 'Send me the price list') ?>
  </div>
</section>

<section class="band" id="homes">
  <h2>Compare the homes at the same scale</h2>
  <p class="lead-in">Each square shows the largest size on offer for that home type.</p>
  <div class="homes">
  <?php foreach ($groups as $type => $list):
      $max = max(array_column($list, 3)); ?>
    <article>
      <div class="plot"><div style="width:<?= round(sqrt($max / $largest) * 100, 1) ?>%"><span><?= count($list) > 1 || $list[0][3] > $list[0][2] ? 'Up to ' : '' ?><?= number_format($max) ?> sq ft</span></div></div>
      <h3><?= e($type) ?></h3>
      <p class="price">From <?= e($list[0][4]) ?>*</p>
      <ul>
      <?php foreach ($list as $h): ?><li><span><?= e($h[1]) ?></span><span><?= e($area($h)) ?></span><span>from <?= e($h[4]) ?>*</span></li>
      <?php endforeach ?>
      </ul>
      <a class="btn" href="#enquire" data-interest="<?= e($type) ?>">Get <?= e($type) ?> plans</a>
    </article>
  <?php endforeach ?>
  </div>
  <p class="note">*Starting prices, December 2026. They can change and depend on the plan, floor and availability. Ask us how much of each size is balcony, and for the full cost sheet.</p>
</section>

<section class="band pale" id="loan">
  <h2>Work out your monthly payment</h2>
  <p class="lead-in">Pick a home, then change the down payment, interest rate and loan period.</p>
  <form class="emi" id="emi" autocomplete="off">
    <div class="set">
      <label for="emi-home">Home</label>
      <select id="emi-home">
      <?php foreach ($c['homes'] as $h): ?><option value="<?= $rupees($h[4]) ?>" data-type="<?= e($h[0]) ?>"><?= e($h[0] . ($h[1] !== 'Duplex' ? ' ' . $h[1] : '') . ', from ' . $h[4]) ?>*</option>
      <?php endforeach ?>
      </select>
      <?php foreach ([['down', 'Down payment', 10, 80, 5], ['rate', 'Interest rate a year', 6, 14, 0.05], ['years', 'Loan period', 5, 30, 1]] as [$k, $t, $lo, $hi, $step]): ?>
      <div class="row"><label for="emi-<?= $k ?>"><?= $t ?></label><output for="emi-<?= $k ?>" id="emi-<?= $k ?>-out"></output></div>
      <input type="range" id="emi-<?= $k ?>" min="<?= $lo ?>" max="<?= $hi ?>" step="<?= $step ?>" value="<?= $c['loan'][$k] ?>">
      <?php endforeach ?>
    </div>
    <div class="got">
      <p>Monthly payment (EMI)</p>
      <p class="sum" id="emi-sum" aria-live="polite"></p>
      <div class="split" aria-hidden="true"><i id="emi-part"></i></div>
      <dl>
        <div class="loan"><dt>Loan amount</dt><dd id="emi-loan"></dd></div>
        <div class="int"><dt>Total interest</dt><dd id="emi-int"></dd></div>
        <div><dt>Total repaid to the bank</dt><dd id="emi-total"></dd></div>
      </dl>
      <a class="btn" href="#enquire" data-interest="<?= e($c['homes'][0][0]) ?>" id="emi-ask">Get <?= e($c['homes'][0][0]) ?> plans and prices</a>
    </div>
  </form>
  <noscript><p>The calculator needs JavaScript. Call us and we will work it out with you.</p></noscript>
  <p class="note">An estimate, not a loan offer. *Uses the starting prices above. Your bank sets the rate and the amount. At these prices banks usually lend up to 75% to 80%, and may leave out taxes and registration, so you may need a larger down payment. While the building is under construction the loan is paid out in stages, so your first payments can be smaller.</p>
</section>

<section class="band sample" id="sample">
  <div class="intro">
    <h2>Walk through the sample flats</h2>
    <p>See the room layout, kitchen, bathrooms and balcony before you visit.</p>
    <p class="note">Filmed in the sample flats. Furniture, appliances and decor may not be part of the home you buy. Ask us for the list of included fittings.</p>
    <a class="btn" href="#enquire" data-interest="Site visit">Book a site visit</a>
  </div>
  <?php foreach ([['2bhk', '2 BHK sample flat', '846 sq ft', '1 min 33 sec', 478, 850], ['3bhk', '3 BHK sample flat', '1,237 sq ft', '2 min 25 sec', 540, 960]] as [$f, $t, $size, $len, $w, $h]): ?>
  <figure>
    <video controls playsinline preload="none" width="<?= $w ?>" height="<?= $h ?>" poster="<?= asset("sample-$f.webp") ?>" aria-label="<?= e($t) ?> video, no sound" data-video="<?= e($t) ?>"><source src="<?= asset("sample-$f.mp4") ?>" type="video/mp4"></video>
    <figcaption><b><?= e($t) ?></b><span><?= e($size) ?>, <?= e($len) ?></span></figcaption>
  </figure>
  <?php endforeach ?>
</section>

<section class="band pale" id="plan">
  <h2>A 4 BHK on one level, with a home theatre</h2>
  <p class="lead-in">This simplex plan is for Tower 6. It has four bedrooms, four toilets, a puja room and four balconies.</p>
  <div class="scroll" tabindex="0" role="region" aria-label="Floor plan, scrolls sideways on small screens"><img src="<?= asset('plan-4bhk-simplex-t6.webp') ?>" width="1971" height="702" loading="lazy" alt="Floor plan of a 4 BHK simplex home in Tower 6: living and dining in the centre, two bedrooms on each side, kitchen, puja room and home theatre at the front"></div>
  <dl class="areas"><div><dt>Carpet area</dt><dd>1,425 sq ft</dd></div><div><dt>Balconies</dt><dd>220 sq ft</dd></div><div><dt>Utility</dt><dd>29 sq ft</dd></div><div><dt>Total</dt><dd>1,674 sq ft</dd></div></dl>
  <a class="btn" href="#enquire" data-interest="4 BHK simplex">Get 4 BHK simplex plans</a>
</section>

<section class="band olive" id="amenities">
  <h2>What you get outside your front door</h2>
  <div class="pics">
  <?php foreach ($pictures as [$f, $t]): ?>
    <figure><img src="<?= asset("amenity-$f.webp") ?>" width="900" height="507" loading="lazy" alt="<?= e("Artist's impression: $t") ?>"><figcaption><?= e($t) ?></figcaption></figure>
  <?php endforeach ?>
  </div>
  <p class="source">Artist's impressions from the brochure for Global Inspira, the earlier phase. The facilities at Global Inspira Nxt may look different.</p>
  <div class="amen">
  <?php foreach ($amenities as $k => $list): ?>
    <div><h3><?= e($k) ?></h3><ul><?php foreach ($list as $a): ?><li><?= e($a) ?></li><?php endforeach ?></ul></div>
  <?php endforeach ?>
  </div>
  <ul class="build"><li><b><?= (int)$c['floors'] ?></b> floors</li><li><b>8</b> homes on each floor</li><li><b>6</b> lifts and 2 staircases per floor</li><li><b>3</b> parking levels</li></ul>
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
      <p><a class="btn quiet" href="<?= e($c['map_url']) ?>" target="_blank" rel="noopener">Open the site in Google Maps</a></p>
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
    <div><dt>Possession</dt><dd><?= e($c['completion']) ?></dd></div>
    <div><dt>Booking amount</dt><dd>2 BHK <?= e($c['booking']['2 BHK']) ?>, 3 and 4 BHK <?= e($c['booking']['3 and 4 BHK']) ?></dd></div>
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
