# Assumptions

This file records the assumptions made because the assignment leaves some implementation details open.

1. **Application type:** The solution is a browser-based web application using PHP 8+, MySQL, HTML, CSS, and vanilla JavaScript. It is designed to run locally with XAMPP.
2. **Venue setup:** A host computer runs Apache/MySQL and stores uploaded photos. A smart TV or computer on the same local network opens the display URL.
3. **Visitor identity:** A visitor is identified by a random, unguessable Visitor Code. The same browser also receives a persistent random cookie to make repeat visits easier. A visitor can enter their code on another device. Names alone are not used as unique identifiers because different visitors may share a name.
4. **Code recovery:** If a visitor loses their code and changes devices, the prototype cannot safely identify them by name alone. The visitor can continue as a new visitor. A production system could add verified email/SMS recovery.
5. **Photo consent:** Every uploader must actively tick a consent checkbox confirming they have permission to upload the image and agree that it may be shown publicly on the venue display. Upload is blocked without consent.
6. **People in photos:** The uploader is responsible for obtaining permission from identifiable people shown in a photo, including a parent/guardian where applicable. The venue should provide a visible notice explaining that uploads may appear publicly.
7. **Display moderation:** To meet the “as soon as upload completes” requirement, valid uploads are automatically added to the slideshow. An admin can remove a photo immediately if a concern is reported. A production venue may choose pre-moderation instead, but that would delay display.
8. **Allowed formats:** JPEG, PNG, and WebP images are accepted. SVG, GIF, HEIC, animated images, documents, and videos are not accepted.
9. **Upload limits:** Each image is limited to 8 MB; up to 5 images may be selected per upload request. The PHP server's `upload_max_filesize` and `post_max_size` must be at least 8 MB and 42 MB respectively.
10. **Image safety:** The app checks the extension, MIME type using PHP Fileinfo, image readability, and dimensions. Files are renamed to random server-generated names. This reduces common upload risks but is not a substitute for malware scanning or a dedicated image-processing pipeline.
11. **Slideshow timing:** Each image is shown for 10 seconds. The newest upload is eligible immediately; the display polls the server every 5 seconds and includes new records in its queue.
12. **Queue order:** Approved images are shown oldest-first to provide a fair shared queue. A returning visitor's previous approved photos remain eligible and are included in the same queue.
13. **Simultaneous uploads:** Each upload request is processed independently. Files are moved to unique names and each database insert is committed separately. The display fetches a consistent ordered list from MySQL, so concurrent visitors do not overwrite one another's files.
14. **Deletion:** Removing a photo in the admin page removes it from the database queue and deletes its stored file. The prototype does not provide visitor self-service deletion; a production version should provide a clear deletion request route.
15. **Privacy and retention:** This prototype retains photos until an admin deletes them. The venue must set and communicate a retention period before real use. Do not upload sensitive or confidential images.
16. **Admin security:** The sample admin login is a classroom demonstration only. Change the password and use HTTPS and stronger authentication before any real public deployment.
17. **Network security:** The sample is intended for a trusted local network. It is not configured for internet-facing deployment.
18. **Accessibility:** The visitor form uses labels and standard browser controls. A production version should receive a full accessibility review.
