<?php
require __DIR__ . '/db.php';

$sql = "SELECT d.id, d.last_name, d.first_name, d.middle_name,
               s.name AS specialty
        FROM doctors d
        JOIN specialties s ON s.id = d.specialty_id
        ORDER BY d.last_name, d.first_name";
$doctors = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Врачи клиники</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        .actions a { margin-right: 0.5rem; }
    </style>
</head>
<body>
<h1>Список врачей</h1>
<table>
    <thead>
        <tr>
            <th>Фамилия</th>
            <th>Имя</th>
            <th>Отчество</th>
            <th>Специализация</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($doctors as $doc): ?>
        <tr>
            <td><?php print h($doc['last_name']); ?></td>
            <td><?php print h($doc['first_name']); ?></td>
            <td><?php print h($doc['middle_name']); ?></td>
            <td><?php print h($doc['specialty']); ?></td>
            <td class="actions">
                <a href="doctor_form.php?id=<?php print (int)$doc['id']; ?>">Редактировать</a>
                <a href="doctor_delete.php?id=<?php print (int)$doc['id']; ?>">Удалить</a>
                <a href="schedule.php?doctor_id=<?php print (int)$doc['id']; ?>">График</a>
                <a href="services.php?doctor_id=<?php print (int)$doc['id']; ?>">Оказанные услуги</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p><a href="doctor_form.php">Добавить врача</a></p>
</body>
</html>
