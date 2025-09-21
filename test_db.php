<?php
<?php
$host = getenv("DB_HOST") ?: "db";
$db   = getenv("DB_NAME") ?: "refugio_patitas";
$user = getenv("DB_USER") ?: "refugio_user";
$pass = getenv("DB_PASS") ?: "refugio_pass123";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>