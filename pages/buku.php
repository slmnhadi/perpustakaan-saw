<?php
require_once __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");
?>

<section class="content">
    <div class="page-header">
        <div>
            <h1>Data Buku</h1>
            <p>Kelola koleksi buku perpustakaan.</p>
        </div>

        <a href="index.php?page=tambah_buku" class="btn-primary">+ Tambah Buku</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                while ($data = mysqli_fetch_assoc($query)) :
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['judul_buku']); ?></td>
                        <td><?= htmlspecialchars($data['penulis']); ?></td>
                        <td><?= htmlspecialchars($data['penerbit']); ?></td>
                        <td><?= htmlspecialchars($data['tahun_terbit']); ?></td>
                        <td><?= htmlspecialchars($data['kategori']); ?></td>
                        <td><?= $data['stok']; ?></td>
<td>
    <a href="index.php?page=edit_buku&id=<?= $data['id_buku']; ?>" class="btn-edit">Edit</a>
    <a href="index.php?page=hapus_buku&id=<?= $data['id_buku']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>