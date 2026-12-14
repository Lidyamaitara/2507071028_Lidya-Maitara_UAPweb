<?php
require 'koneksi.php';
cekLogin();
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM peserta_event WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
header("Location: index.php");
exit;
