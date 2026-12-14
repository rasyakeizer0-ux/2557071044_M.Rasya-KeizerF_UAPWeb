<?php
require_once 'koneksi.php';
wajibLogin();

$ringkasan = getRingkasanEvent();
$nama_panitia = $_SESSION['user_nama'] ?? 'Panitia';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-simevent.svg" alt="Logo SIM-EVENT" width="48" height="48">
            <div>
                <h1>SIM-EVENT</h1>
                <p>Halo, <strong><?= htmlspecialchars($nama_panitia); ?></strong> | <?= htmlspecialchars(KAMPUS_PENYELENGGARA); ?></p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="index.php">Data Peserta</a></li>
                <li><a href="tambah.php">Tambah Peserta</a></li>
                <li><a href="#aturan-acara">Aturan Acara</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Website Unila</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <!-- Banner Acara -->
        <section class="card hero-section">
            <img src="assets/banner-event.svg" alt="Banner Seminar dan Workshop SIM-EVENT" width="640" height="160" class="hero-banner">
            <div class="hero-text">
                <h2><?= htmlspecialchars(NAMA_EVENT); ?></h2>
                <p>Panel kendali panitia untuk memantau statistik pendaftar, jadwal rundown acara, serta mengelola data peserta seminar dan workshop.</p>
                <div class="hero-actions">
                    <a href="index.php" class="btn btn-primary">Kelola Data Peserta</a>
                    <a href="tambah.php" class="btn btn-secondary">+ Daftarkan Peserta</a>
                </div>
            </div>
        </section>

        <!-- Kartu Ringkasan Statistik (Position Relative + Badge Absolute) -->
        <section class="stats-grid">
            <article class="card stat-card">
                <span class="badge-status">Aktif</span>
                <h3>Total Pendaftar</h3>
                <p class="stat-number"><?= $ringkasan['total_peserta']; ?></p>
                <small>Peserta terdaftar di sistem</small>
            </article>
            <article class="card stat-card">
                <span class="badge-status">Tiket</span>
                <h3>Total Tiket Diterbitkan</h3>
                <p class="stat-number"><?= $ringkasan['total_tiket']; ?></p>
                <small>Akumulasi seluruh tiket</small>
            </article>
            <article class="card stat-card">
                <span class="badge-status">Kampus</span>
                <h3>Peserta Mahasiswa</h3>
                <p class="stat-number"><?= $ringkasan['total_mahasiswa']; ?></p>
                <small>Dari <?= $ringkasan['jumlah_instansi']; ?> instansi mitra</small>
            </article>
        </section>

        <div class="dashboard-split">
            <!-- Tabel Rundown Acara dengan Rowspan & Colspan -->
            <section class="card rundown-section">
                <h2>Rundown Acara Seminar &amp; Workshop</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th rowspan="2">Hari</th>
                                <th colspan="2">Sesi Kegiatan</th>
                                <th rowspan="2">Lokasi</th>
                            </tr>
                            <tr>
                                <th>Sesi Pagi</th>
                                <th>Sesi Siang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Hari ke-1</td>
                                <td>Seminar Nasional AI</td>
                                <td>Workshop Web Modern</td>
                                <td>Aula Gedung G</td>
                            </tr>
                            <tr>
                                <td>Hari ke-2</td>
                                <td>Workshop Keamanan Siber</td>
                                <td>Kompetisi UI/UX</td>
                                <td>Lab Komputer 1 &amp; 2</td>
                            </tr>
                            <tr class="table-note">
                                <td colspan="4"><strong>Catatan:</strong> Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Aside Daftar Sesi Workshop (<ul>) -->
            <aside class="card sidebar-info">
                <h3>Daftar Sesi Workshop</h3>
                <ul class="styled-list">
                    <?php foreach ($daftar_sesi as $sesi): ?>
                        <li><?= htmlspecialchars($sesi); ?></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </div>

        <!-- Section Aturan Acara & Alur Registrasi Ulang (Float Left & Clear Both) -->
        <section id="aturan-acara" class="card">
            <h2>Ketentuan &amp; Alur Registrasi Ulang</h2>
            <div class="info-box">
                <h3>Alur Registrasi Ulang Peserta</h3>
                <ol class="styled-list">
                    <li>Peserta datang ke meja registrasi 30 menit sebelum sesi dimulai.</li>
                    <li>Menunjukkan kode tiket pendaftaran (contoh: <code>EVT-VIP-01</code>).</li>
                    <li>Panitia memverifikasi data pada halaman Data Peserta.</li>
                    <li>Peserta menerima fasilitas tambahan (sertifikat/modul/konsumsi) sesuai paket.</li>
                </ol>
            </div>
            <div class="info-box-side">
                <h3>Tata Tertib Acara</h3>
                <p>Seluruh peserta dan panitia diwajibkan menjaga ketertiban selama rangkaian seminar dan workshop berlangsung. Gunakan tanda pengenal resmi di area Gedung G dan Lab Komputer.</p>
                <p>Informasi resmi kampus dapat diakses melalui <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Portal Resmi Universitas Lampung</a>.</p>
            </div>
            <div class="clear-fix"></div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SIM-EVENT HMJ Ilmu Komputer &mdash; M. Rasya Keizer F (2557071044)</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
