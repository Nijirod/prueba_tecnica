<!DOCTYPE html>
<html>
<head>
    <title>Crear equipo</title>
</head>
<body>

<h1>Crear equipo</h1>

<form method="POST" action="/teams">

    <label>Nombre:</label>
    <input type="text" name="name" required>
    <br>

    <label>Ciudad:</label>
    <input type="text" name="city">
    <br>

    <label>Deporte:</label>
    <select name="sport" required>
        <option value="">Select</option>
        <option value="futbol">Football</option>
        <option value="baloncesto">Basketball</option>
        <option value="tenis">Tenis</option>
    </select>
    <br>

    <label>Fecha creación:</label>
    <input type="date" name="created_at" required>
    <br>

    <button type="submit">Save</button>
</form>

<a href="/teams">Back</a>

</body>
</html>