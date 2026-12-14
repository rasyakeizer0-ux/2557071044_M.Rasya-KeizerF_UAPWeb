<?php
require_once 'koneksi.php';
wajibLogin();

$cari = trim($_GET['cari'] ?? '');
$filter_instansi = trim($_GET['filter_instansi'] ?? '');
$filter_jenis = trim($_GET['filter_jenis'] ?? '');

// Menyusun query pencarian & filter dinamis menggunakan prepared statement
$conditions = [];
$params = [];
$types = '';

if ($cari !== '') {
    $conditions[] = '(kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ? OR fasilitas LIKE ?)';
    $keyword = '%' . $cari . '%';
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $types .= 'ssss';
}

if ($filter_instansi !== '') {
    $conditions[] = 'instansi = ?';
    $params[] = $filter_instansi;
    $types .= 's';
}

if ($filter_jenis !== '') {
    $conditions[] = 'jenis_peserta = ?';
    $params[] = $filter_jenis;
    $types .= 's';
}

$sql = 'SELECT * FROM peserta_event';
if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY id DESC';

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$status_pesan = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta Event - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-simevent.svg" alt="Logo SIM-EVENT" width="48" height="48">
            <div>
                <h1>SIM-EVENT</h1>
                <p>Manajemen Data Peserta &mdash; Panitia: <strong><?= htmlspecialchars($_SESSION['user_nama'] ?? ''); ?></strong></p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php" class="active">Data Peserta</a></li>
                <li><a href="tambah.php">Tambah Peserta</a></li>
                <li><a href="dashboard.php#aturan-acara">Aturan Acara</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Website Unila</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php if ($status_pesan === 'ditambah'): ?>
            <div class="alert alert-success">Data peserta berhasil ditambahkan!</div>
        <?php elseif ($status_pesan === 'diubah'): ?>
            <div class="alert alert-success">Data peserta berhasil diperbarui!</div>
        <?php elseif ($status_pesan === 'dihapus'): ?>
            <div class="alert alert-success">Data peserta berhasil dihapus!</div>
        <?php endif; ?>

        <!-- Pencarian & Filter Data (GET) -->
        <section id="search-bar" class="card">
            <div class="section-header">
                <h2>Daftar Peserta Seminar &amp; Workshop</h2>
                <a href="tambah.php" class="btn btn-primary">+ Tambah Peserta Baru</a>
            </div>

            <form action="index.php" method="GET" class="filter-form">
                <div class="form-group">
                    <label for="cari">Pencarian Peserta</label>
                    <input type="search" id="cari" name="cari" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari kode tiket, nama, instansi...">
                </div>

                <div class="form-group">
                    <label for="filter_instansi">Filter Instansi</label>
                    <select id="filter_instansi" name="filter_instansi">
                        <option value="">-- Semua Instansi --</option>
                        <?php foreach ($daftar_instansi as $inst): ?>
                            <option value="<?= htmlspecialchars($inst); ?>" <?= $filter_instansi === $inst ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($inst); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="filter_jenis">Filter Jenis Peserta</label>
                    <select id="filter_jenis" name="filter_jenis">
                        <option value="">-- Semua Jenis --</option>
                        <option value="Mahasiswa" <?= $filter_jenis === 'Mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
                        <option value="Umum" <?= $filter_jenis === 'Umum' ? 'selected' : ''; ?>>Umum</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Cari &amp; Filter</button>
                    <a href="index.php" class="btn btn-outline">Reset</a>
                </div>
            </form>
        </section>

        <!-- Tabel Data Peserta -->
        <section class="card">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Tiket</th>
                            <th>Nama Peserta</th>
                            <th>Instansi</th>
                            <th>Tiket</th>
                            <th>Jenis</th>
                            <th>Fasilitas</th>
                            <th>Tanggal &amp; Jam Sesi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= getNomorUrut(); ?></td>
                                    <td><span class="ticket-code"><?= htmlspecialchars($row['kode_tiket']); ?></span></td>
                                    <td><?= htmlspecialchars($row['nama_peserta']); ?></td>
                                    <td><?= htmlspecialchars($row['instansi']); ?></td>
                                    <td><?= (int) $row['jumlah_tiket']; ?></td>
                                    <td>
                                        <span class="pill <?= $row['jenis_peserta'] === 'Mahasiswa' ? 'pill-mhs' : 'pill-umum'; ?>">
                                            <?= htmlspecialchars($row['jenis_peserta']); ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($row['fasilitas']); ?></td>
                                    <td><?= htmlspecialchars($row['tanggal_daftar']); ?> <br><small><?= htmlspecialchars(substr($row['jam_sesi'], 0, 5)); ?> WIB</small></td>
                                    <td class="aksi-cell">
                                        <a href="edit.php?id=<?= (int) $row['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                                        <a href="hapus.php?id=<?= (int) $row['id']; ?>&amp;confirm=1" class="btn btn-sm btn-hapus" data-nama="<?= htmlspecialchars($row['nama_peserta']); ?>">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="empty-state">Tidak ada data peserta yang sesuai dengan pencarian/filter.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SIM-EVENT HMJ Ilmu Komputer &mdash; M. Rasya Keizer F (2557071044)</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
<?php $stmt->close(); ?>
