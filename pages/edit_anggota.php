
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil ID anggota dari URL
$id_anggota = $_GET['id'] ?? '';

// Validasi ID
if ($id_anggota === '' || !ctype_digit((string) $id_anggota) || (int) $id_anggota < 1) {
    echo "<script>
        alert('ID anggota tidak valid!');
        window.location='index.php?page=anggota';
    </script>";
    exit;
}

// Mengambil data anggota berdasarkan ID
$stmt = mysqli_prepare($koneksi, "SELECT * FROM anggota WHERE id_anggota = ?");
mysqli_stmt_bind_param($stmt, "i", $id_anggota);
mysqli_stmt_execute($stmt);

$query = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($query);

mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>
        alert('Data anggota tidak ditemukan!');
        window.location='index.php?page=anggota';
    </script>";
    exit;
}

// Proses update data
if (isset($_POST['update'])) {

    $nama_anggota = trim($_POST['nama_anggota'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');

    $error = '';

    // Validasi nama anggota
    if ($nama_anggota === '') {
        $error = 'Nama anggota wajib diisi!';
    }

    // Validasi nomor telepon jika diisi
    elseif ($no_telepon !== '') {
        if (!preg_match('/^\+?[0-9]+$/', $no_telepon)) {
            $error = 'Nomor telepon hanya boleh berisi angka dan tanda + di awal!';
        } else {
            $jumlah_digit = strlen(preg_replace('/\D/', '', $no_telepon));

            if ($jumlah_digit < 8 || $jumlah_digit > 15) {
                $error = 'Nomor telepon harus terdiri dari 8 sampai 15 digit!';
            }
        }
    }

    if ($error !== '') {
        echo "<script>alert('$error');</script>";

        // Mempertahankan data yang sudah diisi
        $data['nama_anggota'] = $nama_anggota;
        $data['alamat'] = $alamat;
        $data['no_telepon'] = $no_telepon;

    } else {

        // Update menggunakan prepared statement
        $stmt = mysqli_prepare($koneksi, "UPDATE anggota SET
            nama_anggota = ?,
            alamat = ?,
            no_telepon = ?
            WHERE id_anggota = ?");

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $nama_anggota,
            $alamat,
            $no_telepon,
            $id_anggota
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            echo "<script>
                alert('Data anggota berhasil diperbarui!');
                window.location='index.php?page=anggota';
            </script>";
            exit;
        } else {
            mysqli_stmt_close($stmt);

            echo "<script>
                alert('Gagal memperbarui data anggota!');
            </script>";
        }
    }
}
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Edit Anggota</h1>
            <p>Perbarui data anggota perpustakaan.</p>
        </div>
    </div>

    <div class="form-container">

        <form method="POST">

            <div class="form-group">
                <label>Nama Anggota</label>
                <input
                    type="text"
                    name="nama_anggota"
                    value="<?= htmlspecialchars($data['nama_anggota']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input
                    type="text"
                    name="alamat"
                    value="<?= htmlspecialchars($data['alamat'] ?? ''); ?>"
                >
            </div>

            <div class="form-group">
                <label>No. Telepon</label>
                <input
                    type="tel"
                    name="no_telepon"
                    value="<?= htmlspecialchars($data['no_telepon'] ?? ''); ?>"
                >
            </div>

            <button type="submit" name="update" class="btn-primary">
                Update Anggota
            </button>

            <a href="index.php?page=anggota" class="btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</section>
