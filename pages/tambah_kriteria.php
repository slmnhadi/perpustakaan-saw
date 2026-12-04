
<?php
require_once __DIR__ . '/../config/koneksi.php';

$error = '';
$nama_kriteria = '';
$bobot = '';
$atribut = '';

// Proses menyimpan data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_kriteria = trim($_POST['nama_kriteria'] ?? '');
    $bobot = $_POST['bobot'] ?? '';
    $atribut = $_POST['atribut'] ?? '';

    if ($nama_kriteria == '' || $bobot == '' || $atribut == '') {
        $error = 'Semua data wajib diisi!';
    } elseif (!is_numeric($bobot) || $bobot <= 0 || $bobot > 100) {
        $error = 'Bobot harus berupa angka lebih dari 0 dan maksimal 100!';
    } elseif (!in_array($atribut, ['Benefit', 'Cost'])) {
        $error = 'Atribut tidak valid!';
    } else {

        // Menghitung total bobot kriteria saat ini
        $query_total = mysqli_query(
            $koneksi,
            "SELECT COALESCE(SUM(bobot), 0) AS total FROM kriteria"
        );

        $data_total = mysqli_fetch_assoc($query_total);
        $total_bobot = (float) $data_total['total'];

        if (($total_bobot + (float) $bobot) > 100.00001) {
            $sisa = max(0, 100 - $total_bobot);
            $error = 'Bobot melebihi 100%! Sisa bobot yang tersedia adalah ' .
                     number_format($sisa, 2) . '%.';
        } else {

            // Menyimpan data kriteria
            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO kriteria (nama_kriteria, bobot, atribut)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sds",
                $nama_kriteria,
                $bobot,
                $atribut
            );

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>
                    alert('Kriteria berhasil ditambahkan!');
                    window.location='index.php?page=kriteria';
                </script>";
                exit;
            } else {
                $error = 'Gagal menyimpan data kriteria: ' .
                         mysqli_error($koneksi);
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Tambah Kriteria SAW</h1>
            <p>Masukkan data kriteria dan bobot penilaian.</p>
        </div>
    </div>

    <div class="table-container">

        <?php if ($error != '') : ?>
            <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:20px;">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=tambah_kriteria">

            <div class="form-group">
                <label>Nama Kriteria</label>
                <input
                    type="text"
                    name="nama_kriteria"
                    placeholder="Contoh: Tingkat Permintaan Buku"
                    value="<?= htmlspecialchars($nama_kriteria); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Bobot (%)</label>
                <input
                    type="number"
                    name="bobot"
                    placeholder="Contoh: 15"
                    min="0.01"
                    max="100"
                    step="0.01"
                    value="<?= htmlspecialchars($bobot); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Atribut Kriteria</label>
                <select name="atribut" required>
                    <option value="">-- Pilih Atribut --</option>
                    <option value="Benefit" <?= $atribut == 'Benefit' ? 'selected' : ''; ?>>
                        Benefit
                    </option>
                    <option value="Cost" <?= $atribut == 'Cost' ? 'selected' : ''; ?>>
                        Cost
                    </option>
                </select>
            </div>

            <div style="margin-top:20px;">
                <button type="submit" class="btn-primary">
                    Simpan Kriteria
                </button>

                <a href="index.php?page=kriteria" class="btn-delete">
                    Batal
                </a>
            </div>

        </form>

    </div>

</section>
