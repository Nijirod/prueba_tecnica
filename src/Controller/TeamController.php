<?php

require_once __DIR__ . '/../Repository/TeamRepository.php';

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

        if (!$name || !$createdAt) {
            die("Nombre y fecha son obligatorios");
        }

        $repository = new TeamRepository();
        $repository->save($name, $city, $sport, $createdAt);

        header("Location: /teams");
        exit;
    }

}