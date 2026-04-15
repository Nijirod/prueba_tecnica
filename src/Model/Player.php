<?php

class Player
{
    public ?int $id = null;
    public string $name;
    public ?int $number = null;
    public int $team_id;
    public int $is_captain = 0;

    public function __construct(
        string $name,
        ?int $number,
        int $team_id,
        int $is_captain = 0
    ) {
        $this->name = $name;
        $this->number = $number;
        $this->team_id = $team_id;
        $this->is_captain = $is_captain;
    }
}