<?php

require_once __DIR__ . '/../Controller/TeamController.php';

class Router
{
    public function handle(string $uri, string $method): void
    {
        if ($uri === '/' || $uri === '/teams') {
            (new TeamController())->index();
            return;
        }

        echo "404 Not Found";
    }
}