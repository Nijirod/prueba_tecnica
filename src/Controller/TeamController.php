<?php

require_once __DIR__ . '/../Repository/TeamRepository.php';
require_once __DIR__ . '/../Repository/PlayerRepository.php';
require_once __DIR__ . '/../Model/Team.php';

class TeamController
{
    public function index(): void
    {
        try {
            $repository = new TeamRepository();
            $teams = $repository->findAll();

            require __DIR__ . '/../View/team/list.php';
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function create(): void
    {
        require __DIR__ . '/../View/team/create.php';
    }

    public function store(): void
    {
        $name = $_POST['name'] ?? null;
        $city = $_POST['city'] ?? null;
        $sport = $_POST['sport'] ?? null;
        $createdAt = $_POST['created_at'] ?? null;
        $errors = [];

        if (empty(trim($name))) {
            $errors[] = "Nombre obligatorio";
        }

        if (empty($createdAt)) {
            $errors[] = "Fecha obligatoria";
        }

        if (empty($sport)) {
            $errors[] = "Deporte obligatorio";
        }
        
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<p style='color:red'>$error</p>";
            }
            exit;
        }

        $repository = new TeamRepository();
        $repository->save($name, $city, $sport, $createdAt);

        header("Location: /teams");
        exit;
    }
    public function showDetail(int $id): void
    {
        $repository = new TeamRepository();
        $team = $repository->findById($id);

        $playerRepo = new PlayerRepository();
        $players = $playerRepo->findByTeamId($id);

        $teamModel = new Team();
        $captain = $teamModel->getCaptain($players);

        if (!$team) {
            http_response_code(404);
            echo "Equipo no encontrado";
            return;
        }

        require __DIR__ . '/../View/team/detail.php';
    }

}