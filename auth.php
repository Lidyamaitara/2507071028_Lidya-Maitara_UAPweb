<?php
require 'koneksi.php';
$pesan = "";
$daftar = isset($_GET['daftar']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $password === '' || ($daftar && $email === '')) {
        $pesan = "Semua input wajib diisi.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } else {
        $stmt = $conn->prepare("SELECT id, nama, password FROM users WHERE nama = ? OR email = ?");
        $stmt->bind_param("ss", $nama, $nama);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($daftar && $user) {
            $pesan = "Nama sudah dipakai.";
        } elseif ($daftar) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nama, $email, $hash);
            $stmt->execute();
            header("Location: auth.php");
            exit;
        } elseif (!$user) {
            $pesan = "Akun '$nama' tidak ditemukan.";
        } elseif (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            header("Location: dashboard.php");
            exit;
        } else {
            $pesan = "Password salah.";
        }
    }
}

atas($daftar ? "Registrasi" : "Login");
?>
<section class="sempit">
    <form method="POST" class="card">
        <fieldset>
            <legend><?= $daftar ? "Registrasi Panitia" : "Login Panitia" ?></legend>
            <p class="pesan"><?= e($pesan) ?></p>
            <label><?= $daftar ? "Nama" : "Nama atau Email" ?> <input type="text" name="nama" maxlength="100" required></label>
            <?php if ($daftar): ?>
                <label>Email <input type="email" name="email" maxlength="100" required></label>
            <?php endif; ?>
            <label>Password <input type="password" name="password" minlength="6" required></label>
            <button type="submit"><?= $daftar ? "Daftar" : "Masuk" ?></button>
        </fieldset>
    </form>
    <p><a href="<?= $daftar ? 'auth.php' : 'auth.php?daftar=1' ?>"><?= $daftar ? 'Sudah punya akun? Login' : 'Belum punya akun? Daftar' ?></a></p>
</section>
<?php bawah(); ?>