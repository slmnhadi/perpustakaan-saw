<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil data buku
$query_buku = mysqli_query($koneksi, "
    SELECT * FROM buku
    ORDER BY id_buku ASC
");

// Mengambil data kriteria
$query_kriteria = mysqli_query($koneksi, "
    SELECT * FROM kriteria
    ORDER BY id_kriteria ASC
");

if (!$query_buku || !$query_kriteria) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}

$buku = mysqli_fetch_all($query_buku, MYSQLI_ASSOC);
$kriteria = mysqli_fetch_all($query_kriteria, MYSQLI_ASSOC);
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Penilaian SAW</h1>
            <p>Masukkan nilai setiap buku berdasarkan kriteria penilaian.</p>
        </div>
    </div>

    <div class="table-container">

        <form method="POST">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>

                        <?php foreach ($kriteria as $k) : ?>
                            <th>
                                <?= htmlspecialchars($k['nama_kriteria']); ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($buku) > 0) : ?>

                        <?php foreach ($buku as $i => $b) : ?>

                            <tr>
                                <td><?= $i + 1; ?></td>

                                <td>
                                    <?= htmlspecialchars($b['judul_buku']); ?>
                                </td>

                                <?php foreach ($kriteria as $k) :

                                    $id_buku = $b['id_buku'];
                                    $id_kriteria = $k['id_kriteria'];

                                    $cek = mysqli_query($koneksi, "
                                        SELECT nilai FROM penilaian
                                        WHERE id_buku = '$id_buku'
                                        AND id_kriteria = '$id_kriteria'
                                    ");

                                    $data_nilai = mysqli_fetch_assoc($cek);
                                ?>

                                    <td>
                                        <input
                                            type="number"
                                            name="nilai[<?= $id_buku; ?>][<?= $id_kriteria; ?>]"
                                            value="<?= $data_nilai['nilai'] ?? ''; ?>"
                                            min="0"
                                            step="0.01"
                                            required
                                            style="width:90px;"
                                        >
                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="<?= count($kriteria) + 2; ?>"
                                style="text-align:center;">
                                Belum ada data buku.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

            <?php if (count($buku) > 0 && count($kriteria) > 0) : ?>
                <br>

                <button type="submit" name="simpan" class="btn-primary">
                    Simpan Penilaian
                </button>
            <?php endif; ?>

        </form>

    </div>

</section>

<?php

// Proses menyimpan penilaian
if (isset($_POST['simpan'])) {

    mysqli_begin_transaction($koneksi);

    try {

        foreach ($_POST['nilai'] as $id_buku => $nilai_kriteria) {

            foreach ($nilai_kriteria as $id_kriteria => $nilai) {

                $id_buku = (int) $id_buku;
                $id_kriteria = (int) $id_kriteria;
                $nilai = (float) $nilai;

                $cek = mysqli_query($koneksi, "
                    SELECT id_penilaian FROM penilaian
                    WHERE id_buku = $id_buku
                    AND id_kriteria = $id_kriteria
                ");

                if (mysqli_num_rows($cek) > 0) {

                    mysqli_query($koneksi, "
                        UPDATE penilaian
                        SET nilai = $nilai
                        WHERE id_buku = $id_buku
                        AND id_kriteria = $id_kriteria
                    ");

                } else {

                    mysqli_query($koneksi, "
                        INSERT INTO penilaian
                        (id_buku, id_kriteria, nilai)
                        VALUES
                        ($id_buku, $id_kriteria, $nilai)
                    ");
                }

            }
        }

        mysqli_commit($koneksi);

        echo "<script>
            alert('Penilaian berhasil disimpan!');
            window.location='index.php?page=penilaian';
        </script>";

    } catch (Exception $e) {

        mysqli_rollback($koneksi);

        echo "<script>
            alert('Gagal menyimpan penilaian!');
        </script>";

    }
}
?>