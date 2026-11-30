# Eazycom Services website

A responsive company website. EazyRadius appears as the billing system partner. No billing platform is included.

## Requirements
PHP 8.1+ with `pdo_mysql`, MariaDB or MySQL, Apache 2.4 with `AllowOverride All`.

## Install
1. Upload the folder contents to your domain's document root.
2. Import the database: `mysql -u root -p < database/schema.sql`
3. Create a database user with access to `eazycom_site`.
4. `cp config.sample.php config.php`, then edit it.
5. Enable HTTPS.

## Before launch
- Replace the placeholder phone, WhatsApp, email and address in `config.php`.
- Set `partner_url` to link the EazyRadius name to its website.
- Confirm the services and plan names in `includes/functions.php`.
- Replace `assets/favicon.svg` if you have an official logo.

Enquiries are saved in the `enquiries` table. There is no admin screen and no email notification.

## Photos
Each service group shows an illustration. To use your own photo instead, add it to `assets/photos/` named `internet`, `fibre`, `network`, `security` or `it` (`.jpg`, `.jpeg`, `.png` or `.webp`, lowercase). Landscape 4:3 works best.

## Edit
- Services and plans: `includes/functions.php` (up to 12 services per group have distinct colours)
- Page text: `index.php`
- Colours and layout: `assets/style.css`
