<!DOCTYPE html>
<html>
<head>
    <title>Editar jugador</title>
</head>
<body>

<h1>Editar jugador</h1>

<form method="POST" action="/players/update">
    <input type="hidden" name="id" value="<?= htmlspecialchars($player['id']) ?>">

    <input type="text" name="name" value="<?= htmlspecialchars($player['name']) ?>" required>

    <label>
        Número
        <select name="number">
            <option value="">Selecciona un número</option>
            <?php for ($i = 1; $i <= 99; $i++): ?>
                <option value="<?= $i ?>" <?= $player['number'] == $i ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </label>

    <label>
        <input type="checkbox" name="is_captain" value="1" <?= !empty($player['is_captain']) ? 'checked' : '' ?>>
        Capitán
    </label>

    <button type="submit">Actualizar</button>
</form>

<a href="/teams/<?= $player['team_id'] ?>">Volver</a>

</body>
</html>