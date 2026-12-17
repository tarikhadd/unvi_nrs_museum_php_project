<?php

namespace App\Models;

use App\Core\Database;
use DateTime;

class Reservation
{
    public ?int $id = null;
    public int $programId = 0;
    public ?int $userId = null;
    public string $name = '';
    public string $email = '';
    public int $tickets = 1;
    public string $status = 'active';

    // iz programa, za prikaz
    public string $programTitle = '';
    public ?DateTime $programStartsAt = null;

    // ---------- CREATE ----------
    public static function create(int $programId, ?int $userId, string $name, string $email, int $tickets): void
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO reservations (program_id, user_id, name, email, tickets) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$programId, $userId, $name, $email, $tickets]);
    }

    // ---------- READ ----------
    public static function readById(int $id): ?self
    {
        $stmt = Database::connect()->prepare(
            'SELECT reservations.*, programs.title, programs.starts_at
             FROM reservations
             INNER JOIN programs ON programs.id = reservations.program_id
             WHERE reservations.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    public static function read(): array
    {
        $rows = Database::connect()->query(
            'SELECT reservations.*, programs.title, programs.starts_at
             FROM reservations
             INNER JOIN programs ON programs.id = reservations.program_id
             ORDER BY programs.starts_at DESC'
        )->fetchAll();

        return array_map(fn($row) => self::fromRow($row), $rows);
    }


    // ---------- UPDATE (otkazivanje) ----------
    public function cancel(): void
    {
        $stmt = Database::connect()->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$this->id]);
        $this->status = 'cancelled';
    }

    // ---------- DELETE ----------
    public function delete(): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM reservations WHERE id = ?');
        $stmt->execute([$this->id]);
    }

    private static function fromRow(array $row): self
    {
        $r = new self();
        $r->id = (int) $row['id'];
        $r->programId = (int) $row['program_id'];
        $r->userId = $row['user_id'] !== null ? (int) $row['user_id'] : null;
        $r->name = $row['name'];
        $r->email = $row['email'];
        $r->tickets = (int) $row['tickets'];
        $r->status = $row['status'];
        $r->programTitle = $row['title'];
        $r->programStartsAt = new DateTime($row['starts_at']);

        return $r;
    }
}