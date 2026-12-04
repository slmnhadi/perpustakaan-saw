<?php
require_once __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT 
        hasil_saw.tanggal_perhitungan,
        buku.judul_buku,
        hasil_saw.nilai_preferensi,
        hasil_saw.peringkat
    FROM hasil_saw
    JOIN buku ON hasil_saw.id_buku = buku.id_buku
    ORDER BY hasil_saw.tanggal_perhitungan DESC,
             hasil_saw.peringkat ASC
");

if (!$query) {
    die("Gagal mengambil laporan: " . mysqli_error($koneksi));
}
?>

<style>
@media print {
    body * {
        visibility: hidden !important;
    }

    .content,
    .content * {
        visibility: visible !important;
    }

    .content {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .page-header button {
        display: none !important;
    }

    .table-container {
        box-shadow: none !important;
        border: none !important;
        break-inside: avoid !important;
    }

    @page {
        size: A4 landscape;
        margin: 10mm;
    }
}
</style>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Laporan Hasil SAW</h1>
            <p>Laporan prioritas pengadaan buku berdasarkan metode SAW.</p>
        </div>

        <button onclick="window.print()" class="btn-primary">
            Cetak Laporan
        </button>
    </div>

    <div class="table-container">

    <div class="print-header">
        <h2>PERPUSTAKAAN</h2>
        <h3>LAPORAN PERANKINGAN PRIORITAS PENGADAAN BUKU</h3>
        <p>Metode Simple Additive Weighting (SAW)</p>
        <p>Tanggal Cetak: <?= date('d-m-Y'); ?></p>
        <hr>
    </div>

    <h3 class="report-title">
        Laporan Perankingan Prioritas Pengadaan Buku
    </h3>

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
                <?php
                $no = 1;

                if (mysqli_num_rows($query) > 0) :
                    while ($data = mysqli_fetch_assoc($query)) :
                ?>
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

                        <td><?= $data['peringkat']; ?></td>
                    </tr>

                <?php
                    endwhile;
                else :
                ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada data laporan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</section>