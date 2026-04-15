<?php

require_once __DIR__ . '/../Infrastructure/Database.php';

class TeamRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM teams ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function save(string $name, ?string $city, ?string $sport, string $createdAt): void
    {
        $stmt = $this->db->prepare("INSERT INTO teams (name, city, sport, created_at) VALUES (:name, :city, :sport, :created_at)");

        $stmt->execute([
            'name' => $name,
            'city' => $city,
            'sport' => $sport,
            'created_at' => $createdAt
        ]);
    }
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM teams WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }
}