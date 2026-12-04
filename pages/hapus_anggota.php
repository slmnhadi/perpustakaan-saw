
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil ID anggota dari URL
$id_anggota = $_GET['id'] ?? '';

// Validasi ID
if (
    $id_anggota === '' ||
    !ctype_digit((string) $id_anggota) ||
    (int) $id_anggota < 1
) {
    echo "<script>
        alert('ID anggota tidak valid!');
        window.location='index.php?page=anggota';
    </script>";
    exit;
}

// Memeriksa apakah anggota memiliki transaksi peminjaman
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) AS total FROM peminjaman WHERE id_anggota = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_anggota);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$cek = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Jika masih memiliki transaksi, penghapusan ditolak
if ($cek['total'] > 0) {
    echo "<script>
        alert('Anggota tidak dapat dihapus karena masih memiliki riwayat peminjaman!');
        window.location='index.php?page=anggota';
    </script>";
    exit;
}

// Menghapus data anggota
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM anggota WHERE id_anggota = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_anggota);
$query = mysqli_stmt_execute($stmt);

// Memeriksa hasil penghapusan
if ($query && mysqli_stmt_affected_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);

    echo "<script>
        alert('Anggota berhasil dihapus!');
        window.location='index.php?page=anggota';
    </script>";
} else {
    mysqli_stmt_close($stmt);

    echo "<script>
        alert('Anggota gagal dihapus atau tidak ditemukan!');
        window.location='index.php?page=anggota';
    </script>";
}

exit;
