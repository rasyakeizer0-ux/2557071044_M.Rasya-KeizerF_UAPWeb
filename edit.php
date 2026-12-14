<?php
require_once 'koneksi.php';
wajibLogin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_tiket     = trim($_POST['kode_tiket'] ?? '');
    $nama_peserta   = trim($_POST['nama_peserta'] ?? '');
    $instansi       = trim($_POST['instansi'] ?? '');
    $jumlah_tiket   = (int) ($_POST['jumlah_tiket'] ?? 1);
    $jenis_peserta  = trim($_POST['jenis_peserta'] ?? '');
    $fasilitas_arr  = $_POST['fasilitas'] ?? [];
    $fasilitas      = !empty($fasilitas_arr) ? implode(', ', $fasilitas_arr) : 'Tidak ada';
    $tanggal_daftar = trim($_POST['tanggal_daftar'] ?? '');
    $jam_sesi       = trim($_POST['jam_sesi'] ?? '');

    if ($kode_tiket === '' || $nama_peserta === '' || $instansi === '' || $jenis_peserta === '' || $tanggal_daftar === '' || $jam_sesi === '') {
        $pesan_error = 'Harap lengkapi seluruh kolom yang wajib diisi.';
    } elseif ($jumlah_tiket < 1) {
        $pesan_error = 'Jumlah tiket minimal adalah 1.';
    } else {
        $stmt_update = $conn->prepare(
            'UPDATE peserta_event
             SET kode_tiket = ?, nama_peserta = ?, instansi = ?, jumlah_tiket = ?, jenis_peserta = ?, fasilitas = ?, tanggal_daftar = ?, jam_sesi = ?
             WHERE id = ?'
        );
        $stmt_update->bind_param(
            'sssissssi',
            $kode_tiket,
            $nama_peserta,
            $instansi,
            $jumlah_tiket,
            $jenis_peserta,
            $fasilitas,
            $tanggal_daftar,
            $jam_sesi,
            $id
        );

        if ($stmt_update->execute()) {
            $stmt_update->close();
            header('Location: index.php?status=diubah');
            exit;
        } else {
            $pesan_error = 'Gagal memperbarui data peserta.';
        }
        $stmt_update->close();
    }
}

// Ambil data lama peserta
$stmt = $conn->prepare('SELECT * FROM peserta_event WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header('Location: index.php');
    exit;
}

$fasilitas_terpilih = array_map('trim', explode(',', $data['fasilitas']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-simevent.svg" alt="Logo SIM-EVENT" width="48" height="48">
            <div>
                <h1>SIM-EVENT</h1>
                <p>Perbarui Data Peserta</p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php" class="active">Data Peserta</a></li>
                <li><a href="tambah.php">Tambah Peserta</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Website Unila</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php if ($pesan_error !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <section class="card form-card">
            <h2>Edit Data Peserta: <?= htmlspecialchars($data['nama_peserta']); ?></h2>
            <form action="edit.php?id=<?= (int) $data['id']; ?>" method="POST" class="form-layout">
                <input type="hidden" name="id" value="<?= (int) $data['id']; ?>">
                <input type="hidden" name="panitia_pencatat" value="<?= htmlspecialchars($_SESSION['user_nama'] ?? ''); ?>">

                <fieldset>
                    <legend>Pembaruan Data Tiket &amp; Peserta</legend>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="kode_tiket">Kode Tiket</label>
                            <input type="text" id="kode_tiket" name="kode_tiket" list="kode-tiket-list" value="<?= htmlspecialchars($data['kode_tiket']); ?>" maxlength="20" required>
                            <datalist id="kode-tiket-list">
                                <?php foreach ($saran_kode_tiket as $kode): ?>
                                    <option value="<?= htmlspecialchars($kode); ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <div class="form-group">
                            <label for="nama_peserta">Nama Lengkap Peserta</label>
                            <input type="text" id="nama_peserta" name="nama_peserta" value="<?= htmlspecialchars($data['nama_peserta']); ?>" maxlength="100" required>
                        </div>

                        <div class="form-group">
                            <label for="instansi">Instansi / Asal Kampus</label>
                            <select id="instansi" name="instansi" required>
                                <option value="">-- Pilih Instansi --</option>
                                <?php foreach ($daftar_instansi as $inst): ?>
                                    <option value="<?= htmlspecialchars($inst); ?>" <?= $data['instansi'] === $inst ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($inst); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_tiket">Jumlah Tiket</label>
                            <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="20" value="<?= (int) $data['jumlah_tiket']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_daftar">Tanggal Daftar</label>
                            <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="<?= htmlspecialchars($data['tanggal_daftar']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="jam_sesi">Jam Sesi</label>
                            <input type="time" id="jam_sesi" name="jam_sesi" value="<?= htmlspecialchars(substr($data['jam_sesi'], 0, 5)); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Jenis Peserta</label>
                        <div class="option-group">
                            <label class="option-item">
                                <input type="radio" name="jenis_peserta" value="Mahasiswa" <?= $data['jenis_peserta'] === 'Mahasiswa' ? 'checked' : ''; ?> required> Mahasiswa
                            </label>
                            <label class="option-item">
                                <input type="radio" name="jenis_peserta" value="Umum" <?= $data['jenis_peserta'] === 'Umum' ? 'checked' : ''; ?> required> Umum
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Fasilitas Tambahan</label>
                        <div class="option-group">
                            <?php foreach ($daftar_fasilitas as $fas): ?>
                                <label class="option-item">
                                    <input type="checkbox" name="fasilitas[]" value="<?= htmlspecialchars($fas); ?>" <?= in_array($fas, $fasilitas_terpilih, true) ? 'checked' : ''; ?>>
                                    <?= htmlspecialchars($fas); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-outline">Batal</a>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SIM-EVENT HMJ Ilmu Komputer &mdash; M. Rasya Keizer F (2557071044)</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
