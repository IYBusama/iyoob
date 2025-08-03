<?php
require '../includes/db.php';

$users = [
    ['Admin', 'admin@example.com', 'admin123', 'admin'],
    ['User', 'user@example.com', 'user123', 'user'],
];

foreach ($users as $u) {
    $hashed = password_hash($u[2], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$u[0], $u[1], $hashed, $u[3]]);
}
echo "Sample users created.";
?>