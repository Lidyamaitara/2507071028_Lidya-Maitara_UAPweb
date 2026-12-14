<?php
require 'koneksi.php';
cekLogin();
$r = $conn->query("SELECT COUNT(*) AS peserta, COALESCE(SUM(jumlah_tiket),0) AS tiket FROM peserta_event")->fetch_assoc();
atas("Dashboard");
?>
<h1>Halo, <?= e($namaPanitia) ?></h1>
<p><a href="#aturan-acara">Lihat aturan acara</a></p>

<section class="statistik">
    <article class="card"><span class="badge">Aktif</span><h2><?= (int) $r['peserta'] ?></h2><p>Pendaftar</p></article>
    <article class="card"><span class="badge">Total</span><h2><?= (int) $r['tiket'] ?></h2><p>Tiket</p></article>
</section>

<section class="card gulir">
    <h2>Rundown Acara</h2>
    <table>
        <tr><th rowspan="2">Hari</th><th colspan="2">Sesi</th><th rowspan="2">Lokasi</th></tr>
        <tr><th>Sesi Pagi</th><th>Sesi Siang</th></tr>
        <tr><td>Hari ke-1</td><td>Seminar Nasional AI</td><td>Workshop Web Modern</td><td>Aula Gedung G</td></tr>
        <tr><td>Hari ke-2</td><td>Workshop Keamanan Siber</td><td>Kompetisi UI/UX</td><td>Lab Komputer 1 &amp; 2</td></tr>
        <tr><td colspan="4">Catatan: Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai</td></tr>
    </table>
</section>

<section id="aturan-acara" class="ketentuan">
    <article class="kotak">
        <h2>Alur Registrasi Ulang</h2>
        <ol><li>Datang 30 menit sebelum sesi.</li><li>Tunjukkan kode tiket.</li><li>Ambil fasilitas.</li></ol>
    </article>
    <aside class="kotak">
        <h2>Sesi Workshop</h2>
        <ul><li>Web Modern</li><li>Keamanan Siber</li><li>UI/UX</li></ul>
    </aside>
    <div class="bersih"></div>
</section>
<?php bawah(); ?>
