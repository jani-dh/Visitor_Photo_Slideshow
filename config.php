<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'visitor_slideshow';
const DB_USER = 'root';
const DB_PASS = '';

const MAX_FILE_BYTES = 8 * 1024 * 1024; // 8 MB per image
const MAX_FILES_PER_UPLOAD = 5;
const SLIDE_SECONDS = 10;
const ADMIN_PASSWORD = 'ChangeMe123!'; // Change before real use

const UPLOAD_DIR = __DIR__ . '/uploads/';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    return $pdo;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function visitor_token(): string {
    $token = $_COOKIE['visitor_token'] ?? '';
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        $token = bin2hex(random_bytes(32));
        setcookie('visitor_token', $token, [
            'expires' => time() + (365 * 24 * 60 * 60),
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        $_COOKIE['visitor_token'] = $token;
    }
    return $token;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Invalid form token. Please go back and try again.');
    }
}

function current_visitor(): ?array {
    $token = visitor_token();
    $stmt = db()->prepare('SELECT * FROM visitors WHERE browser_token = ? LIMIT 1');
    $stmt->execute([$token]);
    return $stmt->fetch() ?: null;
}
