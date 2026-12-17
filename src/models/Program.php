<?php

namespace App\Models;

use App\Core\Database;
use DateTime;

class Program
{
    public ?int $id = null;
    public string $title = '';
    public string $description = '';
    public ?DateTime $startsAt = null;
    public int $capacity = 0;

    // ---------- CREATE ----------
    public static function create(string $title, string $description, string $startsAt, int $capacity): void
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO programs (title, description, starts_at, capacity) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$title, $description, $startsAt, $capacity]);
    }

    // ---------- READ ----------
    public static function readById(int $id): ?self
    {
        $stmt = Database::connect()->prepare('SELECT * FROM programs WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }


    public static function read(): array
    {
        $rows = Database::connect()
            ->query('SELECT * FROM programs ORDER BY starts_at')
            ->fetchAll();

        return array_map(fn($row) => self::fromRow($row), $rows);
    }

    // ---------- UPDATE ----------
    public function update(string $title, string $description, string $startsAt, int $capacity): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE programs SET title = ?, description = ?, starts_at = ?, capacity = ? WHERE id = ?'
        );
        $stmt->execute([$title, $description, $startsAt, $capacity, $this->id]);

        $this->title = $title;
        $this->description = $description;
        $this->startsAt = new DateTime($startsAt);
        $this->capacity = $capacity;
    }

    // ---------- DELETE ----------
    public function delete(): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM programs WHERE id = ?');
        $stmt->execute([$this->id]);
    }

    // red iz baze → objekt
    private static function fromRow(array $row): self
    {
        $program = new self();
        $program->id = (int) $row['id'];
        $program->title = $row['title'];
        $program->description = $row['description'] ?? '';
        $program->startsAt = new DateTime($row['starts_at']);
        $program->capacity = (int) $row['capacity'];

        return $program;
    }

    // koliko je mjesta već rezervisano (samo aktivne rezervacije)
    public function bookedSeats(): int
    {
        $stmt = Database::connect()->prepare(
            "SELECT COALESCE(SUM(tickets), 0) FROM reservations WHERE program_id = ? AND status = 'active'"
        );
        $stmt->execute([$this->id]);

        return (int) $stmt->fetchColumn();
    }

    public function freeSeats(): int
    {
        return max(0, $this->capacity - $this->bookedSeats());
    }
}