<?php
require_once __DIR__ . '/config.php';
$visitor = current_visitor();
$notice = '';
if ($visitor) {
    $notice = 'Welcome back, ' . $visitor['name'] . '! Your previous photos will also appear in the slideshow.';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Moments Wall | Share a Photo</title><link rel="stylesheet" href="style.css">
</head>
<body class="visitor-page">
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">M</span> moments<span class="brand-light">wall</span></a><a class="display-link" href="display.php" target="_blank">Open TV display ↗</a></header>
<main class="hero-wrap">
  <section class="intro">
    <p class="eyebrow">THE COMMUNITY PHOTO WALL</p>
    <h1>Good moments<br><em>belong together.</em></h1>
    <p class="intro-copy">Add a photo to the big screen. If you have shared with us before, your earlier moments will join the slideshow too.</p>
    <div class="feature-note"><span class="spark">✦</span><span>Every upload joins the live slideshow in a few seconds.</span></div>
  </section>
  <section class="form-card">
    <div class="card-heading"><div><p class="eyebrow">YOUR MOMENT STARTS HERE</p><h2>Share your photos</h2></div><span class="step">01 / 02</span></div>
    <?php if ($notice): ?><div class="welcome"><?= e($notice) ?></div><?php endif; ?>
    <?php if (isset($_GET['error'])): ?><div class="error"><?= e((string)$_GET['error']) ?></div><?php endif; ?>
    <form action="upload.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label for="name">Your name</label>
      <input id="name" name="name" type="text" maxlength="80" required placeholder="e.g. Alex Morgan" value="<?= $visitor ? e($visitor['name']) : '' ?>">
      <label for="visitor_code">Returning visitor code <span class="optional">OPTIONAL</span></label>
      <input id="visitor_code" name="visitor_code" type="text" maxlength="12" placeholder="Enter your 12-character code">
      <p class="hint">Using the same browser? We may recognize you automatically. On a new device, enter your saved code.</p>
      <label for="photos">Choose photos</label>
      <label class="upload-zone" for="photos"><span class="upload-icon">＋</span><strong>Choose images to upload</strong><small>JPG, PNG or WebP · Max 8 MB each · Up to 5 images</small><span id="file-names" class="file-names">No files selected</span></label>
      <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required class="file-input">
      <label class="consent"><input type="checkbox" name="consent" value="yes" required><span>I have permission to share these photos and agree that they may be displayed publicly on the event screen. I understand that an organizer can remove a photo if needed.</span></label>
      <button class="primary-btn" type="submit">Add to the slideshow <span>→</span></button>
      <p class="privacy-line">Please do not upload sensitive or private images. Ask permission from people shown in your photos.</p>
    </form>
  </section>
</main>
<footer class="footer"><span>MADE FOR SHARED MOMENTS</span><span>Private by care · Public by consent</span></footer>
<script>
const picker=document.getElementById('photos'), names=document.getElementById('file-names');
picker.addEventListener('change',()=>{const files=[...picker.files];names.textContent=files.length?files.map(f=>f.name).join(', '):'No files selected';});
</script>
</body></html>
