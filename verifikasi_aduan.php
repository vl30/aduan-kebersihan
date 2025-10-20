<?php
require_once 'config.php';
cekLogin();
cekPetugas();

$id = $_GET['id'] ?? 0;

$query = "SELECT laporan.*, users.nama AS nama_pelapor, users.telp 
          FROM laporan 
          JOIN users ON laporan.id_user = users.id_user 
          WHERE laporan.id_laporan = '$id'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Laporan tidak ditemukan'); window.location='index.php';</script>";
    exit();
}

$laporan = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (isset($_POST['hapus'])) {
        if ($laporan['foto'] && file_exists('uploads/' . $laporan['foto'])) {
            unlink('uploads/' . $laporan['foto']);
        }
        mysqli_query($koneksi, "DELETE FROM laporan WHERE id_laporan = '$id'");
        echo "<script>alert('Laporan berhasil dihapus'); window.location='index.php';</script>";
        exit();
    } 
    
    elseif (isset($_POST['tolak'])) {
        mysqli_query($koneksi, "UPDATE laporan SET status = 'ditolak' WHERE id_laporan = '$id'");
        echo "<script>alert('Laporan ditolak'); window.location='verifikasi_aduan.php?id=$id';</script>";
        exit();
    } 
    
    else {
        $status = mysqli_real_escape_string($koneksi, $_POST['status']);
        mysqli_query($koneksi, "UPDATE laporan SET status = '$status' WHERE id_laporan = '$id'");
        echo "<script>alert('Status berhasil diupdate'); window.location='verifikasi_aduan.php?id=$id';</script>";
        exit();
    }
}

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
        <strong>Pelapor:</strong>
        <span><?= htmlspecialchars($laporan['nama_pelapor']) ?></span>
    </div>
    <div class="detail-info">
        <strong>Telepon:</strong>
        <span><?= htmlspecialchars($laporan['telp']) ?></span>
    </div>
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
    
    <!-- Form Update Status -->
    <div class="form-container" style="margin-top: 20px;">
        <h3>Update Status</h3>
        <form method="POST" onsubmit="return confirm('Update status laporan?')">
            <div class="form-group">
                <label>Status Laporan</label>
                <select name="status" required>
                    <option value="diproses" <?= $laporan['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="diverifikasi" <?= $laporan['status'] == 'diverifikasi' ? 'selected' : '' ?>>Diverifikasi</option>
                    <option value="selesai" <?= $laporan['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Status</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
    
    <!-- Form Aksi Lainnya -->
    <div class="form-container" style="margin-top: 20px; border-top: 2px solid #f0f0f0; padding-top: 20px;">
        <h3>Aksi Lainnya</h3>
        <div class="form-actions">
            <form method="POST" onsubmit="return confirm('Tolak laporan ini?')">
                <button type="submit" name="tolak" class="btn btn-danger">Tolak Laporan</button>
            </form>
            <form method="POST" onsubmit="return confirm('Hapus laporan permanen?')">
                <button type="submit" name="hapus" class="btn btn-danger">Hapus Permanen</button>
            </form>
        </div>
    </div>
</div>

<?php
$konten = ob_get_clean();
tampilkanHalaman('Verifikasi Laporan', $konten, 'petugas');
?>
