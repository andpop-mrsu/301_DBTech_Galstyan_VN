<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($doctorId <= 0 || $id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM services WHERE id = ? AND doctor_id = ?');
$stmt->execute([$id, $doctorId]);
$row = $stmt->fetch();
if (!$row) die('Услуга не найдена');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM services WHERE id = ? AND doctor_id = ?');
    $stmt->execute([$id, $doctorId]);
    header('Location: services.php?doctor_id=' . $doctorId);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Удаление услуги</title></head>
<body>
<h1>Удалить услугу?</h1>
<p><?php print h($row['service_name']); ?> от <?php print h($row['service_date']); ?> на сумму <?php print number_format((float)$row['cost'], 2, '.', ' '); ?></p>
<form method="post"><button type="submit">Да, удалить</button> <a href="services.php?doctor_id=<?php print $doctorId; ?>">Отмена</a></form>
</body>
</html>
