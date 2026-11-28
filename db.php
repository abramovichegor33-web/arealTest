<?php
// Подключение к базе данных SQLite и создание таблиц

$dbFile = __DIR__ . '/employees.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // В SQLite внешние ключи нужно включать при каждом подключении
    $pdo->exec('PRAGMA foreign_keys = ON');

    // Создаем таблицы, если их еще нет
    $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
} catch (PDOException $e) {
    die('Ошибка базы данных: ' . $e->getMessage());
}
