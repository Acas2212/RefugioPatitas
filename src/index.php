<?php
require 'db.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre  = trim($_POST["nombre"] ?? "");
    $mascota = trim($_POST["mascota"] ?? "");
    $correo  = trim($_POST["correo"] ?? "");

    if ($nombre && $mascota && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("INSERT INTO solicitudes (nombre, mascota, correo) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $mascota, $correo]);
        $mensaje = "✅ Solicitud registrada correctamente.";
    } else {
        $mensaje = "⚠️ Por favor complete todos los campos con datos válidos.";
    }
}

$solicitudes = $pdo->query("SELECT * FROM solicitudes ORDER BY fecha DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Refugio Patitas - Adopciones</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        h1 { color: #333; }
        form { margin-bottom: 20px; padding: 15px; background: #fff; border-radius: 8px; }
        input { margin: 5px 0; padding: 8px; width: 100%; }
        button { padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #eee; }
        .msg { margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>🐾 Refugio Patitas - Solicitudes de Adopción</h1>

    <?php if ($mensaje): ?>
        <div class="msg"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Tu nombre:</label>
        <input type="text" name="nombre" required>

        <label>Nombre de la mascota:</label>
        <input type="text" name="mascota" required>

        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <button type="submit">Enviar Solicitud</button>
    </form>

    <h2>📋 Solicitudes registradas</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Mascota</th>
            <th>Correo</th>
            <th>Fecha</th>
        </tr>
        <?php foreach ($solicitudes as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= htmlspecialchars($s['nombre']) ?></td>
            <td><?= htmlspecialchars($s['mascota']) ?></td>
            <td><?= htmlspecialchars($s['correo']) ?></td>
            <td><?= $s['fecha'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
