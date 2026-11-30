<?php
require_once __DIR__ . '/config.php';
if (isset($_GET['logout'])) { unset($_SESSION['admin_ok']); header('Location: admin.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    verify_csrf();
    if (hash_equals(ADMIN_PASSWORD, (string)$_POST['admin_password'])) $_SESSION['admin_ok'] = true;
    else $error = 'Incorrect password.';
}
if (empty($_SESSION['admin_ok'])):
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin sign in</title><link rel="stylesheet" href="style.css"></head><body class="success-page"><form class="success-card admin-login" method="post"><p class="eyebrow">MOMENTSWALL / ADMIN</p><h1>Organizer<br><em>sign in.</em></h1><?php if($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Admin password</label><input type="password" name="admin_password" required><button class="primary-btn">Sign in →</button></form></body></html>
<?php exit; endif;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verify_csrf();
    $stmt = db()->prepare('SELECT stored_name FROM photos WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_id']]);
    $photo = $stmt->fetch();
    if ($photo) {
        db()->prepare('DELETE FROM photos WHERE id = ?')->execute([(int)$_POST['delete_id']]);
        @unlink(UPLOAD_DIR . $photo['stored_name']);
    }
    header('Location: admin.php'); exit;
}
$rows = db()->query('SELECT p.id,p.stored_name,p.original_name,p.created_at,v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id ORDER BY p.created_at DESC')->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Moments Wall Admin</title><link rel="stylesheet" href="style.css"></head><body class="admin-page"><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">M</span> moments<span class="brand-light">wall</span></a><a class="display-link" href="admin.php?logout=1">Sign out</a></header><main class="admin-wrap"><p class="eyebrow">ORGANIZER CONSOLE</p><h1>Photo <em>library.</em></h1><p class="intro-copy">Remove a photo from the public slideshow if requested or if it is inappropriate.</p><div class="admin-list"><?php if(!$rows): ?><p>No photos have been uploaded yet.</p><?php endif; ?><?php foreach($rows as $r): ?><article class="admin-row"><img src="<?= e('uploads/'.rawurlencode($r['stored_name'])) ?>" alt=""><div class="admin-info"><strong><?= e($r['name']) ?></strong><span><?= e($r['original_name']) ?></span><small><?= e($r['created_at']) ?></small></div><form method="post" onsubmit="return confirm('Remove this photo from the slideshow?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>"><button class="delete-btn">Remove</button></form></article><?php endforeach; ?></div></main></body></html>
