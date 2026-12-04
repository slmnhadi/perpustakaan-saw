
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

// Mengambil seluruh data penilaian
$query_penilaian = mysqli_query($koneksi, "
    SELECT * FROM penilaian
");

if (!$query_penilaian) {
    die("Gagal mengambil penilaian: " . mysqli_error($koneksi));
}

$penilaian = mysqli_fetch_all($query_penilaian, MYSQLI_ASSOC);

// Membentuk matriks penilaian
$matriks = [];

foreach ($penilaian as $p) {
    $matriks[$p['id_buku']][$p['id_kriteria']] = (float) $p['nilai'];
}

// Menghitung nilai maksimum dan minimum setiap kriteria
$nilai_max = [];
$nilai_min = [];

foreach ($kriteria as $k) {
    $id_k = $k['id_kriteria'];
    $semua_nilai = [];

    foreach ($buku as $b) {
        $id_b = $b['id_buku'];

        if (isset($matriks[$id_b][$id_k])) {
            $semua_nilai[] = $matriks[$id_b][$id_k];
        }
    }

    if (count($semua_nilai) > 0) {
        $nilai_max[$id_k] = max($semua_nilai);
        $nilai_min[$id_k] = min($semua_nilai);
    }
}

// Proses normalisasi dan perhitungan SAW
$hasil = [];
$ada_data_tidak_lengkap = false;

foreach ($buku as $b) {
    $id_b = $b['id_buku'];
    $normalisasi = [];
    $total = 0;
    $lengkap = true;

    foreach ($kriteria as $k) {
        $id_k = $k['id_kriteria'];

        if (
            !isset($matriks[$id_b][$id_k]) ||
            !isset($nilai_max[$id_k]) ||
            !isset($nilai_min[$id_k])
        ) {
            $lengkap = false;
            break;
        }

        $nilai = $matriks[$id_b][$id_k];

        if ($k['atribut'] == 'Benefit') {
            $r = $nilai_max[$id_k] > 0
                ? $nilai / $nilai_max[$id_k]
                : 0;
        } else {
            if ($nilai <= 0) {
                $lengkap = false;
                break;
            }

            $r = $nilai_min[$id_k] / $nilai;
        }

        $normalisasi[$id_k] = $r;

        // Bobot disimpan dalam bentuk persentase
        $bobot = (float) $k['bobot'] / 100;

        $total += $r * $bobot;
    }

    if ($lengkap) {
        $hasil[] = [
            'id_buku' => $id_b,
            'judul_buku' => $b['judul_buku'],
            'normalisasi' => $normalisasi,
            'nilai_akhir' => $total
        ];
    } else {
        $ada_data_tidak_lengkap = true;
    }
}

// Mengurutkan hasil dari nilai tertinggi
usort($hasil, function ($a, $b) {
    return $b['nilai_akhir'] <=> $a['nilai_akhir'];
});

// Proses menyimpan hasil perhitungan SAW
if (isset($_POST['simpan_hasil']) && count($hasil) > 0) {

    mysqli_begin_transaction($koneksi);

    try {

        $stmt = mysqli_prepare($koneksi, "
            INSERT INTO hasil_saw
            (id_buku, nilai_preferensi, peringkat)
            VALUES (?, ?, ?)
        ");

        if (!$stmt) {
            throw new Exception(mysqli_error($koneksi));
        }

        foreach ($hasil as $i => $h) {

            $id_buku = (int) $h['id_buku'];
            $nilai_preferensi = (float) $h['nilai_akhir'];
            $peringkat = $i + 1;

            mysqli_stmt_bind_param(
                $stmt,
                "idi",
                $id_buku,
                $nilai_preferensi,
                $peringkat
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception(mysqli_stmt_error($stmt));
            }
        }

        mysqli_stmt_close($stmt);

        mysqli_commit($koneksi);

        echo "<script>
            alert('Hasil perhitungan SAW berhasil disimpan!');
            window.location='index.php?page=hasil_saw';
        </script>";

        exit;

    } catch (Exception $e) {

        mysqli_rollback($koneksi);

        die("Gagal menyimpan hasil SAW: " . $e->getMessage());
    }
}
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Hasil Perankingan SAW</h1>
            <p>Hasil perhitungan dan perangkingan prioritas pengadaan buku.</p>
        </div>
    </div>

    <?php if ($ada_data_tidak_lengkap) : ?>
        <div class="table-container" style="margin-bottom:20px;">
            <p style="color:#b45309;">
                Perhatian: Ada buku yang belum memiliki penilaian
                lengkap atau memiliki nilai Cost nol. Buku tersebut
                belum dimasukkan ke dalam perankingan.
            </p>
        </div>
    <?php endif; ?>

    <?php if (count($hasil) > 0) : ?>

        <div class="table-container">

            <h3>Hasil Normalisasi dan Nilai Preferensi</h3>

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

                        <th>Nilai Akhir</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($hasil as $i => $h) : ?>
                        <tr>
                            <td><?= $i + 1; ?></td>

                            <td>
                                <?= htmlspecialchars($h['judul_buku']); ?>
                            </td>

                            <?php foreach ($kriteria as $k) : ?>
                                <td>
                                    <?= number_format(
                                        $h['normalisasi'][$k['id_kriteria']],
                                        4,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>
                            <?php endforeach; ?>

                            <td>
                                <strong>
                                    <?= number_format(
                                        $h['nilai_akhir'],
                                        4,
                                        ',',
                                        '.'
                                    ); ?>
                                </strong>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>

        <br>

        <div class="table-container">

            <h3>Perankingan Prioritas Pengadaan Buku</h3>

            <table>
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Judul Buku</th>
                        <th>Nilai Preferensi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($hasil as $i => $h) : ?>
                        <tr>
                            <td><?= $i + 1; ?></td>

                            <td>
                                <?= htmlspecialchars($h['judul_buku']); ?>
                            </td>

                            <td>
                                <?= number_format(
                                    $h['nilai_akhir'],
                                    4,
                                    ',',
                                    '.'
                                ); ?>
                            </td>

                            <td>
                                <?= $i == 0
                                    ? 'Prioritas Utama'
                                    : 'Alternatif ' . ($i + 1); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>

<br>

<form method="POST">
    <button
        type="submit"
        name="simpan_hasil"
        class="btn-primary"
        onclick="return confirm('Simpan hasil perhitungan SAW ini?')">

        Simpan Hasil Perhitungan

    </button>
</form>

    <?php else : ?>

        <div class="table-container">
            <p>
                Belum ada hasil perankingan. Pastikan data buku,
                kriteria, bobot, dan penilaian sudah lengkap.
            </p>
        </div>

    <?php endif; ?>

</section>
