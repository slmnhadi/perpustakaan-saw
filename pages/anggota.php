
<?php
require_once __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_anggota DESC");
?>

<section class="content">
    <div class="page-header">
        <div>
            <h1>Data Anggota</h1>
            <p>Kelola data anggota perpustakaan.</p>
        </div>

        <a href="index.php?page=tambah_anggota" class="btn-primary">
            + Tambah Anggota
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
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
                        <td><?= htmlspecialchars($data['nama_anggota']); ?></td>
                        <td><?= htmlspecialchars($data['alamat'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($data['no_telepon'] ?? ''); ?></td>
                        <td>
                            <a href="index.php?page=edit_anggota&id=<?= $data['id_anggota']; ?>"
                               class="btn-edit">Edit</a>

                            <a href="index.php?page=hapus_anggota&id=<?= $data['id_anggota']; ?>"
                               class="btn-delete"
                               onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if (mysqli_num_rows($query) == 0) : ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada data anggota.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
