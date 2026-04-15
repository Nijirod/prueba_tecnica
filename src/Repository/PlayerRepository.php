<?php

class PlayerRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByTeamId(int $teamId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM players WHERE team_id = :team_id");
        $stmt->execute(['team_id' => $teamId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save(string $name, ?int $number, int $teamId, int $isCaptain = 0): void
    {
        $shouldCommit = false;

        if ($isCaptain === 1) {
            $this->db->beginTransaction();
            $shouldCommit = true;
            $reset = $this->db->prepare("UPDATE players SET is_captain = 0 WHERE team_id = :team_id");
            $reset->execute(['team_id' => $teamId]);
        }

        try {
            if ($number !== null) {
                $check = $this->db->prepare("SELECT id FROM players WHERE number = :number AND team_id = :team_id");
                $check->execute(['number' => $number, 'team_id' => $teamId]);
                if ($check->fetch()) {
                    throw new Exception("El número ya está en uso por otro jugador en este equipo.");
                }
            }

            $stmt = $this->db->prepare(
                "INSERT INTO players (name, number, team_id, is_captain) VALUES (:name, :number, :team_id, :is_captain)"
            );

            $stmt->execute([
                'name' => $name,
                'number' => $number,
                'team_id' => $teamId,
                'is_captain' => $isCaptain
            ]);

            if ($shouldCommit) {
                $this->db->commit();
            }
        } catch (Exception $e) {
            if ($shouldCommit && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM players WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function update(int $id, string $name, ?int $number, int $isCaptain = 0): void
    {
        $shouldCommit = false;

        if ($isCaptain === 1) {
            $this->db->beginTransaction();
            $shouldCommit = true;
            $reset = $this->db->prepare("UPDATE players SET is_captain = 0 WHERE team_id = (SELECT team_id FROM players WHERE id = :id)");
            $reset->execute(['id' => $id]);
        }

        try {
            if ($number !== null) {
                $check = $this->db->prepare("SELECT id FROM players WHERE number = :number AND team_id = (SELECT team_id FROM players WHERE id = :id) AND id != :id");
                $check->execute(['number' => $number, 'id' => $id]);
                if ($check->fetch()) {
                    throw new Exception("El número ya está en uso por otro jugador en este equipo.");
                }
            }

            $stmt = $this->db->prepare(
                "UPDATE players SET name = :name, number = :number, is_captain = :is_captain WHERE id = :id"
            );

            $stmt->execute([
                'name' => $name,
                'number' => $number,
                'is_captain' => $isCaptain,
                'id' => $id
            ]);

            if ($shouldCommit) {
                $this->db->commit();
            }
        } catch (Exception $e) {
            if ($shouldCommit && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM players WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
