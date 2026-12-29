<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($doctorId <= 0) { header('Location: index.php'); exit; }

$schedule = ['day_of_week' => '', 'start_time' => '', 'end_time' => ''];
$errors = [];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM schedules WHERE id = ? AND doctor_id = ?');
    $stmt->execute([$id, $doctorId]);
    $schedule = $stmt->fetch();
    if (!$schedule) die('Запись не найдена');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schedule['day_of_week'] = trim($_POST['day_of_week'] ?? '');
    $schedule['start_time']  = trim($_POST['start_time'] ?? '');
    $schedule['end_time']    = trim($_POST['end_time'] ?? '');

    if ($schedule['day_of_week'] === '') $errors[] = 'Укажите день недели';
    if ($schedule['start_time'] === '' || $schedule['end_time'] === '') $errors[] = 'Укажите время начала и конца';

    if (!$errors) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE schedules SET day_of_week = ?, start_time = ?, end_time = ? WHERE id = ? AND doctor_id = ?');
            $stmt->execute([$schedule['day_of_week'], $schedule['start_time'], $schedule['end_time'], $id, $doctorId]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO schedules (doctor_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)');
            $stmt->execute([$doctorId, $schedule['day_of_week'], $schedule['start_time'], $schedule['end_time']]);
        }
        header('Location: schedule.php?doctor_id=' . $doctorId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title><?php print $id > 0 ? 'Редактирование графика' : 'Добавление графика'; ?></title></head>
<body>
<h1><?php print $id > 0 ? 'Редактирование' : 'Добавление'; ?> записи графика</h1>
<?php if ($errors): ?>
    <ul style="color: red;"><?php foreach ($errors as $e): ?><li><?php print h($e); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post">
    <p><label>День недели:<br><input type="text" name="day_of_week" value="<?php print h($schedule['day_of_week']); ?>" required></label></p>
    <p><label>Время начала:<br><input type="time" name="start_time" value="<?php print h($schedule['start_time']); ?>" required></label></p>
    <p><label>Время окончания:<br><input type="time" name="end_time" value="<?php print h($schedule['end_time']); ?>" required></label></p>
    <p><button type="submit">Сохранить</button> <a href="schedule.php?doctor_id=<?php print $doctorId; ?>">Отмена</a></p>
</form>
</body>
</html>
