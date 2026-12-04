<?php
$databasePath = __DIR__ . '/database/app.db';

try {
    $pdo = new PDO("sqlite:" . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Connection to database failed: " . $e->getMessage());
}
?>