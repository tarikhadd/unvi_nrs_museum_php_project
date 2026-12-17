<?php

namespace App\Models;

use App\Core\Database;
use DateTime;

class Message
{
    public ?int $id = null;
    public string $name = '';
    public string $email = '';
    public string $subject = '';
    public string $body = '';
    public bool $isRead = false;
    public ?DateTime $createdAt = null;

    // ---------- CREATE ----------
    public static function create(string $name, string $email, string $subject, string $body): void
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO messages (name, email, subject, body) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $subject, $body]);
    }

    // ---------- READ ----------
    public static function readById(int $id): ?self
    {
        $stmt = Database::connect()->prepare('SELECT * FROM messages WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    public static function read(): array
    {
        $rows = Database::connect()
            ->query('SELECT * FROM messages ORDER BY created_at DESC')
            ->fetchAll();

        return array_map(fn($row) => self::fromRow($row), $rows);
    }

    // ---------- UPDATE (označi kao pročitano) ----------
    public function markAsRead(): void
    {
        $stmt = Database::connect()->prepare('UPDATE messages SET is_read = 1 WHERE id = ?');
        $stmt->execute([$this->id]);
        $this->isRead = true;
    }

    // ---------- DELETE ----------
    public function delete(): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM messages WHERE id = ?');
        $stmt->execute([$this->id]);
    }

    private static function fromRow(array $row): self
    {
        $message = new self();
        $message->id = (int) $row['id'];
        $message->name = $row['name'];
        $message->email = $row['email'];
        $message->subject = $row['subject'] ?? '';
        $message->body = $row['body'];
        $message->isRead = (bool) $row['is_read'];
        $message->createdAt = new DateTime($row['created_at']);

        return $message;
    }
}