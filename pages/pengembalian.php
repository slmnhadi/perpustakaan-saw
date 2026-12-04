
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Proses pengembalian buku
if (isset($_POST['kembalikan'])) {
    $id_peminjaman = (int) $_POST['id_peminjaman'];

    mysqli_begin_transaction($koneksi);

    try {
        // Ambil data peminjaman dan kunci baris
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_buku, jumlah, status
             FROM peminjaman
             WHERE id_peminjaman = ?
             FOR UPDATE"
        );

        mysqli_stmt_bind_param($stmt, "i", $id_peminjaman);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($hasil);

        if (!$data) {
            throw new Exception('Data peminjaman tidak ditemukan!');
        }

        if ($data['status'] !== 'Dipinjam') {
            throw new Exception('Buku ini sudah dikembalikan!');
        }

        // Ubah status peminjaman
        $update_status = mysqli_prepare(
            $koneksi,
            "UPDATE peminjaman
             SET status = 'Dikembalikan'
             WHERE id_peminjaman = ?"
        );

        mysqli_stmt_bind_param($update_status, "i", $id_peminjaman);

        if (!mysqli_stmt_execute($update_status)) {
            throw new Exception('Gagal memperbarui status peminjaman!');
        }

        // Kembalikan stok buku
        $update_stok = mysqli_prepare(
            $koneksi,
            "UPDATE buku
             SET stok = stok + ?
             WHERE id_buku = ?"
        );

        mysqli_stmt_bind_param(
            $update_stok,
            "ii",
            $data['jumlah'],
            $data['id_buku']
        );

        if (!mysqli_stmt_execute($update_stok)) {
            throw new Exception('Gagal mengembalikan stok buku!');
        }

        if (mysqli_stmt_affected_rows($update_stok) === 0) {
            throw new Exception('Data buku tidak ditemukan!');
        }

        mysqli_commit($koneksi);

        echo "<script>
            alert('Buku berhasil dikembalikan!');
            window.location='index.php?page=pengembalian';
        </script>";
        exit;

    } catch (Exception $e) {
        mysqli_rollback($koneksi);

        echo "<script>
            alert(" . json_encode($e->getMessage()) . ");
            window.location='index.php?page=pengembalian';
        </script>";
        exit;
    }
}

// Ambil daftar peminjaman
$query = mysqli_query($koneksi, "
    SELECT
        p.id_peminjaman,
        a.nama_anggota,
        b.judul_buku,
        p.jumlah,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.status
    FROM peminjaman p
    JOIN anggota a ON p.id_anggota = a.id_anggota
    JOIN buku b ON p.id_buku = b.id_buku
    ORDER BY p.id_peminjaman DESC
");
?>

<section class="content">
    <div class="page-header">
        <div>
            <h1>Data Pengembalian</h1>
            <p>Kelola transaksi pengembalian buku perpustakaan.</p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($query && mysqli_num_rows($query) > 0) : ?>
                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($data['nama_anggota']); ?></td>
                            <td><?= htmlspecialchars($data['judul_buku']); ?></td>
                            <td><?= (int) $data['jumlah']; ?></td>
                            <td><?= htmlspecialchars($data['tanggal_pinjam']); ?></td>
                            <td><?= htmlspecialchars($data['tanggal_kembali']); ?></td>
                            <td><?= htmlspecialchars($data['status']); ?></td>
                            <td>
                                <?php if ($data['status'] == 'Dipinjam') : ?>
                                    <form method="POST"
                                          onsubmit="return confirm('Yakin buku ini sudah dikembalikan?')">
                                        <input type="hidden"
                                               name="id_peminjaman"
                                               value="<?= $data['id_peminjaman']; ?>">

                                        <button type="submit"
                                                name="kembalikan"
                                                class="btn-primary">
                                            Kembalikan
                                        </button>
                                    </form>
                                <?php else : ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else : ?>
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
