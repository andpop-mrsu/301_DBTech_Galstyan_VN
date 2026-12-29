<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
if ($doctorId <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT last_name, first_name FROM doctors WHERE id = ?');
$stmt->execute([$doctorId]);
$doctor = $stmt->fetch();
if (!$doctor) die('Врач не найден');

$stmt = $pdo->prepare('SELECT id, day_of_week, start_time, end_time FROM schedules WHERE doctor_id = ? ORDER BY id');
$stmt->execute([$doctorId]);
$schedules = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>График врача</title></head>
<body>
<h1>График: <?php print h($doctor['last_name']); ?> <?php print h($doctor['first_name']); ?></h1>
<table border="1" cellpadding="5">
    <thead><tr><th>День недели</th><th>Начало</th><th>Конец</th><th>Действия</th></tr></thead>
    <tbody>
    <?php foreach ($schedules as $row): ?>
        <tr>
            <td><?php print h($row['day_of_week']); ?></td>
            <td><?php print h($row['start_time']); ?></td>
            <td><?php print h($row['end_time']); ?></td>
            <td>
                <a href="schedule_form.php?doctor_id=<?php print $doctorId; ?>&id=<?php print (int)$row['id']; ?>">Редактировать</a>
                <a href="schedule_delete.php?doctor_id=<?php print $doctorId; ?>&id=<?php print (int)$row['id']; ?>">Удалить</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p><a href="schedule_form.php?doctor_id=<?php print $doctorId; ?>">Добавить запись</a> | <a href="index.php">Назад к врачам</a></p>
</body>
</html>
