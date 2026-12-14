<?php
require 'koneksi.php';
cekLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO peserta_event
        (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssissss", ...dataPost());
    $stmt->execute();
    header("Location: index.php");
    exit;
}

atas("Tambah Peserta");
formPeserta([], "Tambah Peserta");
bawah();
