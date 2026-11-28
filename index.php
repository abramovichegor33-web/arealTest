<?php
require __DIR__ . '/db.php';

// Все сотрудники вместе с названием отдела и должности
$sql = 'SELECT e.*, d.name AS department, p.name AS position
        FROM employees e
        JOIN departments d ON d.id = e.department_id
        JOIN positions p ON p.id = e.position_id
        ORDER BY e.id';
$employees = $pdo->query($sql)->fetchAll();

// Вывод даты в формате ДД.ММ.ГГГГ
function formatDate($date)
{
    return date('d.m.Y', strtotime($date));
}

// Защита от HTML-инъекций при выводе
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Учет сотрудников</title>
</head>
<body>
    <h1>Учет сотрудников</h1>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ФИО</th>
                <th>Дата рождения</th>
                <th>Паспорт</th>
                <th>Телефон</th>
                <th>Адрес</th>
                <th>Отдел</th>
                <th>Должность</th>
                <th>Зарплата</th>
                <th>Дата приема</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($employees)): ?>
            <tr>
                <td colspan="10">Сотрудников пока нет</td>
            </tr>
        <?php else: ?>
            <?php foreach ($employees as $emp): ?>
            <tr>
                <td><?= e($emp['full_name']) ?></td>
                <td><?= formatDate($emp['birth_date']) ?></td>
                <td><?= e($emp['passport']) ?></td>
                <td><?= e($emp['phone']) ?></td>
                <td><?= e($emp['address']) ?></td>
                <td><?= e($emp['department']) ?></td>
                <td><?= e($emp['position']) ?></td>
                <td><?= number_format($emp['salary'], 2, ',', ' ') ?></td>
                <td><?= formatDate($emp['hire_date']) ?></td>
                <td><?= $emp['is_fired'] ? 'Уволен' : '' ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
