<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
if ($doctorId <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT last_name, first_name FROM doctors WHERE id = ?');
$stmt->execute([$doctorId]);
$doctor = $stmt->fetch();
if (!$doctor) die('Врач не найден');

$stmt = $pdo->prepare('SELECT id, service_name, service_date, cost FROM services WHERE doctor_id = ? ORDER BY service_date DESC, id DESC');
$stmt->execute([$doctorId]);
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Оказанные услуги</title></head>
<body>
<h1>Услуги: <?php print h($doctor['last_name']); ?> <?php print h($doctor['first_name']); ?></h1>
<table border="1" cellpadding="5">
    <thead><tr><th>Услуга</th><th>Дата</th><th>Стоимость</th><th>Действия</th></tr></thead>
    <tbody>
    <?php foreach ($services as $s): ?>
        <tr>
            <td><?php print h($s['service_name']); ?></td>
            <td><?php print h($s['service_date']); ?></td>
            <td><?php print number_format((float)$s['cost'], 2, '.', ' '); ?></td>
            <td>
                <a href="service_form.php?doctor_id=<?php print $doctorId; ?>&id=<?php print (int)$s['id']; ?>">Редактировать</a>
                <a href="service_delete.php?doctor_id=<?php print $doctorId; ?>&id=<?php print (int)$s['id']; ?>">Удалить</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p><a href="service_form.php?doctor_id=<?php print $doctorId; ?>">Добавить услугу</a> | <a href="index.php">Назад к врачам</a></p>
</body>
</html>
