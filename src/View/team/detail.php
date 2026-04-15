<!DOCTYPE html>
<html>
<head>
    <title>Detalle equipo</title>
</head>
<body>
<style>
    .captain-mark {
        color: green;
        font-weight: bold;
    }
</style>

<h1>Detalle del equipo</h1>

<p><b>Nombre:</b> <?= htmlspecialchars($team['name']) ?></p>
<p><b>Ciudad:</b> <?= htmlspecialchars($team['city'] ?? '-') ?></p>
<p><b>Deporte:</b> <?= htmlspecialchars($team['sport'] ?? '-') ?></p>
<p><b>Fecha:</b> <?= htmlspecialchars($team['created_at']) ?></p>
<p>
    <b>Capitán:</b>
    <?= $captain ? htmlspecialchars($captain['name']) : 'No hay capitán' ?>
</p>

<h2>Jugadores</h2>

<?php if (empty($players)): ?>
    <p>No hay jugadores</p>
<?php else: ?>
<table border="1">
    <tr>
        <th>Nombre</th>
        <th>Número</th>
        <th>Capitán</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($players as $player): ?>
        <tr>
            <td><?= htmlspecialchars($player['name']) ?></td>
            <td><?= htmlspecialchars($player['number']) ?></td>
            <td><?= !empty($player['is_captain']) ? '<span class="captain-mark">✓</span>' : '' ?></td>
            <td>
                <a href="/players/delete?id=<?= $player['id'] ?>">Eliminar</a>
                <a href="/players/edit?id=<?= $player['id'] ?>">Editar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<h3>Añadir jugador</h3>

<form method="POST" action="/players/store">
    <input type="hidden" name="team_id" value="<?= $team['id'] ?>">

    <input type="text" name="name" placeholder="Nombre" required>

        <label>
        Número
        <select name="number">
            <option value="">Selecciona un número</option>
            <?php for ($i = 1; $i <= 99; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </label>

    <label>
        <input type="checkbox" name="is_captain" value="1">
        Capitán
    </label>

    <button type="submit">Guardar</button>
</form>

<a href="/teams">Volver</a>

</body>
</html>