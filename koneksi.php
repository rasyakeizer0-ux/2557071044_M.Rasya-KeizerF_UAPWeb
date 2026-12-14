<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi koneksi database MySQL
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_uap_simevent';

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal: Pastikan layanan MySQL di Laragon sudah dijalankan dan database <strong>db_uap_simevent</strong> sudah dibuat. (' . htmlspecialchars($e->getMessage()) . ')');
}

mysqli_set_charset($conn, 'utf8mb4');

// Konstanta nama event & penyelenggara
define('NAMA_EVENT', 'SIM-EVENT: Seminar & Workshop Teknologi HMJ Ilmu Komputer');
const KAMPUS_PENYELENGGARA = 'Universitas Lampung';

// Tipe data array untuk daftar instansi, sesi workshop, fasilitas, dan saran kode tiket
$daftar_instansi = [
    'Universitas Lampung',
    'Institut Teknologi Sumatera',
    'Politeknik Negeri Lampung',
    'UIN Raden Intan Lampung',
    'Universitas Teknokrat Indonesia',
    'Umum / Profesional IT'
];

$daftar_sesi = [
    'Seminar Nasional AI (08:30 WIB)',
    'Workshop Web Modern (13:00 WIB)',
    'Workshop Keamanan Siber (08:30 WIB)',
    'Kompetisi UI/UX Design (13:00 WIB)'
];

$daftar_fasilitas = [
    'Sertifikat Cetak',
    'Modul Workshop',
    'Makan Siang'
];

$saran_kode_tiket = [
    'EVT-VIP-01',
    'EVT-REG-02',
    'EVT-STD-03',
    'EVT-WKS-04'
];

/**
 * Fungsi kustom 1: Variable scope STATIC
 * Menghasilkan nomor urut otomatis untuk baris tabel data peserta.
 */
function getNomorUrut(): int
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

/**
 * Fungsi kustom 2: Variable scope GLOBAL
 * Mengambil ringkasan statistik peserta dan tiket dari database.
 */
function getRingkasanEvent(): array
{
    global $conn, $daftar_instansi;

    $total_peserta = 0;
    $total_tiket = 0;
    $peserta_mahasiswa = 0;

    $sql = "SELECT 
                COUNT(*) AS total_peserta,
                COALESCE(SUM(jumlah_tiket), 0) AS total_tiket,
                SUM(CASE WHEN jenis_peserta = 'Mahasiswa' THEN 1 ELSE 0 END) AS total_mahasiswa
            FROM peserta_event";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $total_peserta = (int) ($row['total_peserta'] ?? 0);
        $total_tiket = (int) ($row['total_tiket'] ?? 0);
        $peserta_mahasiswa = (int) ($row['total_mahasiswa'] ?? 0);
    }

    return [
        'total_peserta' => $total_peserta,
        'total_tiket' => $total_tiket,
        'total_mahasiswa' => $peserta_mahasiswa,
        'jumlah_instansi' => count($daftar_instansi)
    ];
}

/**
 * Memastikan halaman terproteksi hanya dapat diakses oleh panitia yang sudah login.
 */
function wajibLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: auth.php');
        exit;
    }
}
?>
