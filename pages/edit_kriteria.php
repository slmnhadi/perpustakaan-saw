
<?php
require_once __DIR__ . '/../config/koneksi.php';

$error = '';
$id_kriteria = $_GET['id'] ?? '';

$nama_kriteria = '';
$bobot = '';
$atribut = '';

// Validasi ID kriteria
if ($id_kriteria == '' || !ctype_digit($id_kriteria)) {
    echo "<script>
        alert('ID kriteria tidak valid!');
        window.location='index.php?page=kriteria';
    </script>";
    exit;
}

// Mengambil data kriteria berdasarkan ID
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM kriteria WHERE id_kriteria = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_kriteria);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>
        alert('Data kriteria tidak ditemukan!');
        window.location='index.php?page=kriteria';
    </script>";
    exit;
}

// Mengisi data awal
$nama_kriteria = $data['nama_kriteria'];
$bobot = $data['bobot'];
$atribut = $data['atribut'];

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_kriteria = trim($_POST['nama_kriteria'] ?? '');
    $bobot = $_POST['bobot'] ?? '';
    $atribut = $_POST['atribut'] ?? '';

    if ($nama_kriteria == '' || $bobot === '' || $atribut == '') {
        $error = 'Semua data wajib diisi!';
    } elseif (!is_numeric($bobot) || $bobot <= 0 || $bobot > 100) {
        $error = 'Bobot harus lebih dari 0 dan maksimal 100!';
    } elseif (!in_array($atribut, ['Benefit', 'Cost'])) {
        $error = 'Atribut tidak valid!';
    } else {

        // Menghitung total bobot selain kriteria yang sedang diedit
        $stmt_total = mysqli_prepare(
            $koneksi,
            "SELECT COALESCE(SUM(bobot), 0) AS total
             FROM kriteria
             WHERE id_kriteria != ?"
        );

        mysqli_stmt_bind_param($stmt_total, "i", $id_kriteria);
        mysqli_stmt_execute($stmt_total);

        $result_total = mysqli_stmt_get_result($stmt_total);
        $data_total = mysqli_fetch_assoc($result_total);

        mysqli_stmt_close($stmt_total);

        $total_bobot_lain = (float) $data_total['total'];

        if (($total_bobot_lain + (float) $bobot) > 100.00001) {

            $sisa = max(0, 100 - $total_bobot_lain);

            $error = 'Bobot melebihi 100%! Bobot maksimal yang tersedia adalah ' .
                     number_format($sisa, 2) . '%.';

        } else {

            // Menyimpan perubahan kriteria
            $stmt_update = mysqli_prepare(
                $koneksi,
                "UPDATE kriteria
                 SET nama_kriteria = ?, bobot = ?, atribut = ?
                 WHERE id_kriteria = ?"
            );

            mysqli_stmt_bind_param(
                $stmt_update,
                "sdsi",
                $nama_kriteria,
                $bobot,
                $atribut,
                $id_kriteria
            );

            if (mysqli_stmt_execute($stmt_update)) {

                mysqli_stmt_close($stmt_update);

                echo "<script>
                    alert('Data kriteria berhasil diperbarui!');
                    window.location='index.php?page=kriteria';
                </script>";
                exit;

            } else {

                $error = 'Gagal memperbarui data: ' .
                         mysqli_error($koneksi);

                mysqli_stmt_close($stmt_update);
            }
        }
    }
}
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Edit Kriteria SAW</h1>
            <p>Perbarui data kriteria dan bobot penilaian.</p>
        </div>
    </div>

    <div class="table-container">

        <?php if ($error != '') : ?>
            <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:20px;">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="index.php?page=edit_kriteria&id=<?= (int) $id_kriteria; ?>">

            <div class="form-group">
                <label>Nama Kriteria</label>

                <input
                    type="text"
                    name="nama_kriteria"
                    value="<?= htmlspecialchars($nama_kriteria); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Bobot (%)</label>

                <input
                    type="number"
                    name="bobot"
                    min="0.01"
                    max="100"
                    step="0.01"
                    value="<?= htmlspecialchars((string) $bobot); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Atribut Kriteria</label>

                <select name="atribut" required>
                    <option value="">-- Pilih Atribut --</option>

                    <option value="Benefit"
                        <?= $atribut == 'Benefit' ? 'selected' : ''; ?>>
                        Benefit
                    </option>

                    <option value="Cost"
                        <?= $atribut == 'Cost' ? 'selected' : ''; ?>>
                        Cost
                    </option>
                </select>
            </div>

            <div style="margin-top:20px;">

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=kriteria" class="btn-delete">
                    Batal
                </a>

            </div>

        </form>

    </div>

</section>
