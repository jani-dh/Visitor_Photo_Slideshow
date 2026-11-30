<?php
require_once __DIR__ . '/config.php';
$code = (string)($_SESSION['last_visitor_code'] ?? '');
$count = (int)($_SESSION['last_upload_count'] ?? 0);
unset($_SESSION['last_upload_count']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Photo added</title><link rel="stylesheet" href="style.css"></head>
<body class="success-page"><main class="success-card"><div class="success-icon">✓</div><p class="eyebrow">UPLOAD COMPLETE</p><h1>Your moment is<br><em>on the wall.</em></h1><p><?= $count ?> photo(s) added successfully. They will appear in the slideshow shortly, along with your earlier approved photos.</p><div class="code-panel"><span>YOUR VISITOR CODE</span><strong><?= e($code) ?></strong><small>Save this code to bring your photos back on a different device.</small></div><div class="success-actions"><a class="primary-btn link-btn" href="index.php">Add more photos →</a><a class="text-link" href="display.php" target="_blank">View slideshow</a></div></main></body></html>
