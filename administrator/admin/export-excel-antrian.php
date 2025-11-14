<?php
require 'excel/vendor/autoload.php'; // autoload composer

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require_once '../includes/koneksi.php';
date_default_timezone_set("Asia/Jakarta");

$filterDate = isset($_GET['filterDate']) ? $_GET['filterDate'] : date('Y-m-d');

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header
$headers = ['No', 'Nomor', 'Jenis', 'Tanggal', 'Peserta', 'No WA','Jenis Layanan', 'Status', 'Booking', 'Panggil', 'Selesai', 'Waktu Tunggu'];
$sheet->fromArray($headers, NULL, 'A1');

// Data
$query = $conn->query("SELECT * FROM antrian WHERE DATE(date) = '$filterDate' ORDER BY time_taken ASC");
$rowNum = 2;
$no = 1;

while ($row = $query->fetch_assoc()) {
    $waitTime = '-';
    if (!empty($row['time_called']) && !empty($row['time_taken'])) {
        $waitSeconds = strtotime($row['time_called']) - strtotime($row['time_taken']);
        $waitTime = gmdate("H:i:s", $waitSeconds);
    }

    $sheet->fromArray([
        $no++,
        "ONL_" . $row['jenis'] . $row['nomor'],
        $row['jenis'],
        $row['date'],
        $row['username'],
        "'".$row['no_hp'],
        $row['layanan'],
        ucfirst($row['status']),
        $row['time_taken'],
        $row['time_called'],
        $row['time_finished'],
        $waitTime
    ], NULL, "A$rowNum");

    $rowNum++;
}

// 🔥 Auto size kolom
foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Export
$filename = "antrian_" . $filterDate . ".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
