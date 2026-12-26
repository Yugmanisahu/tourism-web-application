<?php
declare(strict_types=1);

/**
 * CLI helper to seed demo accounts with real password_hash() bcrypt digests.
 * Usage: php database/setup_demo_users.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This setup script can only be run from the command line.');
}

require_once __DIR__ . '/../includes/db.php';

$pdo = get_db();
$accounts = [
    ['Portal Admin', 'admin@wanderindia.local', 'Admin@123', 'admin', '+91 9000000001'],
    ['Demo Traveler', 'demo@wanderindia.local', 'Demo@123', 'user', '+91 9000000002'],
];

$stmt = $pdo->prepare(
    'INSERT INTO users (full_name, email, password_hash, role, phone)
     VALUES (:name, :email, :hash, :role, :phone)
     ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), password_hash = VALUES(password_hash), role = VALUES(role)'
);

foreach ($accounts as [$name, $email, $plain, $role, $phone]) {
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'hash' => password_hash($plain, PASSWORD_BCRYPT),
        'role' => $role,
        'phone' => $phone,
    ]);
    echo "Ready: {$email} ({$role})\n";
}
echo "Done. Change demo passwords before exposing the app publicly.\n";
