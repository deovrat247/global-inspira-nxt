<svg class="art" viewBox="0 230 1200 330" preserveAspectRatio="xMinYMax slice" role="img" aria-label="Illustration of apartment towers at sunrise">
<defs>
<pattern id="w" width="22" height="19" patternUnits="userSpaceOnUse"><rect x="4" y="5" width="14" height="8" fill="#26310f" opacity=".5"/><rect x="2" y="14" width="18" height="2" fill="#fff" opacity=".28"/></pattern>
<linearGradient id="l" x2="1"><stop stop-color="#7d8b45"/><stop offset="1" stop-color="#a9ad5f"/></linearGradient>
</defs>
<circle cx="770" cy="372" r="96" fill="#fff3cf"/>
<path d="M0 420C160 360 260 400 420 372S760 330 900 372s210 4 300-20v208H0z" fill="#e9b85c"/>
<path d="M0 462c200-46 330-18 520-34s420-30 680 6v126H0z" fill="#b99a45"/>
<g id="t">
<?php foreach ([[30,350,84],[132,312,84],[234,280,88],[340,258,90],[448,286,88],[554,318,84],[656,354,84]] as [$x, $y, $w]): $h = 520 - $y; $s = 24; ?>
<path d="M<?= $x ?> <?= $y ?>h<?= $w ?>v<?= $h ?>h-<?= $w ?>z" fill="url(#l)"/>
<path d="M<?= $x ?> <?= $y ?>h<?= $w ?>v<?= $h ?>h-<?= $w ?>z" fill="url(#w)"/>
<path d="M<?= $x ?> <?= $y ?>h<?= $s ?>v<?= $h ?>h-<?= $s ?>z" fill="#3c4a1e" opacity=".72"/>
<path d="M<?= $x + $w - 5 ?> <?= $y ?>h5v<?= $h ?>h-5z" fill="#fff0bd"/>
<path d="M<?= $x + 34 ?> <?= $y - 16 ?>h<?= $w - 60 ?>v16h-<?= $w - 60 ?>z" fill="#5c6a2c"/>
<?php endforeach ?>
</g>
<path d="M0 508c140-22 300-14 470-18s480-20 730 4v66H0z" fill="#4c5b24"/>
<g fill="#35431a"><?php foreach ([[18,500,30],[158,506,24],[296,502,28],[444,506,25],[576,502,29],[722,500,34],[790,508,22],[880,504,30],[985,508,24],[1090,504,33],[1170,510,24]] as [$x, $y, $r]): ?><circle cx="<?= $x ?>" cy="<?= $y ?>" r="<?= $r ?>"/><circle cx="<?= $x + $r * .8 ?>" cy="<?= $y + 9 ?>" r="<?= $r * .7 ?>"/><?php endforeach ?></g>
<path d="M0 526h1200v34H0z" fill="#2f3b16"/>
</svg>
