<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
try {
    $stmt = db()->query("SELECT p.id, p.stored_name, p.created_at, v.name
                         FROM photos p JOIN visitors v ON v.id = p.visitor_id
                         WHERE p.is_active = 1
                         ORDER BY p.created_at ASC, p.id ASC");
    $items = [];
    foreach ($stmt as $row) {
        $items[] = [
            'id' => (int)$row['id'],
            'src' => 'uploads/' . rawurlencode($row['stored_name']),
            'name' => $row['name']
        ];
    }
    echo json_encode(['slides' => $items, 'duration' => SLIDE_SECONDS], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Unable to load slideshow']);
}
