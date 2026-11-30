<?php
require_once __DIR__ . '/config.php';

function fail(string $message): never {
    header('Location: index.php?error=' . rawurlencode($message));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
verify_csrf();
$name = trim((string)($_POST['name'] ?? ''));
$code = strtoupper(trim((string)($_POST['visitor_code'] ?? '')));
if ($name === '' || mb_strlen($name) > 80) fail('Please enter a name of up to 80 characters.');
if (($_POST['consent'] ?? '') !== 'yes') fail('Consent is required before photos can be displayed.');
if (!isset($_FILES['photos']) || !is_array($_FILES['photos']['name'])) fail('Please choose at least one image.');

$count = count($_FILES['photos']['name']);
if ($count < 1 || $count > MAX_FILES_PER_UPLOAD) fail('Please upload between 1 and ' . MAX_FILES_PER_UPLOAD . ' images.');

try {
    $pdo = db();
    $token = visitor_token();
    $visitor = null;

    if ($code !== '') {
        if (!preg_match('/^[A-F0-9]{12}$/', $code)) fail('The visitor code must be 12 letters or numbers.');
        $stmt = $pdo->prepare('SELECT * FROM visitors WHERE visitor_code = ?');
        $stmt->execute([$code]);
        $visitor = $stmt->fetch() ?: null;
        if (!$visitor) fail('That visitor code was not found. Please check it or continue without it.');
        // Link this browser to the returning visitor's record.
        $pdo->prepare('UPDATE visitors SET browser_token = ?, name = ? WHERE id = ?')->execute([$token, $name, $visitor['id']]);
        $visitor['name'] = $name;
    } else {
        $stmt = $pdo->prepare('SELECT * FROM visitors WHERE browser_token = ?');
        $stmt->execute([$token]);
        $visitor = $stmt->fetch() ?: null;
        if ($visitor) {
            $pdo->prepare('UPDATE visitors SET name = ? WHERE id = ?')->execute([$name, $visitor['id']]);
            $visitor['name'] = $name;
        } else {
            $newCode = strtoupper(bin2hex(random_bytes(6)));
            $pdo->prepare('INSERT INTO visitors (name, visitor_code, browser_token) VALUES (?, ?, ?)')
                ->execute([$name, $newCode, $token]);
            $visitor = ['id' => (int)$pdo->lastInsertId(), 'name' => $name, 'visitor_code' => $newCode];
        }
    }

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true)) fail('The upload folder could not be created.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $saved = 0;

    for ($i = 0; $i < $count; $i++) {
        $error = $_FILES['photos']['error'][$i];
        if ($error !== UPLOAD_ERR_OK) fail('One image could not be uploaded. Check the file size and try again.');
        $tmp = $_FILES['photos']['tmp_name'][$i];
        $size = (int)$_FILES['photos']['size'][$i];
        if ($size <= 0 || $size > MAX_FILE_BYTES) fail('Each image must be smaller than or equal to 8 MB.');
        $mime = $finfo->file($tmp);
        if (!isset($allowed[$mime])) fail('Only JPG, PNG and WebP image files are allowed.');
        $imageInfo = @getimagesize($tmp);
        if ($imageInfo === false || $imageInfo[0] > 8000 || $imageInfo[1] > 8000) fail('An image is invalid or its dimensions exceed 8000 × 8000.');
        $stored = bin2hex(random_bytes(18)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($tmp, UPLOAD_DIR . $stored)) fail('Could not save an uploaded image. Please try again.');
        try {
            $stmt = $pdo->prepare('INSERT INTO photos (visitor_id, stored_name, original_name, mime_type, file_size) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$visitor['id'], $stored, basename((string)$_FILES['photos']['name'][$i]), $mime, $size]);
            $saved++;
        } catch (Throwable $e) {
            @unlink(UPLOAD_DIR . $stored);
            throw $e;
        }
    }
    $_SESSION['last_visitor_code'] = $visitor['visitor_code'] ?? $code;
    $_SESSION['last_upload_count'] = $saved;
    header('Location: success.php');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    fail('A database error occurred. Check that the database has been imported and try again.');
} catch (Throwable $e) {
    error_log($e->getMessage());
    fail('Something went wrong while saving the photos. Please try again.');
}
