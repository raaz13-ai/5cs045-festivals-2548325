<?php
require __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage()); // the real error, kept private
    exit('Something went wrong. Please try again.'); // a safe message
}


db-test.php

<?php
require 'connect.php';
echo 'Connected';

delete.php

<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM Snack_items_mock_pratice WHERE SNACK_ID = ?");
    $stmt->execute([$_POST['id'] ?? '']);
}

header('Location: index.php');
exit;
