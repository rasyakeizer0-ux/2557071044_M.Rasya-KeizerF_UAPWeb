<?php
require_once 'koneksi.php';
wajibLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Jika konfirmasi sudah diberikan (via tombol Hapus atau halaman konfirmasi), eksekusi penghapusan
if (isset($_GET['confirm']) && $_GET['confirm'] === '1') {
    $stmt = $conn->prepare('DELETE FROM peserta_event WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    header('Location: index.php?status=dihapus');
    exit;
}

// Jika diakses langsung tanpa parameter confirm=1, tampilkan halaman konfirmasi
$stmt = $conn->prepare('SELECT id, kode_tiket, nama_peserta FROM peserta_event WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Hapus - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-simevent.svg" alt="Logo SIM-EVENT" width="48" height="48">
            <div>
                <h1>SIM-EVENT</h1>
                <p>Konfirmasi Penghapusan Data</p>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card confirm-card">
            <h2>Konfirmasi Hapus Peserta</h2>
            <p>Apakah Anda yakin ingin menghapus peserta <strong><?= htmlspecialchars($data['nama_peserta']); ?></strong> (Kode Tiket: <code><?= htmlspecialchars($data['kode_tiket']); ?></code>)?</p>
            <div class="form-actions">
                <a href="hapus.php?id=<?= (int) $data['id']; ?>&amp;confirm=1" class="btn btn-danger">Ya, Hapus Data</a>
                <a href="index.php" class="btn btn-outline">Batal</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SIM-EVENT HMJ Ilmu Komputer &mdash; M. Rasya Keizer F (2557071044)</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
