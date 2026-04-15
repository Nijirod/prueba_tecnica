<?php

class Team
{
    public ?int $id = null;
    public string $name;
    public ?string $city = null;
    public ?string $sport = null;
    public string $created_at;

    public function getCaptain(array $players): ?array
    {
        foreach ($players as $player) {
            if (!empty($player['is_captain'])) {
                return $player;
            }
        }

        return null;
    }
}