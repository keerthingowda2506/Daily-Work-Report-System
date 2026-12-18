<?php

namespace App\Repositories;

use App\Config\Database;
use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Find a user using their email address
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    // Find a user using their username
    public function findByUsername(string $username): ?array
    {
        $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':username' => $username
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    // Create a new employee account
    public function create(array $userData): bool
    {
        $sql = "INSERT INTO users
                (username, email, display_name, password_hash)
                VALUES
                (:username, :email, :display_name, :password_hash)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':username' => $userData['username'],
            ':email' => $userData['email'],
            ':display_name' => $userData['display_name'],
            ':password_hash' => $userData['password_hash']
        ]);
    }
}
