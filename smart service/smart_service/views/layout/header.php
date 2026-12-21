<?php
/**
 * Kerangka halaman admin (header BOS, sidebar, breadcrumb) - mengikuti Perancangan UI/UX.
 * Halaman pemanggil harus mengisi: $judulHalaman, $menuAktif.
 */
require_once __DIR__ . '/../../helpers/auth_guard.php';

$menu = [
    'dashboard' => ['Dashboard',               'dashboard.php'],
    'validasi'  => ['Sinkronisasi & validasi', 'validasi.php'],
    'barcode'   => ['Barcode kendaraan',       'barcode_kendaraan.php'],
    'rekap'     => ['Rekap riwayat servis',    '#'],   // Diagram 8 (belum diimplementasikan)
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> - Smart Service BOS Cipayung</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body<?= !empty($atributBody) ? ' ' . $atributBody : '' ?>>
<header class="topbar">
    <div class="brand">BOS &middot; Bengkel Hemat &amp; Baik <small>Dealer Management System</small></div>
    <div class="info">
        Welcome <?= e($_SESSION['nama_admin'] ?? 'Admin') ?> &nbsp;|&nbsp;
        <a href="dashboard.php">Home</a> &nbsp;|&nbsp; <a href="logout.php">Logout</a>
    </div>
</header>
<div class="layout">
    <aside class="sidebar">
        <div class="judul">Transaction</div>
        <div class="tree">
            <div class="grup">&#8863; After Sales</div>
            <div class="grup" style="margin-left:14px">&#8863; Workshop</div>
            <?php foreach ($menu as $kunci => [$nama, $url]): ?>
                <a href="<?= e($url) ?>" class="<?= $kunci === $menuAktif ? 'aktif' : '' ?>"><?= e($nama) ?></a>
            <?php endforeach; ?>
        </div>
        <div class="status">
            <strong>Sistem utama terhubung</strong>
            Transaksi hanya dibaca.<br>Tidak mengubah data sumber.
        </div>
        <div class="tab-bawah">
            <div class="aktif">Transaction</div><div>Master</div><div>Reports</div><div>Registers</div><div>Control Panel</div>
        </div>
    </aside>
    <main class="konten">
        <div class="breadcrumb">Main &nbsp;|&nbsp; <?= e($judulHalaman) ?></div>
        <section class="panel-utama">
