<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctor = ['last_name' => '', 'first_name' => '', 'middle_name' => '', 'specialty_id' => ''];
$errors = [];
$specialties = $pdo->query('SELECT id, name FROM specialties ORDER BY name')->fetchAll();

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM doctors WHERE id = ?');
    $stmt->execute([$id]);
    $doctor = $stmt->fetch();
    if (!$doctor) die('Врач не найден');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor['last_name']    = trim($_POST['last_name'] ?? '');
    $doctor['first_name']   = trim($_POST['first_name'] ?? '');
    $doctor['middle_name']  = trim($_POST['middle_name'] ?? '');
    $doctor['specialty_id'] = (int)($_POST['specialty_id'] ?? 0);

    if ($doctor['last_name'] === '') $errors[] = 'Фамилия обязательна';
    if ($doctor['first_name'] === '') $errors[] = 'Имя обязательно';
    if ($doctor['specialty_id'] <= 0) $errors[] = 'Выберите специализацию';

    if (!$errors) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE doctors SET last_name = ?, first_name = ?, middle_name = ?, specialty_id = ? WHERE id = ?');
            $stmt->execute([$doctor['last_name'], $doctor['first_name'], $doctor['middle_name'], $doctor['specialty_id'], $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO doctors (last_name, first_name, middle_name, specialty_id) VALUES (?, ?, ?, ?)');
            $stmt->execute([$doctor['last_name'], $doctor['first_name'], $doctor['middle_name'], $doctor['specialty_id']]);
        }
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title><?php print $id > 0 ? 'Редактирование врача' : 'Добавление врача'; ?></title></head>
<body>
<h1><?php print $id > 0 ? 'Редактирование врача' : 'Добавление врача'; ?></h1>
<?php if ($errors): ?>
    <ul style="color: red;"><?php foreach ($errors as $e): ?><li><?php print h($e); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post">
    <p><label>Фамилия:<br><input type="text" name="last_name" value="<?php print h($doctor['last_name']); ?>" required></label></p>
    <p><label>Имя:<br><input type="text" name="first_name" value="<?php print h($doctor['first_name']); ?>" required></label></p>
    <p><label>Отчество:<br><input type="text" name="middle_name" value="<?php print h($doctor['middle_name']); ?>"></label></p>
    <p><label>Специализация:<br>
        <select name="specialty_id" required>
            <option value="">— выберите —</option>
            <?php foreach ($specialties as $sp): ?>
                <option value="<?php print (int)$sp['id']; ?>" <?php print (int)$doctor['specialty_id'] === (int)$sp['id'] ? 'selected' : ''; ?>><?php print h($sp['name']); ?></option>
            <?php endforeach; ?>
        </select></label></p>
    <p><button type="submit">Сохранить</button> <a href="index.php">Отмена</a></p>
</form>
</body>
</html>
