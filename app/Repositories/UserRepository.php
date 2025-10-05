<?php

namespace App\Repositories;

use App\Models\User;
use PDO;

class UserRepository
{

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * get all users
     * @return \App\Models\User[]
     */
    public function getAllUsers()
    {
        $stmt = $this->db->query("SELECT name, email FROM users");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new User($row['name'], $row['email']), $results);
    }
}