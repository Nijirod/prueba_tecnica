<!DOCTYPE html>
<html>
<head>
    <title>Detalle equipo</title>
</head>
<body>

<h1>Detalle del equipo</h1>

<p><b>Nombre:</b> <?= htmlspecialchars($team['name']) ?></p>
<p><b>Ciudad:</b> <?= htmlspecialchars($team['city'] ?? '-') ?></p>
<p><b>Deporte:</b> <?= htmlspecialchars($team['sport'] ?? '-') ?></p>
<p><b>Fecha:</b> <?= htmlspecialchars($team['created_at']) ?></p>

<a href="/teams">Volver</a>

</body>
</html>