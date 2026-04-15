<?php

require_once __DIR__ . '/../Controller/TeamController.php';
require_once __DIR__ . '/../Controller/PlayerController.php';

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

        if ($uri === '/players/store' && $method === 'POST') {
            (new PlayerController())->store();
            return;
        }   

        if ($uri === '/players/delete' && $method === 'GET') {
            (new PlayerController())->delete();
            return;
        }

        if ($uri === '/players/edit' && $method === 'GET') {
            (new PlayerController())->edit();
            return;
        }

        if ($uri === '/players/update' && $method === 'POST') {
            (new PlayerController())->update();
            return;
        }

        echo "404 Not Found";
    }
}