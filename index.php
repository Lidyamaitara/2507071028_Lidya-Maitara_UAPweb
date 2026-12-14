<?php
require 'koneksi.php';
cekLogin();
$cari = trim($_GET['cari'] ?? '');
$jenis = $_GET['jenis'] ?? '';
$kata = "%$cari%";

$stmt = $conn->prepare("SELECT * FROM peserta_event
    WHERE (kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ?)
    AND (? = '' OR jenis_peserta = ?) ORDER BY id DESC");
$stmt->bind_param("sssss", $kata, $kata, $kata, $jenis, $jenis);
$stmt->execute();
$hasil = $stmt->get_result();
atas("Data Peserta");
?>
<h1>Data Peserta</h1>
<form method="GET" class="card cari">
    <input type="search" name="cari" placeholder="Cari kode, nama, instansi" value="<?= e($cari) ?>">
    <select name="jenis">
        <option value="">Semua jenis</option>
        <?php foreach ($daftarJenis as $j): ?>
            <option <?= $jenis === $j ? 'selected' : '' ?>><?= $j ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Cari</button>
</form>
<section class="card gulir">
    <table class="data">
        <tr><th>No</th><th>Kode</th><th>Nama</th><th>Instansi</th><th>Tiket</th><th>Jenis</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Aksi</th></tr>
        <?php while ($d = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= nomorUrut() ?></td>
            <?php foreach (['kode_tiket','nama_peserta','instansi','jumlah_tiket','jenis_peserta','fasilitas','tanggal_daftar','jam_sesi'] as $k): ?>
                <td><?= e($d[$k]) ?></td>
            <?php endforeach; ?>
            <td><a href="edit.php?id=<?= $d['id'] ?>">Edit</a>
                <a href="hapus.php?id=<?= $d['id'] ?>" class="hapus">Hapus</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php if ($hasil->num_rows === 0): ?><p>Belum ada data yang cocok.</p><?php endif; ?>
</section>
<?php bawah(); ?>
