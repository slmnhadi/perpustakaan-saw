
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil ID kriteria dari URL
$id_kriteria = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_kriteria <= 0) {
    echo "<script>
        alert('ID kriteria tidak valid!');
        window.location='index.php?page=kriteria';
    </script>";
    exit;
}

// Memeriksa apakah kriteria digunakan dalam penilaian
$cek = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total
    FROM penilaian
    WHERE id_kriteria = $id_kriteria
");

if (!$cek) {
    die("Gagal memeriksa data: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($cek);

if ($data['total'] > 0) {
    echo "<script>
        alert('Kriteria tidak dapat dihapus karena sudah digunakan dalam penilaian!');
        window.location='index.php?page=kriteria';
    </script>";
    exit;
}

// Menghapus kriteria
$hapus = mysqli_query($koneksi, "
    DELETE FROM kriteria
    WHERE id_kriteria = $id_kriteria
");

if ($hapus) {
    echo "<script>
        alert('Data kriteria berhasil dihapus!');
        window.location='index.php?page=kriteria';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus kriteria: " . addslashes(mysqli_error($koneksi)) . "');
        window.location='index.php?page=kriteria';
    </script>";
}

exit;
?>
