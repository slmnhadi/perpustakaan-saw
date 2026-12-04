
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil dan memvalidasi ID buku
$id_buku = $_GET['id'] ?? '';

if (!ctype_digit((string)$id_buku) || (int)$id_buku <= 0) {
    echo "ID buku tidak valid!";
    exit;
}

// Mengambil data buku
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM buku WHERE id_buku = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_buku);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    echo "Data buku tidak ditemukan!";
    exit;
}

// Proses update buku
if (isset($_POST['update'])) {

    $judul_buku   = trim($_POST['judul_buku'] ?? '');
    $penulis      = trim($_POST['penulis'] ?? '');
    $penerbit     = trim($_POST['penerbit'] ?? '');
    $tahun_terbit = trim($_POST['tahun_terbit'] ?? '');
    $kategori     = trim($_POST['kategori'] ?? '');
    $stok         = trim($_POST['stok'] ?? '');

    $tahun_sekarang = (int) date('Y');

    // Validasi kolom wajib
    if (
        $judul_buku === '' ||
        $penulis === '' ||
        $penerbit === '' ||
        $tahun_terbit === '' ||
        $kategori === '' ||
        $stok === ''
    ) {
        echo "<script>alert('Semua kolom wajib diisi!');</script>";

    } elseif (
        !ctype_digit($tahun_terbit) ||
        (int)$tahun_terbit < 1000 ||
        (int)$tahun_terbit > $tahun_sekarang
    ) {
        echo "<script>alert('Tahun terbit tidak valid!');</script>";

    } elseif (!ctype_digit($stok)) {
        echo "<script>alert('Stok harus berupa angka bulat dan tidak boleh negatif!');</script>";

    } else {

        $update = mysqli_prepare(
            $koneksi,
            "UPDATE buku SET
                judul_buku = ?,
                penulis = ?,
                penerbit = ?,
                tahun_terbit = ?,
                kategori = ?,
                stok = ?
            WHERE id_buku = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sssssii",
            $judul_buku,
            $penulis,
            $penerbit,
            $tahun_terbit,
            $kategori,
            $stok,
            $id_buku
        );

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);

            echo "<script>
                alert('Buku berhasil diperbarui!');
                window.location='index.php?page=buku';
            </script>";
            exit;

        } else {
            mysqli_stmt_close($update);

            echo "<script>
                alert('Gagal memperbarui buku!');
            </script>";
        }
    }

    // Menjaga input tetap tampil jika validasi gagal
    $data['judul_buku'] = $judul_buku;
    $data['penulis'] = $penulis;
    $data['penerbit'] = $penerbit;
    $data['tahun_terbit'] = $tahun_terbit;
    $data['kategori'] = $kategori;
    $data['stok'] = $stok;
}
?>

<section class="content">
    <div class="page-header">
        <div>
            <h1>Edit Buku</h1>
            <p>Perbarui data buku perpustakaan.</p>
        </div>
    </div>

    <div class="form-container">
        <form method="POST">

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku"
                    value="<?= htmlspecialchars($data['judul_buku']); ?>" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis"
                    value="<?= htmlspecialchars($data['penulis']); ?>" required>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit"
                    value="<?= htmlspecialchars($data['penerbit']); ?>" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit"
                    value="<?= htmlspecialchars($data['tahun_terbit']); ?>"
                    min="1000" max="<?= date('Y'); ?>" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori"
                    value="<?= htmlspecialchars($data['kategori']); ?>" required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok"
                    value="<?= htmlspecialchars($data['stok']); ?>"
                    min="0" step="1" required>
            </div>

            <button type="submit" name="update" class="btn-primary">
                Update Buku
            </button>

            <a href="index.php?page=buku" class="btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</section>
