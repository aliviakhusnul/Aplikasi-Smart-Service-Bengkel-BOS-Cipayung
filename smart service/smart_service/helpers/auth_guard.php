<?php
/**
 * Memastikan halaman hanya bisa dibuka oleh Admin yang sudah login.
 * Dipanggil di awal setiap halaman terproteksi (DRY).
 */
function wajibLogin(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['id_admin'])) {
        header('Location: login.php');
        exit;
    }
}

/** Escape output HTML agar aman dari XSS. */
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}
