<?php
include 'auth.php';
include __DIR__ . '/../koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';
$pilih = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
$kategori = mysqli_fetch_array($pilih);

if (!$kategori) {
    echo "<script>
    alert('Data kategori tidak ditemukan');
    window.location='?page=kategori';
    </script>";
    exit;
}
?>

<style>
    .card-edit-kategori {
        max-width: 620px;
        margin: 0 auto;
        background: linear-gradient(180deg, #ffffff 0%, #f7fbf8 100%);
        border-radius: 22px;
        padding: 28px;
        box-shadow: 0 14px 35px rgba(30, 81, 40, 0.08);
        border: 1px solid rgba(30, 81, 40, 0.08);
    }

    .kategori-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 18px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #1e5128, #4e944f);
        color: #fff;
        font-size: 1.8rem;
        box-shadow: 0 12px 24px rgba(30, 81, 40, 0.18);
    }

    .subtitle-edit {
        text-align: center;
        color: #6b7b6d;
        margin-bottom: 24px;
    }

    .action-stack {
        display: grid;
        gap: 10px;
        margin-top: 18px;
    }

    .btn-delete-kategori {
        background: #dc3545;
        color: #fff;
        border: none;
    }

    .btn-delete-kategori:hover {
        background: #bb2d3b;
        color: #fff;
    }
</style>

<div class="card-edit-kategori">
    <div class="kategori-icon">
        <i class="fa fa-tags"></i>
    </div>

    <h4 class="text-center mb-2">Edit Kategori Pengaduan</h4>
    <p class="subtitle-edit">Ubah nama kategori atau hapus kategori langsung dari halaman ini.</p>

    <form method="post">
        <div class="mb-3">
            <label class="form-label fw-bold text-muted">Kategori Pengaduan</label>

            <input
                value="<?= htmlspecialchars($kategori['ket_kategori']) ?>"
                type="text"
                name="ket_kategori"
                class="form-control"
                required>

        </div>

        <div class="action-stack">
            <button name="tombol" type="submit" class="btn btn-success w-100">
                <i class="fa fa-save"></i> SIMPAN
            </button>

            <a
                href="?page=hapus-kategori&id=<?= $kategori['id_kategori'] ?>"
                class="btn btn-delete-kategori w-100"
                onclick="return confirm('Yakin hapus kategori <?= htmlspecialchars(addslashes($kategori['ket_kategori'])) ?>?')">
                <i class="fa fa-trash"></i> HAPUS KATEGORI
            </a>

            <a href="dashboard.php?page=kategori" class="btn btn-secondary w-100">
                <i class="fa fa-arrow-left"></i> KEMBALI
            </a>
        </div>
    </form>
</div>

<?php
if (isset($_POST['tombol'])) {

    $ket = $_POST['ket_kategori'];

    $data = mysqli_query($koneksi, "UPDATE kategori SET ket_kategori='$ket' WHERE id_kategori='$id'");

    if ($data) {
        echo "<script>
alert('✅ Data Sukses Di Update');
window.location='?page=kategori';
</script>";
    } else {
        echo "<script>
alert('❌ Data Gagal Di Update');
window.location='?page=kategori';
</script>";
    }
}
?>
