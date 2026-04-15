<?php

require_once __DIR__ . '/../Repository/PlayerRepository.php';

class PlayerController
{
    public function store(): void
    {
        $repo = new PlayerRepository();

        $number = isset($_POST['number']) && $_POST['number'] !== '' ? (int)$_POST['number'] : null;
        if ($number !== null && $number < 0) {
            $number = null;
        }

        $name = $_POST['name'] ?? null;
        if (empty(trim($name))) {
            echo "Error: Nombre del jugador es obligatorio";
            return;
        }

        try {
            $repo->save(
                $_POST['name'],
                $number,
                $_POST['team_id'],
                isset($_POST['is_captain']) ? 1 : 0
            );

            header("Location: /teams/" . $_POST['team_id']);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            echo "<p><a href='/teams/" . $_POST['team_id'] . "'>Volver</a></p>";
        }
    }

    public function edit(): void
    {
        $repo = new PlayerRepository();
        $id = (int)$_GET['id'];
        $player = $repo->findById($id);

        if (!$player) {
            http_response_code(404);
            echo "Jugador no encontrado";
            return;
        }

        require __DIR__ . '/../View/player/edit.php';
    }

    public function update(): void
    {
        $repo = new PlayerRepository();
        $id = (int)$_POST['id'];

        $number = isset($_POST['number']) && $_POST['number'] !== '' ? (int)$_POST['number'] : null;
        if ($number !== null && $number < 0) {
            $number = null;
        }

        try {
            $repo->update(
                $id,
                $_POST['name'],
                $number,
                isset($_POST['is_captain']) ? 1 : 0
            );

            $player = $repo->findById($id);
            header("Location: /teams/" . $player['team_id']);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            echo "<p><a href='/players/edit?id=" . $id . "'>Volver</a></p>";

        }
    }

    public function delete(): void
    {
        $repo = new PlayerRepository();

        $id = (int)$_GET['id'];
        $repo->delete($id);

        header("Location: " . $_SERVER['HTTP_REFERER']);
    }
}
