
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil ID buku dari URL
$id_buku = $_GET['id'] ?? '';

// Validasi ID
if ($id_buku == '' || !ctype_digit($id_buku)) {
    echo "<script>
        alert('ID buku tidak valid!');
        window.location='index.php?page=buku';
    </script>";
    exit;
}

// Menghapus data buku
$query = mysqli_query(
    $koneksi,
    "DELETE FROM buku WHERE id_buku='$id_buku'"
);

// Memeriksa hasil penghapusan
if ($query && mysqli_affected_rows($koneksi) > 0) {
    echo "<script>
        alert('Buku berhasil dihapus!');
        window.location='index.php?page=buku';
    </script>";
} else {
    echo "<script>
        alert('Buku gagal dihapus atau tidak ditemukan!');
        window.location='index.php?page=buku';
    </script>";
}

exit;
