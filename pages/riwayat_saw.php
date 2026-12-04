
<?php
require_once __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT 
        hasil_saw.id_hasil,
        hasil_saw.id_buku,
        buku.judul_buku,
        hasil_saw.nilai_preferensi,
        hasil_saw.peringkat,
        hasil_saw.tanggal_perhitungan
    FROM hasil_saw
    INNER JOIN buku 
        ON hasil_saw.id_buku = buku.id_buku
    ORDER BY hasil_saw.tanggal_perhitungan DESC,
             hasil_saw.id_hasil DESC
");

if (!$query) {
    die("Gagal mengambil riwayat: " . mysqli_error($koneksi));
}
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Riwayat Hasil SAW</h1>
            <p>Daftar hasil perhitungan SAW yang telah disimpan.</p>
        </div>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Perhitungan</th>
                    <th>Judul Buku</th>
                    <th>Nilai Preferensi</th>
                    <th>Peringkat</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($query) > 0) : ?>

                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= date(
                                    'd-m-Y H:i:s',
                                    strtotime($data['tanggal_perhitungan'])
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['judul_buku']); ?>
                            </td>

                            <td>
                                <?= number_format(
                                    $data['nilai_preferensi'],
                                    4,
                                    ',',
                                    '.'
                                ); ?>
                            </td>

                            <td>
                                <?= $data['peringkat']; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada riwayat perhitungan SAW.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</section>
