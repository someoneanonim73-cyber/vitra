<?php
include 'auth.php';
include __DIR__ . '/../koneksi.php';

function status($status)
{
    if ($status == "Menunggu") {
        return "<span class='badge bg-warning text-dark'><i class='bi bi-clock'></i> Menunggu</span>";
    } elseif ($status == "Proses") {
        return "<span class='badge bg-info'><i class='bi bi-gear-fill'></i> Proses</span>";
    } else {
        return "<span class='badge bg-success'><i class='bi bi-check-circle-fill'></i> Selesai</span>";
    }
}

/* FILTER LOGIC */
$where = "WHERE 1=1";
if (!empty($_GET['tanggal'])) {
    $tanggal = $_GET['tanggal'];
    $where .= " AND DATE(input_aspirasi.tgl_input)='$tanggal'";
}
if (!empty($_GET['bulan'])) {
    $bulan = $_GET['bulan'];
    $where .= " AND MONTH(input_aspirasi.tgl_input)='$bulan'";
}
if (!empty($_GET['nis'])) {
    $nis = $_GET['nis'];
    $where .= " AND input_aspirasi.nis='$nis'";
}
if (!empty($_GET['kategori'])) {
    $kategori = $_GET['kategori'];
    $where .= " AND input_aspirasi.id_kategori='$kategori'";
}
if (!empty($_GET['status'])) {
    $statusFilter = $_GET['status'];
    $where .= " AND aspirasi.status='$statusFilter'";
}
?>

<style>
    .filter-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background: #fff;
        margin-bottom: 2rem;
    }

    /* Card Item Style */
    .pengaduan-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        background: #fff;
        border-left: 5px solid #6366f1;
        /* Accent color */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    .pengaduan-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .info-label {
        font-size: 0.75rem;
        color: #94a3b8;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .info-value {
        font-weight: 600;
        color: #1e293b;
    }

    .description-box {
        background: #f8fafc;
        padding: 12px;
        border-radius: 8px;
        margin-top: 10px;
        font-style: italic;
        color: #475569;
    }

    .badge-kategori {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .modal-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
    }
</style>

