<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($doctorId <= 0) { header('Location: index.php'); exit; }

$service = ['service_name' => '', 'service_date' => '', 'cost' => ''];
$errors = [];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ? AND doctor_id = ?');
    $stmt->execute([$id, $doctorId]);
    $service = $stmt->fetch();
    if (!$service) die('Услуга не найдена');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service['service_name'] = trim($_POST['service_name'] ?? '');
    $service['service_date'] = trim($_POST['service_date'] ?? '');
    $service['cost']         = (float)str_replace(',', '.', $_POST['cost'] ?? '0');

    if ($service['service_name'] === '') $errors[] = 'Название услуги обязательно';
    if ($service['service_date'] === '') $errors[] = 'Укажите дату';
    if ($service['cost'] <= 0) $errors[] = 'Стоимость должна быть больше нуля';

    if (!$errors) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE services SET service_name = ?, service_date = ?, cost = ? WHERE id = ? AND doctor_id = ?');
            $stmt->execute([$service['service_name'], $service['service_date'], $service['cost'], $id, $doctorId]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO services (doctor_id, service_name, service_date, cost) VALUES (?, ?, ?, ?)');
            $stmt->execute([$doctorId, $service['service_name'], $service['service_date'], $service['cost']]);
        }
        header('Location: services.php?doctor_id=' . $doctorId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title><?php print $id > 0 ? 'Редактирование услуги' : 'Добавление услуги'; ?></title></head>
<body>
<h1><?php print $id > 0 ? 'Редактирование' : 'Добавление'; ?> услуги</h1>
<?php if ($errors): ?>
    <ul style="color: red;"><?php foreach ($errors as $e): ?><li><?php print h($e); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post">
    <p><label>Название услуги:<br><input type="text" name="service_name" value="<?php print h($service['service_name']); ?>" required></label></p>
    <p><label>Дата:<br><input type="date" name="service_date" value="<?php print h($service['service_date']); ?>" required></label></p>
    <p><label>Стоимость:<br><input type="text" name="cost" value="<?php print h($service['cost']); ?>" required></label></p>
    <p><button type="submit">Сохранить</button> <a href="services.php?doctor_id=<?php print $doctorId; ?>">Отмена</a></p>
</form>
</body>
</html>
