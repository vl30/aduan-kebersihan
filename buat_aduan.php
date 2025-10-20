<?php
require_once 'config.php';
cekLogin();

if ($_SESSION['role'] != 'warga') {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $id_user = $_SESSION['id_user'];
    $nama_foto = null;
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $ekstensi_valid)) {
            echo "<script>alert('Format foto tidak valid'); window.location='buat_aduan.php';</script>";
            exit();
        } 
        elseif ($_FILES['foto']['size'] > 2000000) {
            echo "<script>alert('Ukuran foto maksimal 2MB'); window.location='buat_aduan.php';</script>";
            exit();
        } 
        else {
            $nama_foto = time() . '_' . $_FILES['foto']['name'];
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nama_foto);
        }
    }
    
    $query = "INSERT INTO laporan (id_user, id_kategori, judul_laporan, isi_laporan, foto, tanggal_lapor, lokasi) 
              VALUES ('$id_user', 1, '$judul', '$isi', '$nama_foto', CURDATE(), '$lokasi')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Laporan berhasil dibuat'); window.location='index.php';</script>";
        exit();
    }
}

ob_start();
?>

<div class="form-container">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Judul Laporan</label>
            <input type="text" name="judul" required>
        </div>
        <div class="form-group">
            <label>Isi Laporan</label>
            <textarea name="isi" rows="6" required></textarea>
        </div>
        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" required>
        </div>
        <div class="form-group">
            <label>Foto (Opsional)</label>
            <input type="file" name="foto" accept="image/*">
            <small>Format: JPG, PNG, GIF. Maksimal 2MB</small>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Kirim Laporan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php
$konten = ob_get_clean();
tampilkanHalaman('Buat Aduan Baru', $konten, 'warga');
?>
