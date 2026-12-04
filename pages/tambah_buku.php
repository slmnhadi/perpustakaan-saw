
<?php
require_once __DIR__ . '/../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $judul_buku   = trim($_POST['judul_buku'] ?? '');
    $penulis      = trim($_POST['penulis'] ?? '');
    $penerbit     = trim($_POST['penerbit'] ?? '');
    $tahun_terbit = trim($_POST['tahun_terbit'] ?? '');
    $kategori     = trim($_POST['kategori'] ?? '');
    $stok         = trim($_POST['stok'] ?? '');

    $tahun_sekarang = (int) date('Y');

    // Validasi input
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

    } elseif (
        !ctype_digit($stok)
    ) {
        echo "<script>alert('Stok harus berupa angka bulat dan tidak boleh negatif!');</script>";

    } else {

        // Simpan menggunakan prepared statement
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO buku
            (judul_buku, penulis, penerbit, tahun_terbit, kategori, stok)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $judul_buku,
            $penulis,
            $penerbit,
            $tahun_terbit,
            $kategori,
            $stok
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                alert('Buku berhasil ditambahkan!');
                window.location='index.php?page=buku';
            </script>";
        } else {
            echo "<script>
                alert('Gagal menambahkan buku!');
            </script>";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<section class="content">
    <div class="page-header">
        <div>
            <h1>Tambah Buku</h1>
            <p>Tambahkan buku baru ke koleksi perpustakaan.</p>
        </div>
    </div>

    <div class="form-container">
        <form action="" method="POST">

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" required>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input
                    type="number"
                    name="tahun_terbit"
                    min="1000"
                    max="<?= date('Y'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" min="0" step="1" required>
            </div>

            <button type="submit" name="simpan" class="btn-primary">
                Simpan Buku
            </button>

            <a href="index.php?page=buku" class="btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</section>
