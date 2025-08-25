<?php

namespace App;

require_once __DIR__ . '/DbConnection.php';

use App\DbConnection;

class DBUpload
{
    private DbConnection $db;
    /**
     * Class constructor.
     */
    public function __construct()
    {
        $this->db = new DbConnection();;
    }


    public function saveResume(string $name, string $email, string $resumeFile): bool
    {
        $pdo = $this->db->connect();
        $stmt = $pdo->prepare(
            "INSERT INTO users_resume (name, email, resume) VALUES (:name, :email, :resume)"
        );

        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':resume' => $resumeFile
        ]);
    }
}
