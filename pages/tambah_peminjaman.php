
<?php
require_once __DIR__ . '/../config/koneksi.php';

$error = '';

if (isset($_POST['simpan'])) {
    $id_anggota = (int) $_POST['id_anggota'];
    $id_buku = (int) $_POST['id_buku'];
    $jumlah = (int) $_POST['jumlah'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    if (
        $id_anggota <= 0 ||
        $id_buku <= 0 ||
        $jumlah <= 0 ||
        empty($tanggal_pinjam) ||
        empty($tanggal_kembali)
    ) {
        $error = 'Semua data wajib diisi dengan benar!';
    } elseif ($tanggal_kembali < $tanggal_pinjam) {
        $error = 'Tanggal kembali tidak boleh sebelum tanggal pinjam!';
    } else {
        mysqli_begin_transaction($koneksi);

        try {
            // Periksa anggota
            $cek_anggota = mysqli_prepare(
                $koneksi,
                "SELECT id_anggota FROM anggota WHERE id_anggota = ?"
            );
            mysqli_stmt_bind_param($cek_anggota, "i", $id_anggota);
            mysqli_stmt_execute($cek_anggota);
            $hasil_anggota = mysqli_stmt_get_result($cek_anggota);

            if (mysqli_num_rows($hasil_anggota) === 0) {
                throw new Exception('Anggota tidak ditemukan!');
            }

            // Periksa stok buku
            $cek_buku = mysqli_prepare(
                $koneksi,
                "SELECT stok FROM buku WHERE id_buku = ? FOR UPDATE"
            );
            mysqli_stmt_bind_param($cek_buku, "i", $id_buku);
            mysqli_stmt_execute($cek_buku);
            $hasil_buku = mysqli_stmt_get_result($cek_buku);
            $data_buku = mysqli_fetch_assoc($hasil_buku);

            if (!$data_buku) {
                throw new Exception('Buku tidak ditemukan!');
            }

            if ($data_buku['stok'] < $jumlah) {
                throw new Exception('Stok buku tidak mencukupi!');
            }

            // Simpan transaksi peminjaman
            $simpan = mysqli_prepare(
                $koneksi,
                "INSERT INTO peminjaman
                (id_anggota, id_buku, jumlah, tanggal_pinjam, tanggal_kembali, status)
                VALUES (?, ?, ?, ?, ?, 'Dipinjam')"
            );

            mysqli_stmt_bind_param(
                $simpan,
                "iiiss",
                $id_anggota,
                $id_buku,
                $jumlah,
                $tanggal_pinjam,
                $tanggal_kembali
            );

            if (!mysqli_stmt_execute($simpan)) {
                throw new Exception('Gagal menyimpan peminjaman!');
            }

            // Kurangi stok buku
            $update_stok = mysqli_prepare(
                $koneksi,
                "UPDATE buku SET stok = stok - ? WHERE id_buku = ?"
            );

            mysqli_stmt_bind_param(
                $update_stok,
                "ii",
                $jumlah,
                $id_buku
            );

            if (!mysqli_stmt_execute($update_stok)) {
                throw new Exception('Gagal memperbarui stok buku!');
            }

            mysqli_commit($koneksi);

            echo "<script>
                alert('Peminjaman berhasil disimpan!');
                window.location='index.php?page=peminjaman';
            </script>";
            exit;

        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $error = $e->getMessage();
        }
    }
}

// Ambil data anggota
$query_anggota = mysqli_query(
    $koneksi,
    "SELECT * FROM anggota ORDER BY nama_anggota ASC"
);

// Ambil data buku yang stoknya tersedia
$query_buku = mysqli_query(
    $koneksi,
    "SELECT * FROM buku WHERE stok > 0 ORDER BY judul_buku ASC"
);
?>

<section class="content">
    <div class="page-header">
        <div>
            <h1>Tambah Peminjaman</h1>
            <p>Masukkan data transaksi peminjaman buku.</p>
        </div>
    </div>

    <div class="form-container">

        <?php if ($error != '') : ?>
            <p style="color:red; margin-bottom:15px;">
                <?= htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Nama Anggota</label>
                <select name="id_anggota" required>
                    <option value="">-- Pilih Anggota --</option>

                    <?php while ($anggota = mysqli_fetch_assoc($query_anggota)) : ?>
                        <option value="<?= $anggota['id_anggota']; ?>">
                            <?= htmlspecialchars($anggota['nama_anggota']); ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Judul Buku</label>
                <select name="id_buku" required>
                    <option value="">-- Pilih Buku --</option>

                    <?php while ($buku = mysqli_fetch_assoc($query_buku)) : ?>
                        <option value="<?= $buku['id_buku']; ?>">
                            <?= htmlspecialchars($buku['judul_buku']); ?>
                            (Stok: <?= $buku['stok']; ?>)
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Jumlah Buku</label>
                <input type="number" name="jumlah" min="1" required>
            </div>

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" required>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" required>
            </div>

            <button type="submit" name="simpan" class="btn-primary">
                Simpan Peminjaman
            </button>

            <a href="index.php?page=peminjaman" class="btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</section>
