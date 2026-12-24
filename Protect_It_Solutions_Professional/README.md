# Protect It Solutions — Website & Admin Panel

A PHP 8+ website with a JSON file-based data store. No MySQL or framework is required.

## Requirements
- PHP 8.0 or newer
- Apache with `mod_rewrite` enabled (recommended for clean service URLs)
- PHP sessions and file uploads enabled
- Writable `data/` directory and `assets/images/` directory for the web server user

## XAMPP installation
1. Extract `Protect_It_Solutions_Professional.zip` into `C:\xampp\htdocs\Protect_It_Solutions_Professional`.
2. Start Apache from the XAMPP Control Panel.
3. Open `http://localhost/Protect_It_Solutions_Professional/`.
4. Create the first admin account at `http://localhost/Protect_It_Solutions_Professional/setup.php`. Choose a strong password of at least 12 characters.
5. Sign in at `http://localhost/Protect_It_Solutions_Professional/admin/`.
6. **Immediately delete `setup.php`** after creating the administrator account.
7. Use Website settings in the admin panel to set the final public website URL before generating/submitting the sitemap.

## Hostinger deployment
1. Upload and extract the ZIP into `public_html` (or a dedicated domain folder).
2. Confirm the domain uses PHP 8.0+.
3. Ensure Apache rewrite rules are enabled. The included `.htaccess` enables clean service URLs and disables directory listing.
4. Set permissions so PHP can write to `data/database.json` and upload images to `assets/images/`. Use the least permissive permissions that work; do not use 777 unless your host explicitly requires a temporary diagnostic.
5. Visit `/setup.php`, create a unique administrator username and strong password, then delete `setup.php`.
6. Visit `/admin/` and sign in.
7. In Admin → Website settings, update Website URL to `https://your-domain.example`.
8. Enable HTTPS in Hostinger and verify canonical URLs, sitemap and robots.txt.

## Admin features
- Dashboard statistics and recent enquiries
- Add, edit, delete and show/hide repair and digital services
- View and delete enquiries; export enquiries to CSV
- Upload and delete gallery images (JPG, PNG, WebP, max 4 MB)
- Add/delete FAQs and genuine customer reviews
- Edit contact details and homepage/about content
- Change administrator password
- Secure session login, password hashing, CSRF checks, output escaping and upload MIME validation

## Contact form
The contact form validates fields server-side, uses CSRF tokens and a honeypot field, and saves submissions in `data/database.json`. The confirmation screen provides a WhatsApp contact link. Customers can also use the floating WhatsApp link.

## Data and backups
All site data is stored in `data/database.json`. Back it up regularly and keep backups outside the public web root. The `data/.htaccess` file denies direct access on Apache. Restrict access to the hosting account and admin credentials.

## Existing assets retained
The supplied Protect It Solutions logo, brand logos, service/process photos, hero image and hero background video are included under `assets/`.

## Important production notes
- This project was lint-checked with PHP 8.4.24. The homepage, public PHP pages, service detail via query route, admin login and contact-enquiry save/WhatsApp confirmation were smoke-tested on PHP built-in server. Apache .htaccess rewrite behavior, hosting permissions and real-device/browser behavior still need verification in XAMPP and on the target Hostinger account.
- The website does not claim customer reviews or warranties that were not supplied. Add only genuine, permissioned reviews through Admin.
- No email delivery is configured; enquiries are stored in the admin panel JSON database.
- Keep PHP, Apache and the hosting account updated. Use HTTPS and strong unique admin credentials.
