<?php
require_once 'config.php';
cekLogin();

$id = $_GET['id'] ?? 0;
$id_user = $_SESSION['id_user'];

$query = "SELECT laporan.*, users.nama AS nama_pelapor 
          FROM laporan 
          JOIN users ON laporan.id_user = users.id_user 
          WHERE laporan.id_laporan = '$id' AND laporan.id_user = '$id_user'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Laporan tidak ditemukan'); window.location='index.php';</script>";
    exit();
}

$laporan = mysqli_fetch_assoc($result);

ob_start();
?>

<div class="detail-container">
    <div class="detail-header">
        <h2><?= htmlspecialchars($laporan['judul_laporan']) ?></h2>
        <span class="badge badge-<?= $laporan['status'] ?>">
            <?= ucfirst($laporan['status']) ?>
        </span>
    </div>
    
    <?php if ($laporan['foto']): ?>
        <div class="detail-image">
            <img src="uploads/<?= htmlspecialchars($laporan['foto']) ?>" alt="Foto">
        </div>
    <?php endif; ?>
    
    <div class="detail-info">
        <strong>Tanggal:</strong>
        <span><?= date('d F Y', strtotime($laporan['tanggal_lapor'])) ?></span>
    </div>
    <div class="detail-info">
        <strong>Lokasi:</strong>
        <span><?= htmlspecialchars($laporan['lokasi']) ?></span>
    </div>
    <div class="detail-info">
        <strong>Isi Laporan:</strong>
        <p><?= nl2br(htmlspecialchars($laporan['isi_laporan'])) ?></p>
    </div>
    
    <div class="form-actions">
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<?php
$konten = ob_get_clean();
tampilkanHalaman('Detail Laporan', $konten, 'warga');
?>
