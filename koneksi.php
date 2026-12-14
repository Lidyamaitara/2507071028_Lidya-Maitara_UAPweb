<?php
session_start();

const NAMA_EVENT = "SIM-EVENT";
$daftarInstansi = ["Universitas Lampung", "Institut Teknologi Sumatera", "Universitas Teknokrat Indonesia", "Umum"];
$daftarJenis = ["Mahasiswa", "Umum"];
$daftarFasilitas = ["Sertifikat Cetak", "Modul Workshop", "Makan Siang"];

$conn = mysqli_connect("localhost", "root", "", "db_uap_simevent");
if (!$conn) {
    die("Koneksi database gagal.");
}

// Variable scope global
function judulHalaman($halaman) {
    global $namaPanitia;
    $namaPanitia = $_SESSION['nama'] ?? 'Tamu';
    return $halaman . " | " . NAMA_EVENT;
}

// Variable scope static
function nomorUrut() {
    static $no = 0;
    return ++$no;
}

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES);
}

function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit;
    }
}

function atas($halaman) {
    $judul = judulHalaman($halaman);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . e($judul) . '</title><link rel="stylesheet" href="style.css"></head><body>
    <header id="kepala"><img src="assets/logo.svg" alt="Logo SIM-EVENT" width="160" height="48"><nav>';
    if (isset($_SESSION['user_id'])) {
        echo '<a href="dashboard.php">Dashboard</a><a href="index.php">Peserta</a>
        <a href="tambah.php">Tambah</a><a href="logout.php">Logout</a>';
    }
    echo '</nav></header><main>';
}

function bawah() {
    echo '</main><footer>&copy; 2026 ' . NAMA_EVENT . ' &middot;
    <a href="https://www.unila.ac.id" target="_blank">Universitas Lampung</a></footer>
    <script src="script.js"></script></body></html>';
}

// Form untuk tambah dan edit
function formPeserta($d, $judul) {
    global $daftarInstansi, $daftarJenis, $daftarFasilitas;
    $terpilih = explode(", ", $d['fasilitas'] ?? '');
    ?>
    <form method="POST" class="card">
        <input type="hidden" name="panitia" value="<?= e($_SESSION['nama']) ?>">
        <fieldset>
            <legend><?= e($judul) ?></legend>
            <label>Kode Tiket
                <input type="text" name="kode_tiket" list="kode" maxlength="20" required value="<?= e($d['kode_tiket'] ?? '') ?>">
            </label>
            <datalist id="kode">
                <option value="EVT-VIP-01"><option value="EVT-REG-02"><option value="EVT-REG-03">
            </datalist>
            <label>Nama Peserta
                <input type="text" name="nama_peserta" maxlength="100" required value="<?= e($d['nama_peserta'] ?? '') ?>">
            </label>
            <label>Instansi
                <select name="instansi" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($daftarInstansi as $i): ?>
                        <option <?= ($d['instansi'] ?? '') === $i ? 'selected' : '' ?>><?= e($i) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Jumlah Tiket
                <input type="number" name="jumlah_tiket" min="1" required value="<?= e($d['jumlah_tiket'] ?? 1) ?>">
            </label>
            <div class="pilihan">Jenis Peserta:
                <?php foreach ($daftarJenis as $j): ?>
                    <label><input type="radio" name="jenis_peserta" value="<?= $j ?>" required <?= ($d['jenis_peserta'] ?? '') === $j ? 'checked' : '' ?>> <?= $j ?></label>
                <?php endforeach; ?>
            </div>
            <div class="pilihan">Fasilitas:
                <?php foreach ($daftarFasilitas as $f): ?>
                    <label><input type="checkbox" name="fasilitas[]" value="<?= $f ?>" <?= in_array($f, $terpilih) ? 'checked' : '' ?>> <?= $f ?></label>
                <?php endforeach; ?>
            </div>
            <label>Tanggal Daftar
                <input type="date" name="tanggal_daftar" required value="<?= e($d['tanggal_daftar'] ?? '') ?>">
            </label>
            <label>Jam Sesi
                <input type="time" name="jam_sesi" required value="<?= e(substr($d['jam_sesi'] ?? '', 0, 5)) ?>">
            </label>
            <button type="submit">Simpan Peserta</button>
        </fieldset>
    </form>
    <?php
}

function dataPost() {
    return [
        trim($_POST['kode_tiket']), trim($_POST['nama_peserta']), $_POST['instansi'],
        (int) $_POST['jumlah_tiket'], $_POST['jenis_peserta'],
        implode(", ", $_POST['fasilitas'] ?? []),
        $_POST['tanggal_daftar'], $_POST['jam_sesi']
    ];
}
