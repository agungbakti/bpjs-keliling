<?php
require_once '../includes/koneksi.php';
session_start();
date_default_timezone_set('Asia/Jakarta'); //ini

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

header('Content-Type: application/json');

// Cek apakah user admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_antrian = intval($_POST['id']);
    $jenis_layanan = $conn->real_escape_string($_POST['jenis_layanan']);
    $time_called = date('H:i:s');
    
    $update = $conn->query("UPDATE antrian 
                            SET status='called', 
                                layanan='$jenis_layanan',
                                time_called='$time_called' 
                            WHERE id_antrian=$id_antrian");

    if ($update) {
        echo json_encode(['success' => true, 'message' => 'Antrian berhasil dipanggil']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memanggil antrian']);
    }
}
?>