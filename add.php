<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $days = $_POST['days'] ?? '';
     $cityid = $_POST['cityid'] ?? '';

    if ($name !== '' && is_numeric($days) && $price >= 0) {
        $stmt = $pdo->prepare("INSERT INTO exam_festivals (festival_NAME, days, city_id, festival_id) VALUES (?, ?)");
        $stmt->execute([$name, $days]);
    }
}

header('Location: index.php');
exit;