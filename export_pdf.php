<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

$role = $_SESSION['role'];
$id_user = $_SESSION['id_user'];

// Check if report IDs are provided
if (!isset($_POST['report_ids']) || empty($_POST['report_ids'])) {
    die('Tidak ada laporan yang dipilih untuk diekspor');
}

$report_ids = $_POST['report_ids'];
$report_ids_str = "'" . implode("','", array_map('intval', $report_ids)) . "'";

if ($role == 'petugas') {
    $query = "SELECT laporan.*, users.nama AS nama_pelapor 
              FROM laporan 
              JOIN users ON laporan.id_user = users.id_user 
              WHERE laporan.id_laporan IN ($report_ids_str)
              ORDER BY laporan.tanggal_lapor DESC";
} else {
    $query = "SELECT laporan.*, users.nama AS nama_pelapor 
              FROM laporan 
              JOIN users ON laporan.id_user = users.id_user 
              WHERE laporan.id_user = '$id_user' 
              AND laporan.id_laporan IN ($report_ids_str)
              ORDER BY laporan.tanggal_lapor DESC";
}

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die('Error: ' . mysqli_error($koneksi));
}

// Generate HTML content optimized for PDF conversion
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Aduan Kebersihan</title>
    <style>
        @page {
            margin: 1cm;
        }
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 { 
            color: #333; 
            margin: 0; 
            font-size: 18pt;
        }
        .header p { 
            color: #666; 
            margin: 5px 0; 
            font-size: 10pt;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            font-size: 10pt;
        }
        th, td { 
            border: 1px solid #000; 
            padding: 6px; 
            text-align: left; 
            vertical-align: top;
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold; 
        }
        tr:nth-child(even) { 
            background-color: #f9f9f9; 
        }
        .status-badge { 
            display: inline-block; 
            padding: 2px 6px; 
            border-radius: 4px; 
            font-size: 8px;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Aduan Kebersihan</h1>
        <p>Dicetak pada: ' . date('d/m/Y H:i:s') . '</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Judul Laporan</th>
                <th>Nama Pelapor</th>
                <th>Status</th>
                <th>Tanggal Lapor</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>';

while ($laporan = mysqli_fetch_assoc($result)) {
    $html .= '
        <tr>
            <td>' . htmlspecialchars($laporan['judul_laporan']) . '</td>
            <td>' . htmlspecialchars($laporan['nama_pelapor']) . '</td>
            <td>
                <span class="status-badge status-' . $laporan['status'] . '">
                    ' . ucfirst($laporan['status']) . '
                </span>
            </td>
            <td>' . date('d/m/Y', strtotime($laporan['tanggal_lapor'])) . '</td>
            <td>' . htmlspecialchars(substr($laporan['isi_laporan'], 0, 200)) . (strlen($laporan['isi_laporan']) > 200 ? '...' : '') . '</td>
        </tr>';
}

$html .= '
        </tbody>
    </table>
</body>
</html>';

// When browser receives this, it can be saved as PDF using the "Print to PDF" functionality
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: inline; filename="laporan_aduan_kebersihan_' . date('Y-m-d') . '.html"');

echo $html;
?>