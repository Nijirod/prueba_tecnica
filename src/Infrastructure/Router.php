<?php

require_once __DIR__ . '/../Controller/TeamController.php';

class Router
{
    public function handle(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/');

        if ($uri === '') {
            $uri = '/';
        }
        
        if (($uri === '/' || $uri === '/teams') && $method === 'GET') {
        (new TeamController())->index();
        return;
        }

        if ($uri === '/teams/create' && $method === 'GET') {
            (new TeamController())->create();
            return;
        }

        if ($uri === '/teams' && $method === 'POST') {
            (new TeamController())->store();
            return;
        }

        if (preg_match('/^\/teams\/(\d+)$/', $uri, $matches) && $method === 'GET') {
            $id = (int)$matches[1];
            (new TeamController())->showDetail($id);
            return;
        }

        echo "404 Not Found";
    }
}