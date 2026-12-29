<?php
/**
 * Site settings. Do not put private values here: this file is in git.
 * Copy config.local.example.php to config.local.php on the server and override there.
 */
$config = [
    // false = search engines are told not to index and a "draft" bar shows what is missing.
    'live'            => false,

    'site_url'        => 'https://globalinspiranxt.org',

    // Business that runs this website and calls the leads. CONFIRM with client.
    'operator'        => 'Jovian Infra',
    'agent_rera'      => '',            // MahaRERA agent number (A521...). Required if the operator is an agent.

    // Contact. CONFIRM: this is the number on the Global Inspira Facebook page.
    'phone'           => '+918329659702',
    'phone_display'   => '+91 83296 59702',
    'whatsapp'        => '918329659702',

    // Leads
    'lead_email'      => '',            // set in config.local.php; comma-separate several
    'mail_from'       => 'leads@globalinspiranxt.org',
    'lead_webhook'    => '',            // optional: Google Sheets / CRM URL that accepts JSON
    'lead_file'       => __DIR__ . '/storage/leads.php',

    // Tracking (loads only when filled)
    'meta_pixel_id'   => '',

    // From the MahaRERA register, checked 29 Dec 2026
    'rera'            => 'PM1261012603122',
    'rera_promoter'   => 'Global Infrastructures',
    'rera_url'        => 'https://maharerait.maharashtra.gov.in/public/project/view/68102',

    // From the client's launch message, 29 Dec 2026
    'completion'      => 'June 2030',
    'floors'          => 29,
    'booking'         => ['2 BHK' => '₹1,80,000', '3 and 4 BHK' => '₹2,70,000'], // cost sheet: non-refundable,
    // Loan calculator starting point. Visitors can change all three. Rate: SBI advertised from 7.50% in December 2026.
    'loan'            => ['down' => 25, 'rate' => 8.0, 'years' => 20],
    'map_url'         => 'https://maps.app.goo.gl/1H2qJCysdTDNZMvX9',
    // Not shown on the site until the client explains the difference:
    // client says 7 towers, 900+ homes, 9 acres; the Nxt registration is quoted as 5 towers, 623 homes, 11.2 acres.

    // Cost sheet dated 17 Nov 2026 covers towers 3 to 7 and has lower starting prices for some homes
    // (2 BHK 79.80 lakh, 3 BHK 1.435 crore, 4 BHK duplex 1.93 crore). The later launch message is used here. CONFIRM.

    // "Peak Horizon" was this project's name before MahaRERA registration (user, 29 Dec 2026).

    // Starting prices from the same message. [type, plan, smallest sq ft, largest sq ft, starting price]
    'homes'           => [
        ['2 BHK', 'Prime', 649, 649, '₹80 lakh'],
        ['2 BHK', 'Supreme', 746, 790, '₹90 lakh'],
        ['2 BHK', 'Grandeur', 840, 880, '₹1 crore'],
        ['3 BHK', 'Premium and Luxury', 1100, 1250, '₹1.50 crore'],
        ['4 BHK duplex', 'Duplex', 1650, 1700, '₹2 crore'],
    ],
];

if (is_file(__DIR__ . '/config.local.php')) {
    $config = array_replace($config, require __DIR__ . '/config.local.php');
}
return $config;
