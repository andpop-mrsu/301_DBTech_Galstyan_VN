<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT last_name, first_name FROM doctors WHERE id = ?');
$stmt->execute([$id]);
$doctor = $stmt->fetch();
if (!$doctor) die('Врач не найден');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM doctors WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Удаление врача</title></head>
<body>
<h1>Удалить врача?</h1>
<p>Вы действительно хотите удалить врача <strong><?php print h($doctor['last_name']); ?> <?php print h($doctor['first_name']); ?></strong>?</p>
<form method="post"><button type="submit">Да, удалить</button> <a href="index.php">Отмена</a></form>
</body>
</html>
