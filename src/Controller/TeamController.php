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
}