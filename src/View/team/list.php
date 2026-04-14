
<!DOCTYPE html>
<html>
<head>
    <title>Equipos</title>
</head>
<body>

<h1>Listado de equipos</h1>

<a href="/teams/create">Crear equipo</a>

<?php var_dump($teams); ?>

<?php if (empty($teams)): ?>
    <p>No hay equipos todavía.</p>
<?php else: ?>
    <ul>
        <?php foreach ($teams as $team): ?>
            <li>
                <a href="/teams/<?php echo $team['id']; ?>">
                    <?php echo htmlspecialchars($team['name']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

</body>
</html>