<?php
require __DIR__ . '/db.php';

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Проверка, что дата в формате ГГГГ-ММ-ДД и существует
function validDate($date)
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// Проверка, что запись есть в справочнике
function recordExists($pdo, $table, $id)
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE id = :id');
    $stmt->execute(['id' => (int)$id]);
    return $stmt->fetchColumn() > 0;
}

$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
$positions = $pdo->query('SELECT id, name FROM positions ORDER BY name')->fetchAll();

$errors = [];
$data = [
    'full_name' => '',
    'birth_date' => '',
    'passport' => '',
    'phone' => '',
    'address' => '',
    'department_id' => 0,
    'position_id' => 0,
    'salary' => '',
    'hire_date' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if ($data['full_name'] === '') {
        $errors[] = 'Введите ФИО';
    }
    if (!validDate($data['birth_date'])) {
        $errors[] = 'Укажите дату рождения';
    }
    if (!preg_match('/^\d{4} \d{6}$/', $data['passport'])) {
        $errors[] = 'Паспорт должен быть в формате 1234 567890';
    }
    if (!preg_match('/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/', $data['phone'])) {
        $errors[] = 'Телефон должен быть в формате +7 (999) 123-45-67';
    }
    if ($data['address'] === '') {
        $errors[] = 'Введите адрес проживания';
    }
    if (!recordExists($pdo, 'departments', $data['department_id'])) {
        $errors[] = 'Выберите отдел';
    }
    if (!recordExists($pdo, 'positions', $data['position_id'])) {
        $errors[] = 'Выберите должность';
    }
    if (!is_numeric($data['salary']) || $data['salary'] < 0) {
        $errors[] = 'Зарплата должна быть числом не меньше 0';
    }
    if (!validDate($data['hire_date'])) {
        $errors[] = 'Укажите дату принятия на работу';
    }

    // Проверка, что такого паспорта еще нет
    if (!$errors) {
        $check = $pdo->prepare('SELECT COUNT(*) FROM employees WHERE passport = :passport');
        $check->execute(['passport' => $data['passport']]);
        if ($check->fetchColumn() > 0) {
            $errors[] = 'Сотрудник с таким паспортом уже есть';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO employees
                (full_name, birth_date, passport, phone, address, department_id, position_id, salary, hire_date)
             VALUES
                (:full_name, :birth_date, :passport, :phone, :address, :department_id, :position_id, :salary, :hire_date)'
        );
        $stmt->execute($data);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новый сотрудник</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Новый сотрудник</h1>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form class="card" method="post" action="create.php">
        <p>
            <label>ФИО:<br>
                <input type="text" name="full_name" value="<?= e($data['full_name']) ?>" required>
            </label>
        </p>
        <p>
            <label>Дата рождения:<br>
                <input type="date" name="birth_date" value="<?= e($data['birth_date']) ?>" required>
            </label>
        </p>
        <p>
            <label>Серия и номер паспорта:<br>
                <input type="text" name="passport" data-mask="passport" value="<?= e($data['passport']) ?>" placeholder="1234 567890" maxlength="11" required>
            </label>
        </p>
        <p>
            <label>Телефон:<br>
                <input type="text" name="phone" data-mask="phone" value="<?= e($data['phone']) ?>" placeholder="+7 (999) 123-45-67" maxlength="18" required>
            </label>
        </p>
        <p>
            <label>Адрес проживания:<br>
                <input type="text" name="address" value="<?= e($data['address']) ?>" required>
            </label>
        </p>
        <p>
            <label>Отдел:<br>
                <select name="department_id" required>
                    <option value="">Выберите отдел</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $d['id'] == $data['department_id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Должность:<br>
                <select name="position_id" required>
                    <option value="">Выберите должность</option>
                    <?php foreach ($positions as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $p['id'] == $data['position_id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Зарплата:<br>
                <input type="number" name="salary" min="0" step="0.01" value="<?= e($data['salary']) ?>" required>
            </label>
        </p>
        <p>
            <label>Дата принятия на работу:<br>
                <input type="date" name="hire_date" value="<?= e($data['hire_date']) ?>" required>
            </label>
        </p>
        <button type="submit">Сохранить</button>
        <a href="index.php">Отмена</a>
    </form>

    <script src="mask.js"></script>
</body>
</html>
