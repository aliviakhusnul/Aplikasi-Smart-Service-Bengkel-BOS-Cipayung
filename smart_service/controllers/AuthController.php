<?php
require_once __DIR__ . '/../models/Admin.php';

/** Controller autentikasi (Sequence Diagram 1 & 2) */
class AuthController
{
    private Admin $admin;

    public function __construct()
    {
        $this->admin = new Admin();
    }

    /**
     * Pesan 4: validasiLogin(user, pass)
     * @return array ['berhasil' => bool, 'pesan' => string]
     */
    public function validasiLogin(string $username, string $password): array
    {
        if ($username === '' || $password === '') {
            return ['berhasil' => false, 'pesan' => 'Username dan password wajib diisi.'];
        }

        // Pesan 5: ambil data admin dari entity Admin
        $dataAdmin = $this->admin->getAdmin($username);

        // Pesan 6: cekPassword() (self-message)
        if ($dataAdmin !== null && $this->cekPassword($password, $dataAdmin['password_hash'])) {
            // [Login valid] -> loginBerhasil()
            session_regenerate_id(true);
            $_SESSION['id_admin']   = $dataAdmin['id_admin'];
            $_SESSION['nama_admin'] = $dataAdmin['nama_lengkap'];
            return ['berhasil' => true, 'pesan' => 'Login berhasil.'];
        }

        // [Login tidak valid] -> loginGagal()
        return ['berhasil' => false, 'pesan' => 'Username atau password salah.'];
    }

    /** Pesan 6: cekPassword() */
    private function cekPassword(string $passwordInput, string $passwordHash): bool
    {
        return password_verify($passwordInput, $passwordHash);
    }
}
