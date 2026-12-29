<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($doctorId <= 0 || $id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM schedules WHERE id = ? AND doctor_id = ?');
$stmt->execute([$id, $doctorId]);
$row = $stmt->fetch();
if (!$row) die('Запись не найдена');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM schedules WHERE id = ? AND doctor_id = ?');
    $stmt->execute([$id, $doctorId]);
    header('Location: schedule.php?doctor_id=' . $doctorId);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Удаление записи графика</title></head>
<body>
<h1>Удалить запись графика?</h1>
<p><?php print h($row['day_of_week']); ?>: <?php print h($row['start_time']); ?> – <?php print h($row['end_time']); ?></p>
<form method="post"><button type="submit">Да, удалить</button> <a href="schedule.php?doctor_id=<?php print $doctorId; ?>">Отмена</a></form>
</body>
</html>
