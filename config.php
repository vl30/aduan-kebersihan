<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'aduan_kebersihan';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function cekLogin() {
    if (!isset($_SESSION['id_user'])) {
        header('Location: login.php');
        exit();
    }
}

function cekPetugas() {
    if ($_SESSION['role'] != 'petugas') {
        header('Location: index.php');
        exit();
    }
}

function tampilkanHalaman($judul, $konten, $role = 'warga') {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $judul ?></title>
        <link rel="stylesheet" href="assets/style.css">
    </head>
    <body>
        <!-- Navbar -->
        <nav class="navbar">
            <div class="nav-brand">Aduan Masyarakat</div>
            <div class="nav-menu">
                <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Dashboard</a>
                <?php if ($role == 'warga'): ?>
                    <a href="buat_aduan.php" class="<?= basename($_SERVER['PHP_SELF']) == 'buat_aduan.php' ? 'active' : '' ?>">Buat Aduan</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            </div>
            <span><?= htmlspecialchars($_SESSION['nama']) ?> (<?= ucfirst($role) ?>)</span>
        </nav>
        
        <!-- Konten -->
        <div class="container">
            <h1><?= $judul ?></h1>
            <?= $konten ?>
        </div>
    </body>
    </html>
    <?php
}
?>
