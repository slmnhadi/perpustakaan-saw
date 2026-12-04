<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil seluruh data kriteria
$query = mysqli_query($koneksi, "
    SELECT * FROM kriteria
    ORDER BY id_kriteria ASC
");

if (!$query) {
    die("Gagal mengambil data kriteria: " . mysqli_error($koneksi));
}
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Data Kriteria SAW</h1>
            <p>Kelola kriteria dan bobot penilaian metode SAW.</p>
        </div>

        <a href="index.php?page=tambah_kriteria" class="btn-primary">
            + Tambah Kriteria
        </a>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kriteria</th>
                    <th>Bobot</th>
                    <th>Atribut</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                $total_bobot = 0;

                if (mysqli_num_rows($query) > 0) :
                    while ($data = mysqli_fetch_assoc($query)) :
                        $total_bobot += $data['bobot'];
                ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($data['nama_kriteria']); ?>
                        </td>

                        <td>
                            <?= number_format($data['bobot'], 2); ?>%
                        </td>

                        <td>
                            <?= htmlspecialchars($data['atribut']); ?>
                        </td>

                        <td>
                            <a
                                href="index.php?page=edit_kriteria&id=<?= $data['id_kriteria']; ?>"
                                class="btn-edit">
                                Edit
                            </a>

                            <a
                                href="index.php?page=hapus_kriteria&id=<?= $data['id_kriteria']; ?>"
                                class="btn-delete"
                                onclick="return confirm('Yakin ingin menghapus kriteria ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>

                <?php
                    endwhile;
                else :
                ?>

                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada data kriteria.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="2">Total Bobot</th>
                    <th><?= number_format($total_bobot, 2); ?>%</th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>

        </table>

    </div>

</section>