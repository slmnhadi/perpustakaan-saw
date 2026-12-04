<?php
require_once __DIR__ . '/../config/koneksi.php';

// Menentukan halaman yang dibuka
$page = $_GET['page'] ?? 'dashboard';

// Menampilkan error saat proses pengembangan
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Menghitung total data buku
$query_buku = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku");
$data_buku = $query_buku ? mysqli_fetch_assoc($query_buku) : null;
$total_buku = $data_buku['total'] ?? 0;

// Menghitung total anggota
$query_anggota = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota");
$data_anggota = $query_anggota ? mysqli_fetch_assoc($query_anggota) : null;
$total_anggota = $data_anggota['total'] ?? 0;

// Menghitung total peminjaman
$query_pinjam = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman");
$data_pinjam = $query_pinjam ? mysqli_fetch_assoc($query_pinjam) : null;
$total_pinjam = $data_pinjam['total'] ?? 0;

// Menghitung total kriteria
$query_kriteria = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kriteria");
$data_kriteria = $query_kriteria ? mysqli_fetch_assoc($query_kriteria) : null;
$total_kriteria = $data_kriteria['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrasi Perpustakaan</title>

    <link rel="stylesheet" href="/perpustakaan_saw/assets/css/style.css">
</head>
<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">


<div class="sidebar-brand">
    <div class="logo-placeholder">
        <img src="images/logo-unindra.png" alt="Logo UNINDRA">
    </div>

    <div>
        <h3>Perpustakaan</h3>
        <small>Administrasi</small>
    </div>
</div>


        <nav class="sidebar-menu">

            <a href="index.php?page=dashboard"
               class="<?= $page == 'dashboard' ? 'active' : ''; ?>">
                Dashboard
            </a>

            <a href="index.php?page=buku"
               class="<?= in_array($page, ['buku', 'tambah_buku', 'edit_buku', 'hapus_buku']) ? 'active' : ''; ?>">
                Data Buku
            </a>

            <a href="index.php?page=anggota"
               class="<?= in_array($page, ['anggota', 'tambah_anggota', 'edit_anggota', 'hapus_anggota']) ? 'active' : ''; ?>">
                Data Anggota
            </a>

            <a href="index.php?page=peminjaman"
               class="<?= in_array($page, ['peminjaman', 'tambah_peminjaman']) ? 'active' : ''; ?>">
                Peminjaman
            </a>

            <a href="index.php?page=pengembalian"
               class="<?= $page == 'pengembalian' ? 'active' : ''; ?>">
                Pengembalian
            </a>

            <div class="menu-divider">SISTEM SAW</div>

            <a href="index.php?page=kriteria"
               class="<?= in_array($page, ['kriteria', 'tambah_kriteria', 'edit_kriteria', 'hapus_kriteria']) ? 'active' : ''; ?>">
                Data Kriteria
            </a>

            <a href="index.php?page=penilaian"
   class="<?= $page == 'penilaian' ? 'active' : ''; ?>">
    Penilaian
</a>
            <a href="index.php?page=hasil_saw"
   class="<?= $page == 'hasil_saw' ? 'active' : ''; ?>">
    Hasil Perankingan
</a>

<div class="menu-divider">LAINNYA</div>

<a href="index.php?page=riwayat_saw"
   class="<?= $page == 'riwayat_saw' ? 'active' : ''; ?>">
    Riwayat Hasil SAW
</a>

<a href="index.php?page=laporan"
   class="<?= $page == 'laporan' ? 'active' : ''; ?>">
    Laporan
</a>

<a href="logout.php">Logout</a>

        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="header">

<?php
$judul_halaman = [
    'dashboard' => 'Dashboard',
    'buku' => 'Data Buku',
    'tambah_buku' => 'Tambah Buku',
    'edit_buku' => 'Edit Buku',
    'anggota' => 'Data Anggota',
    'tambah_anggota' => 'Tambah Anggota',
    'edit_anggota' => 'Edit Anggota',
    'peminjaman' => 'Peminjaman',
    'tambah_peminjaman' => 'Tambah Peminjaman',
    'pengembalian' => 'Pengembalian',
    'kriteria' => 'Data Kriteria',
    'tambah_kriteria' => 'Tambah Kriteria',
    'edit_kriteria' => 'Edit Kriteria',
    'penilaian' => 'Penilaian',
    'hasil_saw' => 'Hasil Perankingan',
    'riwayat_saw' => 'Riwayat Hasil SAW',
    'laporan' => 'Laporan'
];

$judul = $judul_halaman[$page] ?? 'Halaman';
?>

<div class="header-left">
    <h2><?= htmlspecialchars($judul); ?></h2>
    <p>Administrasi Perpustakaan</p>
</div>

            <div class="header-right">
                <div class="admin-profile">
    <div class="admin-avatar">
        <?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)); ?>
    </div>

    <div>
        <strong>
            <?= htmlspecialchars($_SESSION['nama'] ?? 'Administrator'); ?>
        </strong>
        <small>Admin Perpustakaan</small>
    </div>
