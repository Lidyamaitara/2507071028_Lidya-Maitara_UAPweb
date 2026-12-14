<?php
require 'koneksi.php';
cekLogin();
$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = dataPost();
    $data[] = $id;
    $stmt = $conn->prepare("UPDATE peserta_event SET kode_tiket=?, nama_peserta=?, instansi=?,
        jumlah_tiket=?, jenis_peserta=?, fasilitas=?, tanggal_daftar=?, jam_sesi=? WHERE id=?");
    $stmt->bind_param("sssissssi", ...$data);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM peserta_event WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();
if (!$d) {
    header("Location: index.php");
    exit;
}

atas("Edit Peserta");
formPeserta($d, "Edit Peserta");
bawah();
