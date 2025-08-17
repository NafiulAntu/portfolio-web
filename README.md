Project: Portfolio-like index.php for local XAMPP

What's included
- `index.php` — responsive portfolio landing page with header (logo + menu), overlay menu, iframe preview that loads your existing PHP pages (biodata.php, dashboard.php, etc.), and a media upload area saving files to `uploads/`.
- `uploads/` — directory for uploaded images/videos (created automatically).

Quick XAMPP roadmap (Windows)
1) Install XAMPP (if not already): download from https://www.apachefriends.org/
2) Start XAMPP Control Panel as Administrator and start Apache (and MySQL if your app uses DB).
3) Deploy project files:
   - Option A (recommended for beginners): Copy this folder into XAMPP's htdocs directory, e.g. `C:\xampp\htdocs\Lab-report-of-WE-main`.
   - Option B: Configure an Apache alias or change DocumentRoot (advanced).
4) Confirm PHP is working: open browser to `http://localhost/` and ensure the XAMPP welcome appears. Then navigate to `http://localhost/Lab-report-of-WE-main/` which should serve this `index.php`.
5) Database: import `database/schema.sql` from this project into phpMyAdmin (http://localhost/phpmyadmin/) if you need DB. Update `db.php` with your MySQL username/password (default XAMPP: user `root` with empty password).
6) File uploads: `uploads/` must be writable by Apache. On Windows this normally works without changes. If you move to Linux, ensure permissions allow the web server to write.

Tips & troubleshooting
- If you see permission errors on upload, ensure `uploads/` exists and is writable.
- If your included PHP pages redirect or require session/login, the iframe may appear blank — test pages directly by visiting their URLs.
- To make this site the root site, rename or move into `C:\xampp\htdocs` and open `http://localhost/`.

How to run from PowerShell (example copy + open):
```powershell
# from this repository folder
Copy-Item -Path . -Destination 'C:\xampp\htdocs\Lab-report-of-WE-main' -Recurse
Start-Process 'http://localhost/Lab-report-of-WE-main/'
```

Done. If you want, I can also:
- Move all project files into `C:\xampp\htdocs` for you (requires access).
- Add small CSS tweaks or swap Tailwind for local build.
- Make the iframe fallback to open pages in new tab if blocked by X-Frame-Options.
