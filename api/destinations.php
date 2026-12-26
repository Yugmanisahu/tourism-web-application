<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

try {
    $pdo = get_db();
    $q = trim((string) ($_GET['q'] ?? ''));
    $category = trim((string) ($_GET['category'] ?? ''));

    $conditions = [];
    $params = [];

    if ($q !== '') {
        $conditions[] = '(title LIKE :q1 OR location LIKE :q2 OR state LIKE :q3)';
        $like = '%' . $q . '%';
        $params['q1'] = $like;
        $params['q2'] = $like;
        $params['q3'] = $like;
    }

    if ($category !== '' && in_array($category, destination_categories(), true)) {
        $conditions[] = 'category = :category';
        $params['category'] = $category;
    }

    $sql = 'SELECT id, title, slug, location, state, category, price_per_person, duration_days, best_season, image_url, short_description, is_featured
            FROM destinations';
    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY is_featured DESC, id ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    echo json_encode(['count' => count($rows), 'destinations' => $rows], JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed. Ensure MySQL is running and schema/seed SQL are imported.']);
}
