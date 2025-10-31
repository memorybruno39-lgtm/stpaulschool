St Paul's S.S. Bukinda - Dynamic PHP Website (XAMPP/LAMP)
=========================================================

What this package contains:
- php/ (site files)
- sql/schema.sql (database schema and sample data)
- README.md (this file)

Features:
- Bootstrap 5 responsive frontend with school colors (green & brown) and motto "The Summit".
- Admin panel for one admin user to upload staff photos, gallery images, events, and downloads.
- Simple authentication for admin (change password in php/config.php after first install).
- Uses MySQL for dynamic content (photos, staff, events, downloads, news).

Setup (local with XAMPP):
1. Install XAMPP (https://www.apachefriends.org) and start Apache + MySQL.
2. Copy the `php` folder into your XAMPP `htdocs` directory (e.g., C:\xampp\htdocs\st-pauls).
3. Create a MySQL database (e.g., `stpauls_db`) and import `sql/schema.sql` using phpMyAdmin or `mysql` CLI.
4. Edit `php/config.php`: set DB_HOST, DB_NAME, DB_USER, DB_PASS and $ADMIN_USERNAME/$ADMIN_PASSWORD.
5. Open browser: http://localhost/st-pauls/php/  (or the folder name you used)
6. Admin panel: http://localhost/st-pauls/php/admin/
7. Upload files appear in `php/uploads/` and are listed in Gallery, Staff, Events, and Downloads pages.

Security note:
- This package is a starter template. Before production:
  * Use HTTPS.
  * Replace the default admin password immediately.
  * Restrict upload file types and sizes.
  * Use stronger authentication and session protections.
  * Do not keep DB credentials in publicly accessible files.