<div class="container-fluid py-4">
    <div class="card filter-card">
        <div class="card-body p-4">
            <h5 class="mb-4 fw-bold text-primary"><i class="bi bi-filter-left"></i> Filter Pengaduan</h5>
            <form method="GET" action="dashboard.php" class="row g-3">
                <input type="hidden" name="page" value="pengaduan">

                <div class="col-md-2">
                    <label class="form-label small fw-bold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= $_GET['tanggal'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold">Bulan</label>
                    <select name="bulan" class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>
                        <?php
                        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        foreach ($months as $num => $name): ?>
                            <option value="<?= $num ?>" <?= ($_GET['bulan'] ?? '') == $num ? 'selected' : '' ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <?php
                        $kategori_q = mysqli_query($koneksi, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($kategori_q)) {
                            $sel = ($_GET['kategori'] ?? '') == $k['id_kategori'] ? 'selected' : '';
                            echo "<option value='{$k['id_kategori']}' $sel>{$k['ket_kategori']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" <?= ($_GET['status'] ?? '') == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="Proses" <?= ($_GET['status'] ?? '') == 'Proses' ? 'selected' : '' ?>>Proses</option>
                        <option value="Selesai" <?= ($_GET['status'] ?? '') == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-4"><i class="bi bi-search"></i> Cari</button>
                    <a href="dashboard.php?page=pengaduan" class="btn btn-light btn-sm px-4 border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <?php
        $sql = "SELECT input_aspirasi.*, kategori.ket_kategori, aspirasi.status, siswa.kelas, siswa.nama
                FROM input_aspirasi
                JOIN kategori ON input_aspirasi.id_kategori=kategori.id_kategori
                JOIN aspirasi ON aspirasi.id_pelaporan=input_aspirasi.id_pelaporan
                JOIN siswa ON siswa.nis=input_aspirasi.nis
                $where
                ORDER BY input_aspirasi.id_pelaporan DESC";

        $data = mysqli_query($koneksi, $sql);

        if (mysqli_num_rows($data) > 0):
            while ($d = mysqli_fetch_assoc($data)):
                $disabled = ($d['status'] == "Selesai") ? 'disabled' : '';
        ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card pengaduan-card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge-kategori"><?= $d['ket_kategori'] ?></span>
                                    <div class="small text-muted mt-1"><i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($d['tgl_input'])) ?></div>
                                </div>
                                <?= status($d['status']) ?>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Pelapor</div>
                                <div class="info-value"><?= htmlspecialchars($d['nama']) ?></div>
                                <div class="small text-muted"><?= $d['kelas'] ?> • NIS: <?= $d['nis'] ?></div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Laporan</div>
                                <div class="description-box">
                                    "<?= nl2br(htmlspecialchars($d['ket'])) ?>"
                                </div>
                            </div>

                            <hr class="my-3 opacity-25">

                            <div class="d-grid">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm rounded-pill <?= $disabled ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTanggapi"
                                    data-bs-id="<?= $d['id_pelaporan'] ?>"
                                    data-bs-tanggal="<?= date('d-m-Y', strtotime($d['tgl_input'])) ?>"
                                    data-bs-nama="<?= htmlspecialchars($d['nama'], ENT_QUOTES) ?>"
                                    data-bs-nis="<?= htmlspecialchars($d['nis'], ENT_QUOTES) ?>"
                                    data-bs-kelas="<?= htmlspecialchars($d['kelas'], ENT_QUOTES) ?>"
                                    data-bs-kategori="<?= htmlspecialchars($d['ket_kategori'], ENT_QUOTES) ?>"
                                    data-bs-lokasi="<?= htmlspecialchars($d['lokasi'], ENT_QUOTES) ?>"
                                    data-bs-keterangan="<?= htmlspecialchars($d['ket'], ENT_QUOTES) ?>"
                                    data-bs-status="<?= htmlspecialchars($d['status'], ENT_QUOTES) ?>">
                                    <i class="bi bi-chat-dots"></i> Tanggapi Laporan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            endwhile;
        else:
            ?>
            <div class="col-12 text-center py-5">
                <img src="https://illustrations.popsy.co/gray/no-messages-found.svg" alt="Empty" style="width: 150px;">
                <p class="text-muted mt-3">Tidak ada data pengaduan ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="modalTanggapi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="proses_tanggapi.php">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Detail & Tanggapi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="modal_id">

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase">Informasi Siswa</label>
                            <div class="modal-info-box shadow-sm">
                                <div class="fw-bold" id="modal_nama"></div>
                                <div class="small text-muted"><span id="modal_kelas"></span> • <span id="modal_nis"></span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase">Kategori & Tanggal</label>
                            <div class="modal-info-box shadow-sm">
                                <div class="fw-bold" id="modal_kategori"></div>
                                <div class="small text-muted">Input pada: <span id="modal_tanggal"></span></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted text-uppercase">Isi Laporan</label>
                            <div class="modal-info-box shadow-sm bg-light" id="modal_info_ket"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggapan Admin</label>
                        <textarea name="tanggapan" class="form-control" rows="3" placeholder="Tulis instruksi atau jawaban..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Update Status</label>
                        <select name="status" class="form-select" id="modal_status" required>
                            <option value="Menunggu">Menunggu</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalTanggapi = document.getElementById('modalTanggapi');
        if (!modalTanggapi) return;

        modalTanggapi.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var setText = (id, val) => {
                let el = document.getElementById(id);
                if (el) el.innerText = val || '-';
            };

            document.getElementById('modal_id').value = button.getAttribute('data-bs-id');
            setText('modal_tanggal', button.getAttribute('data-bs-tanggal'));
            setText('modal_nama', button.getAttribute('data-bs-nama'));
            setText('modal_nis', button.getAttribute('data-bs-nis'));
            setText('modal_kelas', button.getAttribute('data-bs-kelas'));
            setText('modal_kategori', button.getAttribute('data-bs-kategori'));
            setText('modal_info_ket', button.getAttribute('data-bs-keterangan'));

            var status = button.getAttribute('data-bs-status');
            document.getElementById('modal_status').value = status;
        });
    });
</script>