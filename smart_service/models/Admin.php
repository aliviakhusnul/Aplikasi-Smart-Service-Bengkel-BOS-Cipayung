<?php
require_once __DIR__ . '/../config/Database.php';

/** Entity Admin (Sequence Diagram 1) */
class Admin
{
    /** Pesan 5: getAdmin(username) -> dataAdmin */
    public function getAdmin(string $username): ?array
    {
        $sql  = "SELECT id_admin, username, password_hash, nama_lengkap
                 FROM admin WHERE username = :username LIMIT 1";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':username' => $username]);

        $dataAdmin = $stmt->fetch();
        return $dataAdmin ?: null;
    }
}
