<?php
require __DIR__ . '/db.php';

// Функция нижнего регистра для кириллицы (LOWER в SQLite ее не поддерживает)
$pdo->sqliteCreateFunction('mb_lower', function ($text) {
    return mb_strtolower((string)$text, 'UTF-8');
}, 1);

// Значения фильтров и поиска из адресной строки
$departmentId = (int)($_GET['department'] ?? 0);
$positionId = (int)($_GET['position'] ?? 0);
$search = trim($_GET['search'] ?? '');

// Справочники для выпадающих списков
$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
$positions = $pdo->query('SELECT id, name FROM positions ORDER BY name')->fetchAll();

// Сотрудники с учетом фильтров и поиска
$sql = 'SELECT e.*, d.name AS department, p.name AS position
        FROM employees e
        JOIN departments d ON d.id = e.department_id
        JOIN positions p ON p.id = e.position_id
        WHERE 1 = 1';
$params = [];

if ($departmentId > 0) {
    $sql .= ' AND e.department_id = :department';
    $params['department'] = $departmentId;
}
if ($positionId > 0) {
    $sql .= ' AND e.position_id = :position';
    $params['position'] = $positionId;
}
if ($search !== '') {
    $sql .= ' AND mb_lower(e.full_name) LIKE :search';
    $params['search'] = '%' . mb_strtolower($search, 'UTF-8') . '%';
}

$sql .= ' ORDER BY e.id';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$employees = $stmt->fetchAll();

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

    <p><a href="create.php">Добавить сотрудника</a></p>

    <form method="get" action="index.php">
        <label>ФИО:
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Поиск по ФИО">
        </label>

        <label>Отдел:
            <select name="department">
                <option value="0">Все отделы</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= $d['id'] == $departmentId ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Должность:
            <select name="position">
                <option value="0">Все должности</option>
                <?php foreach ($positions as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $positionId ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <button type="submit">Применить</button>
        <a href="index.php">Сбросить</a>
    </form>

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
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($employees)): ?>
            <tr>
                <td colspan="11">Сотрудников не найдено</td>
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
                <td>
                    <?php if (!$emp['is_fired']): ?>
                        <a href="edit.php?id=<?= $emp['id'] ?>">Редактировать</a>
                        <form method="post" action="fire.php" style="display:inline" onsubmit="return confirm('Уволить сотрудника?')">
                            <input type="hidden" name="id" value="<?= $emp['id'] ?>">
                            <button type="submit">Уволить</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
