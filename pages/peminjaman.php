
<?php
require_once __DIR__ . '/../config/koneksi.php';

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
            <h1>Data Peminjaman</h1>
            <p>Kelola transaksi peminjaman buku perpustakaan.</p>
        </div>

        <a href="index.php?page=tambah_peminjaman" class="btn-primary">
            + Tambah Peminjaman
        </a>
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
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
