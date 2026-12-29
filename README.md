# Global Inspira Nxt

Lead generation site for globalinspiranxt.org. Plain PHP 8.1+, no database and no build step.

Run locally: `C:\xampp\php\php.exe -S localhost:8090` in this folder.

## Go live
1. Upload everything to `public_html`.
2. Copy `config.local.example.php` to `config.local.php` on the server and fill it in.
3. Confirm everything marked CONFIRM in `config.php`.
4. Send a test enquiry. Check the email and `storage/leads.php`.
5. Open `/storage/leads.php` and `/config.php` in a browser. Neither may show any data.
6. Set `live` to `true` to remove the draft bar and allow search engines.

## Leads
Each lead is one JSON line in `storage/leads.php`, which must be writable by PHP. It is also emailed, and sent to `lead_webhook` when set.
Do not delete `storage/` on the server when deploying.

For ads, add `?utm_source=facebook&utm_campaign=...&utm_content=...` to the link so each lead shows its ad.
