<?php
require_once 'config.php';
cekLogin();

$role = $_SESSION['role'];
$id_user = $_SESSION['id_user'];

if ($role == 'petugas') {
    $query = "SELECT laporan.*, users.nama AS nama_pelapor 
              FROM laporan 
              JOIN users ON laporan.id_user = users.id_user 
              ORDER BY laporan.tanggal_lapor DESC";
} else {
    $query = "SELECT laporan.*, users.nama AS nama_pelapor 
              FROM laporan 
              JOIN users ON laporan.id_user = users.id_user 
              WHERE laporan.id_user = '$id_user' 
              ORDER BY laporan.tanggal_lapor DESC";
}

$result = mysqli_query($koneksi, $query);

ob_start();
?>

<style>
/* Print/export specific styles */
@media print {
    body * {
        visibility: hidden;
    }
    .print-section, .print-section * {
        visibility: visible;
    }
    .print-section {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 20px;
    }
    .print-header {
        text-align: center;
        margin-bottom: 20px;
    }
    .print-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .print-table th, .print-table td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
    }
    .print-table th {
        background-color: #f2f2f2;
        font-weight: bold;
    }
    .print-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    .action-buttons, .export-controls {
        display: none !important;
    }
}

.print-export-section {
    display: none;
}

.export-controls {
    margin: 20px 0;
    padding: 15px;
    background-color: #f8f9fa;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}

.export-controls button {
    margin-right: 10px;
    margin-bottom: 10px;
}

@media print {
    .export-controls, .action-buttons, .select-checkbox {
        display: none !important;
    }
}

.select-checkbox {
    margin-right: 10px;
    vertical-align: middle;
}

.report-row {
    transition: background-color 0.2s;
}

.report-row:hover {
    background-color: #f8f9fa;
}

@media (max-width: 768px) {
    .export-controls {
        flex-direction: column;
        align-items: stretch;
    }
    
    .export-controls button,
    .export-controls .form-check {
        width: 100%;
        margin-right: 0;
        margin-bottom: 10px;
    }
    
    .card-container {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .card {
        flex: 1 1 auto;
    }
    
    .print-table {
        font-size: 12px;
    }
    
    .print-table th, .print-table td {
        padding: 4px;
    }
}

.print-header h1 {
    margin: 0;
    color: #333;
    font-size: 24px;
    border-bottom: 2px solid #333;
    padding-bottom: 10px;
}

.print-header p {
    margin: 5px 0;
    color: #666;
}

.report-status {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.status-diproses {
    background-color: #ffc107;
    color: #212529;
}

.status-ditolak {
    background-color: #dc3545;
    color: #fff;
}

.status-selesai {
    background-color: #28a745;
    color: #fff;
}

/* Improve card layout for better responsiveness */
.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card-body {
    padding: 15px;
}

.card h3 {
    margin-top: 0;
    margin-bottom: 10px;
    color: #333;
}

.card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 10px 0;
}

.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.btn {
    display: inline-block;
    padding: 8px 12px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    font-size: 14px;
}

.btn-sm {
    padding: 4px 8px;
    font-size: 12px;
}

.btn-primary {
    background-color: #007bff;
}

.btn-secondary {
    background-color: #6c757d;
}

.btn-danger {
    background-color: #dc3545;
}

.btn-outline-secondary {
    background-color: transparent;
    border: 1px solid #6c757d;
    color: #6c757d;
}
</style>

<script>
function togglePrintExportView() {
    const cardContainer = document.querySelector('.card-container');
    const printSection = document.getElementById('printSection');
    const toggleBtn = document.getElementById('togglePrintViewBtn');
    
    if (printSection.style.display === 'block') {
        // Switch back to card view
        printSection.style.display = 'none';
        cardContainer.style.display = 'flex';
        toggleBtn.textContent = 'Lihat Tampilan Ekspor';
    } else {
        // Switch to table view
        cardContainer.style.display = 'none';
        printSection.style.display = 'block';
        toggleBtn.textContent = 'Lihat Tampilan Kartu';
    }
}

function selectAllReports() {
    const checkboxes = document.querySelectorAll('.report-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllReports');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

function printSelected() {
    // Show only selected reports for printing
    const selectedCheckboxes = document.querySelectorAll('.report-checkbox:checked');
    if (selectedCheckboxes.length === 0) {
        alert('Pilih setidaknya satu laporan untuk dicetak');
        return;
    }
    
    // Temporarily hide unselected rows
    document.querySelectorAll('.report-row').forEach(row => {
        row.style.display = 'table-row';
    });
    
    selectedCheckboxes.forEach(checkbox => {
        const row = checkbox.closest('.report-row');
        row.style.display = 'table-row';
    });
    
    window.print();
}

function exportToPDF() {
    const selectedCheckboxes = document.querySelectorAll('.report-checkbox:checked');
    if (selectedCheckboxes.length === 0) {
        alert('Pilih setidaknya satu laporan untuk diekspor');
        return;
    }
    
    const reportIds = [];
    selectedCheckboxes.forEach(checkbox => {
        reportIds.push(checkbox.value);
    });
    
    // Create form and submit to export_pdf.php
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'export_pdf.php';
    
    reportIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'report_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function exportToWord() {
    const selectedCheckboxes = document.querySelectorAll('.report-checkbox:checked');
    if (selectedCheckboxes.length === 0) {
        alert('Pilih setidaknya satu laporan untuk diekspor');
        return;
    }
    
    const reportIds = [];
    selectedCheckboxes.forEach(checkbox => {
        reportIds.push(checkbox.value);
    });
    
    // Create form and submit to export_word.php
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'export_word.php';
    
    reportIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'report_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function exportSelected(format) {
    if (format === 'pdf') {
        exportToPDF();
    } else if (format === 'word') {
        exportToWord();
    }
}
</script>

<?php if ($role == 'warga'): ?>
    <a href="buat_aduan.php" class="btn btn-primary">+ Buat Aduan Baru</a>
<?php endif; ?>

<div class="export-controls">
    <div class="form-check">
        <input type="checkbox" id="selectAllReports" class="form-check-input" onchange="selectAllReports()">
        <label for="selectAllReports" class="form-check-label">Pilih Semua Laporan</label>
    </div>
    
    <button onclick="printSelected()" class="btn btn-secondary">Cetak Dipilih</button>
    <button onclick="exportSelected('pdf')" class="btn btn-danger">Export ke PDF</button>
    <button onclick="exportSelected('word')" class="btn btn-primary">Export ke Word</button>
    <button id="togglePrintViewBtn" onclick="togglePrintExportView()" class="btn btn-outline-secondary">Lihat Tampilan Ekspor</button>
</div>

<div class="card-container">
    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>Belum ada laporan</p>
    <?php else: ?>
        <?php 
        // Reset result pointer to use again for table view
        mysqli_data_seek($result, 0);
        ?>
        <?php while ($laporan = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <?php if ($laporan['foto']): ?>
                    <img src="uploads/<?= htmlspecialchars($laporan['foto']) ?>" alt="Foto">
                <?php endif; ?>
                <div class="card-body">
                    <h3><?= htmlspecialchars($laporan['judul_laporan']) ?></h3>
                    <p><?= htmlspecialchars(substr($laporan['isi_laporan'], 0, 150)) ?>...</p>
                    <div class="card-meta">
                        <span class="badge badge-<?= $laporan['status'] ?>">
                            <?= ucfirst($laporan['status']) ?>
                        </span>
                        <small><?= date('d/m/Y', strtotime($laporan['tanggal_lapor'])) ?></small>
                    </div>
                    <?php if ($role == 'warga'): ?>
                        <a href="detail_aduan.php?id=<?= $laporan['id_laporan'] ?>" class="btn btn-sm">Lihat Detail</a>
                    <?php else: ?>
                        <a href="verifikasi_aduan.php?id=<?= $laporan['id_laporan'] ?>" class="btn btn-sm">Verifikasi</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<!-- Print/Export Table View -->
<div id="printSection" class="print-export-section">
    <div class="print-header">
        <h1>Laporan Aduan Kebersihan</h1>
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
    </div>
    
    <table class="print-table">
        <thead>
            <tr>
                <th>Pilih</th>
                <th>Judul Laporan</th>
                <th>Nama Pelapor</th>
                <th>Status</th>
                <th>Tanggal Lapor</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Reset result pointer to use for table view
            mysqli_data_seek($result, 0);
            while ($laporan = mysqli_fetch_assoc($result)): 
            ?>
                <tr class="report-row">
                    <td>
                        <input type="checkbox" class="report-checkbox select-checkbox" value="<?= $laporan['id_laporan'] ?>">
                    </td>
                    <td><?= htmlspecialchars($laporan['judul_laporan']) ?></td>
                    <td><?= htmlspecialchars($laporan['nama_pelapor']) ?></td>
                    <td>
                        <span class="report-status status-<?= $laporan['status'] ?>">
                            <?= ucfirst($laporan['status']) ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($laporan['tanggal_lapor'])) ?></td>
                    <td><?= htmlspecialchars($laporan['isi_laporan']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
$konten = ob_get_clean();
tampilkanHalaman('Dashboard', $konten, $role);
?>
