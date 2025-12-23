<?php
// 1. Отримання даних
$url = "http://lab.vntu.org/api-server/lab8.php?user=student&pass=p@ssw0rd";
$jsonData = file_get_contents($url);

// 2. Декодування JSON у масив
$people = json_decode($jsonData, true);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота 8</title>
    <style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #444; padding: 12px; text-align: left; }
        th { background-color: #333; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>

    <h2>Список користувачів</h2>

    <?php if (!empty($people) && is_array($people)): ?>
        <table>
            <thead>
                <tr>
                    <?php 
                    // Беремо ключі з першого елемента для заголовків таблиці
                    $firstRow = reset($people);
                    foreach (array_keys($firstRow) as $key): ?>
                        <th><?php echo htmlspecialchars($key); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($people as $person): ?>
                    <tr>
                        <?php foreach ($person as $value): ?>
                            <td>
                                <?php 
                                // Перевірка: якщо значення - масив, перетворюємо його на текст
                                if (is_array($value)) {
                                    echo htmlspecialchars(implode(", ", $value));
                                } else {
                                    echo htmlspecialchars((string)$value);
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:red;">Помилка: Дані не отримано або формат невірний.</p>
    <?php endif; ?>

</body>
</html>