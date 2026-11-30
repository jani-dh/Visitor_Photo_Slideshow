# Visitor Photo Slideshow

A beginner-friendly PHP 8+ / MySQL application for a shared event, reception, or community display.

## Features
- Visitor enters their name and uploads photos.
- A successful upload is added to the public TV/computer slideshow.
- Returning visitors are recognized by a persistent browser cookie or a reusable Visitor Code.
- Previous approved photos from that visitor are included in the slideshow.
- Public-display consent is required before upload.
- Upload validation checks file size, extension, actual MIME type, and image dimensions.
- A database-backed queue supports multiple simultaneous uploads.
- Admin page can remove a photo from the slideshow.

## Requirements
- Windows with XAMPP (Apache + PHP 8+ + MySQL)
- A modern browser
- Optional: smart TV browser or computer connected to a TV

## Installation (XAMPP)
1. Copy the `Visitor_Photo_Slideshow` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select the **Import** tab and import `database.sql`.
5. Open `config.php` and check the database settings. Default XAMPP settings are:
   - host: `localhost`
   - database: `visitor_slideshow`
   - username: `root`
   - password: empty
6. Open `http://localhost/Visitor_Photo_Slideshow/`.
7. For the TV screen, open `http://localhost/Visitor_Photo_Slideshow/display.php` on a computer connected to the TV.

### Using the display on another device
The TV and web server must be on the same Wi-Fi/LAN. Find the computer's local IP address (Windows Command Prompt: `ipconfig`) and open:
`http://YOUR-COMPUTER-IP/Visitor_Photo_Slideshow/display.php`

Allow Apache through Windows Firewall on a trusted private network if prompted. Do not expose this development server directly to the public internet.

## Visitor flow
1. Visitor enters their name.
2. If they have visited before, they can enter their Visitor Code. If the same browser is used, the app also recognizes its saved visitor cookie.
3. Visitor selects images and checks the public-display consent box.
4. After upload succeeds, the images are inserted into the shared slideshow queue.
5. The visitor's code is shown again. They should save it for their next visit.

## Admin
Open `admin.php`. The demo admin password is `ChangeMe123!`.
Change it in `config.php` before using the app outside a classroom demo. This simple password gate is intended for a local assignment demo, not a production deployment.

## Important notes
- Uploaded images are stored in `uploads/` using random filenames, not the visitor's original filenames.
- The slideshow displays approved images for 10 seconds each by default. Change `SLIDE_SECONDS` in `config.php`.
- The display refreshes its queue every 5 seconds, so new uploads appear without refreshing the TV page.
- This project is a classroom-ready prototype. For production, add HTTPS, stronger admin authentication, malware scanning, retention/deletion workflows, and a privacy notice appropriate to the venue.
