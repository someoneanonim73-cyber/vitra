<?php
include 'auth.php';
include __DIR__ . '/../koneksi.php';
?>

<h4 class="text-center mt-2 mb-4">
    <i class="fa fa-tags"></i> Tambah Kategori Pengaduan
</h4>

<form method="POST">

    <div class="mb-3">
        <label class="form-label fw-bold text-muted">Kategori Pengaduan</label>
        <input type="text" name="ket_kategori" class="form-control" required>
    </div>

    <button type="submit" name="tombol" class="btn btn-success w-100">
        <i class="fa fa-save"></i> SIMPAN
    </button>

    <div style="margin-top:10px;">
        <a href="dashboard.php?page=kategori" class="btn btn-secondary w-100">
            <i class="fa fa-arrow-left"></i> KEMBALI
        </a>
    </div>

</form>

<?php

if (isset($_POST['tombol'])) {

    $ket = $_POST['ket_kategori'];

    $query = mysqli_query($koneksi, "INSERT INTO kategori (ket_kategori) VALUES ('$ket')");

    if ($query) {

        echo "<script>
        alert('Data Berhasil Disimpan');
        window.location='dashboard.php?page=kategori';
        </script>";
    } else {

        echo "<script>
        alert('Data Gagal Disimpan');
        </script>";
    }
}

?>
