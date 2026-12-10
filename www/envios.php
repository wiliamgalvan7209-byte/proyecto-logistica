<?php
try {
    $conexion = new mysqli(
        getenv("MYSQL_HOST"),
        getenv("MYSQL_USER"),
        getenv("MYSQL_PASSWORD"),
        getenv("MYSQL_DATABASE"),
        3306
    );

    $conexion->set_charset("utf8mb4");

    $resultado = $conexion->query(
        "SELECT * FROM envios ORDER BY id"
    );

    $envios = $resultado->fetch_all(MYSQLI_ASSOC);

    $total = count($envios);
    $entregados = 0;
    $transito = 0;
    $pendientes = 0;

    foreach ($envios as $envio) {
        if ($envio["estado"] == "Entregado") {
            $entregados++;
        } elseif ($envio["estado"] == "En tránsito") {
            $transito++;
        } elseif ($envio["estado"] == "Pendiente") {
            $pendientes++;
        }
    }

    $conexion->close();

} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Error al consultar la base de datos.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de envíos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            margin: 25px;
        }
        h1, h2 {
            color: #173b57;
        }
        .resumen {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .tarjeta {
            background: white;
            padding: 20px;
            flex: 1;
            text-align: center;
            border-radius: 8px;
        }
        .tarjeta strong {
            font-size: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #173b57;
            color: white;
        }
        a {
            color: #173b57;
        }
    </style>
</head>
<body>

<h1>Logística Integral Perú</h1>
<p>Sistema de gestión de envíos</p>

<div class="resumen">
    <div class="tarjeta">
        Total de envíos<br>
        <strong><?= $total ?></strong>
    </div>

    <div class="tarjeta">
        Entregados<br>
        <strong style="color:green"><?= $entregados ?></strong>
    </div>

    <div class="tarjeta">
        En tránsito<br>
        <strong style="color:blue"><?= $transito ?></strong>
    </div>

    <div class="tarjeta">
        Pendientes<br>
        <strong style="color:orange"><?= $pendientes ?></strong>
    </div>
</div>

<h2>Consulta de envíos</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Cliente</th>
        <th>Origen</th>
        <th>Destino</th>
        <th>Peso (kg)</th>
        <th>Costo (S/)</th>
        <th>Estado</th>
        <th>Fecha</th>
    </tr>

    <?php foreach ($envios as $envio): ?>
    <tr>
        <td><?= $envio["id"] ?></td>
        <td><?= htmlspecialchars($envio["codigo"]) ?></td>
        <td><?= htmlspecialchars($envio["cliente"]) ?></td>
        <td><?= htmlspecialchars($envio["origen"]) ?></td>
        <td><?= htmlspecialchars($envio["destino"]) ?></td>
        <td><?= $envio["peso"] ?></td>
        <td>S/ <?= $envio["costo"] ?></td>
        <td><?= htmlspecialchars($envio["estado"]) ?></td>
        <td><?= htmlspecialchars($envio["fecha_envio"]) ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<p><a href="index.html">Volver al inicio</a></p>

</body>
</html>