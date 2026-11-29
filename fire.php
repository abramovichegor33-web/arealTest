<?php
require __DIR__ . '/db.php';

// Увольнять можно только через POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    // Запись не удаляем, только ставим метку "Уволен"
    $stmt = $pdo->prepare('UPDATE employees SET is_fired = 1 WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

header('Location: index.php');
exit;
