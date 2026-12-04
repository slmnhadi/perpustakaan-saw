
<?php
require_once __DIR__ . '/../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $nama_anggota = trim($_POST['nama_anggota'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');

    // Validasi nama
    if ($nama_anggota === '') {
        echo "<script>alert('Nama anggota wajib diisi!');</script>";

    // Validasi nomor telepon jika diisi
    } elseif (
        $no_telepon !== '' &&
        (
            !preg_match('/^\+?[0-9]+$/', $no_telepon) ||
            strlen(preg_replace('/\D/', '', $no_telepon)) < 8 ||
            strlen(preg_replace('/\D/', '', $no_telepon)) > 15
        )
    ) {
        echo "<script>alert('Nomor telepon tidak valid! Gunakan 8 sampai 15 digit angka.');</script>";

    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO anggota (nama_anggota, alamat, no_telepon)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nama_anggota,
            $alamat,
            $no_telepon
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            echo "<script>
                alert('Anggota berhasil ditambahkan!');
                window.location='index.php?page=anggota';
            </script>";
            exit;

        } else {
            mysqli_stmt_close($stmt);

            echo "<script>
                alert('Gagal menambahkan anggota!');
            </script>";
        }
    }
}
?>

<section class="content">

    <div class="page-header">
        <div>
            <h1>Tambah Anggota</h1>
            <p>Tambahkan anggota baru ke perpustakaan.</p>
        </div>
    </div>

    <div class="form-container">

        <form method="POST">

            <div class="form-group">
                <label>Nama Anggota</label>
                <input
                    type="text"
                    name="nama_anggota"
                    placeholder="Masukkan nama anggota"
                    required
                >
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input
                    type="text"
                    name="alamat"
                    placeholder="Masukkan alamat anggota"
                >
            </div>

            <div class="form-group">
                <label>No. Telepon</label>
                <input
                    type="tel"
                    name="no_telepon"
                    placeholder="Masukkan nomor telepon"
                >
            </div>

            <button type="submit" name="simpan" class="btn-primary">
                Simpan Anggota
            </button>

            <a href="index.php?page=anggota" class="btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</section>
