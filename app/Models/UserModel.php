<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class UserModel
{
    public function __construct(private readonly PDO $db) {}

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute([':email' => mb_strtolower($email)]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function create(string $name, string $email, string $password): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO users (name, email, password_hash, role, language, status)
             VALUES (:name, :email, :password_hash, "customer", :language, "active")'
        );
        $statement->execute([
            ':name' => $name,
            ':email' => mb_strtolower($email),
            ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ':language' => getCurrentLanguage(),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, string $name, string $language): void
    {
        $statement = $this->db->prepare('UPDATE users SET name = :name, language = :language WHERE id = :id');
        $statement->execute([':name' => $name, ':language' => $language, ':id' => $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $statement = $this->db->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
        $statement->execute([':password_hash' => password_hash($password, PASSWORD_DEFAULT), ':id' => $id]);
    }

    public function recordLoginFailure(string $email): void
    {
        $statement = $this->db->prepare('INSERT INTO login_attempts (email, attempted_at) VALUES (:email, NOW())');
        $statement->execute([':email' => mb_strtolower($email)]);
    }

    public function loginFailures(string $email): int
    {
        $statement = $this->db->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE email = :email AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)'
        );
        $statement->execute([':email' => mb_strtolower($email)]);
        return (int) $statement->fetchColumn();
    }

    public function clearLoginFailures(string $email): void
    {
        $statement = $this->db->prepare('DELETE FROM login_attempts WHERE email = :email');
        $statement->execute([':email' => mb_strtolower($email)]);
    }
}
