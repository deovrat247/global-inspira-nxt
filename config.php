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

    // From a marketing site that quotes the register. CONFIRM on the register's project page.
    'completion'      => '30 June 2030',
    'towers'          => 5,
    'units'           => 623,

    // Indicative list seen on marketing sites, Dec 2026. CONFIRM against the current price sheet.
    // [type, plan, carpet sq ft, price]
    'homes'           => [
        ['2 BHK', 'Smart',   655,  '₹79.80 lakh'],
        ['2 BHK', 'Prime',   759,  '₹89.50 lakh'],
        ['2 BHK', 'Prime',   775,  '₹91.30 lakh'],
        ['2 BHK', 'Prime',   795,  '₹93.82 lakh'],
        ['2 BHK', 'Supreme', 844,  '₹98.70 lakh'],
        ['2 BHK', 'Supreme', 867,  '₹1.02 crore'],
        ['3 BHK', 'Luxury',  1237, '₹1.43 crore'],
        ['4 BHK duplex', 'Plan A', 1712, '₹1.93 crore'],
        ['4 BHK duplex', 'Plan B', 1772, '₹2.03 crore'],
    ],
];

if (is_file(__DIR__ . '/config.local.php')) {
    $config = array_replace($config, require __DIR__ . '/config.local.php');
}
return $config;
