<?php

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->query('SELECT 1');

    $status = "MySQL connection successful!";
    $color = "green";

} catch (PDOException $e) {
    $status = "MySQL connection failed!";
    $color = "red";
    error_log($e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CineView 360</title>
</head>
<body>

    <h1>Welcome to CineView 360</h1>

    <h2>Docker Environment Test</h2>

    <p>PHP Version: <?= PHP_VERSION ?></p>

    <p>Apache Server: Running</p>

    <p style="color: <?= $color ?>">
        <?= $status ?>
    </p>

</body>
</html>