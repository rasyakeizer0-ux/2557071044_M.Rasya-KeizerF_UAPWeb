<?php
require_once 'koneksi.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'register') {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $email === '' || $password === '') {
            $pesan_error = 'Semua kolom registrasi wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan_error = 'Format email tidak valid.';
        } elseif (strlen($password) < 6) {
            $pesan_error = 'Password minimal harus 6 karakter.';
        } else {
            // Cek apakah username sudah terdaftar
            $stmt_cek = $conn->prepare('SELECT id FROM users WHERE nama = ?');
            $stmt_cek->bind_param('s', $nama);
            $stmt_cek->execute();
            $stmt_cek->store_result();

            if ($stmt_cek->num_rows > 0) {
                $pesan_error = 'Username panitia sudah terdaftar. Silakan gunakan nama lain.';
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt_insert = $conn->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
                $stmt_insert->bind_param('sss', $nama, $email, $password_hash);

                if ($stmt_insert->execute()) {
                    $pesan_sukses = 'Registrasi berhasil! Silakan login menggunakan akun panitia Anda.';
                } else {
                    $pesan_error = 'Terjadi kesalahan saat menyimpan akun.';
                }
                $stmt_insert->close();
            }
            $stmt_cek->close();
        }
    } elseif ($aksi === 'login') {
        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $password === '') {
            $pesan_error = 'Username dan password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $pesan_error = 'Password minimal harus 6 karakter.';
        } else {
            $stmt_login = $conn->prepare('SELECT id, nama, email, password FROM users WHERE nama = ? LIMIT 1');
            $stmt_login->bind_param('s', $nama);
            $stmt_login->execute();
            $result = $stmt_login->get_result();

            if ($user = $result->fetch_assoc()) {
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nama'] = $user['nama'];
                    $_SESSION['user_email'] = $user['email'];
                    $stmt_login->close();
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $pesan_error = 'Password yang Anda masukkan salah.';
                }
            } else {
                $pesan_error = 'Akun panitia tidak ditemukan.';
            }
            $stmt_login->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi Panitia - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-simevent.svg" alt="Logo SIM-EVENT" width="48" height="48">
            <div>
                <h1>SIM-EVENT HMJ Ilkom</h1>
                <p><?= htmlspecialchars(NAMA_EVENT); ?></p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="auth.php" class="active">Login &amp; Registrasi</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Portal Unila</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card auth-intro">
            <h2>Portal Panitia Acara</h2>
            <p>Silakan masuk menggunakan akun panitia atau daftar akun baru untuk mengelola data peserta <strong><?= htmlspecialchars(KAMPUS_PENYELENGGARA); ?></strong>.</p>
        </section>

        <?php if ($pesan_error !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <?php if ($pesan_sukses !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($pesan_sukses); ?></div>
        <?php endif; ?>

        <section class="auth-grid">
            <!-- Form Login Panitia -->
            <article class="card">
                <form action="auth.php" method="POST" class="form-layout">
                    <input type="hidden" name="aksi" value="login">
                    <fieldset>
                        <legend>Login Panitia</legend>

                        <div class="form-group">
                            <label for="login_nama">Username Panitia</label>
                            <input type="text" id="login_nama" name="nama" placeholder="Masukkan username (contoh: rasya)" required>
                        </div>

                        <div class="form-group">
                            <label for="login_password">Password</label>
                            <input type="password" id="login_password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Masuk ke Dashboard</button>
                    </fieldset>
                </form>
            </article>

            <!-- Form Registrasi Panitia -->
            <article class="card">
                <form action="auth.php" method="POST" class="form-layout">
                    <input type="hidden" name="aksi" value="register">
                    <fieldset>
                        <legend>Registrasi Panitia Baru</legend>

                        <div class="form-group">
                            <label for="reg_nama">Username Panitia</label>
                            <input type="text" id="reg_nama" name="nama" placeholder="Nama singkat unik" maxlength="50" required>
                        </div>

                        <div class="form-group">
                            <label for="reg_email">Email Panitia</label>
                            <input type="email" id="reg_email" name="email" placeholder="panitia@unila.ac.id" maxlength="100" required>
                        </div>

                        <div class="form-group">
                            <label for="reg_password">Password</label>
                            <input type="password" id="reg_password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                        </div>

                        <button type="submit" class="btn btn-secondary">Daftar Akun Panitia</button>
                    </fieldset>
                </form>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SIM-EVENT HMJ Ilmu Komputer &mdash; M. Rasya Keizer F (2557071044)</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