</div>
            </div>

        </header>

        <!-- CONTENT -->

        <?php if ($page == 'dashboard') : ?>

            <section class="content">

                <div class="welcome-section">
                    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['nama'] ?? 'Administrator'); ?>!</h1>
                    <p>Berikut ringkasan data perpustakaan hari ini.</p>
                </div>

                <div class="dashboard-cards">

                    <div class="dashboard-card card-blue">
                        <div class="card-icon">📚</div>
                        <div class="card-info">
                            <p>Total Buku</p>
                            <h2><?= $total_buku; ?></h2>
                            <small>Koleksi perpustakaan</small>
                        </div>
                    </div>

                    <div class="dashboard-card card-green">
                        <div class="card-icon">👥</div>
                        <div class="card-info">
                            <p>Total Anggota</p>
                            <h2><?= $total_anggota; ?></h2>
                            <small>Anggota perpustakaan</small>
                        </div>
                    </div>

                    <div class="dashboard-card card-orange">
                        <div class="card-icon">📖</div>
                        <div class="card-info">
                            <p>Total Peminjaman</p>
                            <h2><?= $total_pinjam; ?></h2>
                            <small>Transaksi peminjaman</small>
                        </div>
                    </div>

                    <div class="dashboard-card card-purple">
                        <div class="card-icon">📊</div>
                        <div class="card-info">
                            <p>Total Kriteria SAW</p>
                            <h2><?= $total_kriteria; ?></h2>
                            <small>Kriteria penilaian</small>
                        </div>
                    </div>

                </div>

            </section>

        <?php elseif ($page == 'buku') : ?>

            <?php include __DIR__ . '/buku.php'; ?>

        <?php elseif ($page == 'tambah_buku') : ?>

            <?php include __DIR__ . '/tambah_buku.php'; ?>

        <?php elseif ($page == 'edit_buku') : ?>

            <?php include __DIR__ . '/edit_buku.php'; ?>

        <?php elseif ($page == 'hapus_buku') : ?>

            <?php include __DIR__ . '/hapus_buku.php'; ?>

        <?php elseif ($page == 'anggota') : ?>

            <?php include __DIR__ . '/anggota.php'; ?>

        <?php elseif ($page == 'tambah_anggota') : ?>

            <?php include __DIR__ . '/tambah_anggota.php'; ?>

        <?php elseif ($page == 'edit_anggota') : ?>

            <?php include __DIR__ . '/edit_anggota.php'; ?>

        <?php elseif ($page == 'hapus_anggota') : ?>

            <?php include __DIR__ . '/hapus_anggota.php'; ?>

        <?php elseif ($page == 'peminjaman') : ?>

            <?php include __DIR__ . '/peminjaman.php'; ?>

        <?php elseif ($page == 'tambah_peminjaman') : ?>

            <?php include __DIR__ . '/tambah_peminjaman.php'; ?>

        <?php elseif ($page == 'pengembalian') : ?>

            <?php include __DIR__ . '/pengembalian.php'; ?>

        
        <?php elseif ($page == 'kriteria') : ?>

            <?php include __DIR__ . '/kriteria.php'; ?>

        <?php elseif ($page == 'tambah_kriteria') : ?>

            <?php include __DIR__ . '/tambah_kriteria.php'; ?>

        <?php elseif ($page == 'edit_kriteria') : ?>

            <?php include __DIR__ . '/edit_kriteria.php'; ?>

        <?php elseif ($page == 'hapus_kriteria') : ?>

            <?php include __DIR__ . '/hapus_kriteria.php'; ?>

        <?php elseif ($page == 'penilaian') : ?>

            <?php include __DIR__ . '/penilaian.php'; ?>

            <?php elseif ($page == 'hasil_saw') : ?>

    <?php include __DIR__ . '/hasil_saw.php'; ?>

                <?php elseif ($page == 'riwayat_saw') : ?>

    <?php include __DIR__ . '/riwayat_saw.php'; ?>

                    <?php elseif ($page == 'laporan') : ?>

    <?php include __DIR__ . '/laporan.php'; ?>

        <?php else : ?>

            <section class="content">
                <h1>Halaman tidak ditemukan</h1>
            </section>

        <?php endif; ?>


    </main>

</div>

</body>
</html>
