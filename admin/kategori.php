<?php
include 'auth.php';
include __DIR__ . '/../koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");
$totalKategori = 0;

if ($data) {
    $totalKategori = mysqli_num_rows($data);
}
?>

<style>
:root {
    --forest-900: #16331f;
    --forest-800: #1e5128;
    --forest-600: #3c7a48;
    --forest-400: #78b36c;
    --mint-50: #f6fbf6;
    --mint-100: #eaf6ec;
    --mint-200: #d8efdc;
    --gold-100: #fff4d7;
    --gold-500: #e8b03d;
    --text-900: #223127;
    --text-600: #68796c;
    --line-soft: rgba(30, 81, 40, 0.09);
}

.kategori-shell {
    display: grid;
    gap: 24px;
}

.kategori-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, var(--forest-900) 0%, var(--forest-800) 50%, #66a55e 100%);
    border-radius: 28px;
    padding: 30px;
    color: #fff;
    box-shadow: 0 24px 50px rgba(22, 51, 31, 0.2);
}

.kategori-hero::before,
.kategori-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.kategori-hero::before {
    width: 220px;
    height: 220px;
    top: -90px;
    right: -70px;
    background: rgba(255, 255, 255, 0.08);
}

.kategori-hero::after {
    width: 170px;
    height: 170px;
    left: 35%;
    bottom: -70px;
    background: rgba(232, 176, 61, 0.18);
}

.kategori-hero-grid {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(260px, 0.8fr);
    gap: 20px;
    align-items: center;
}

.hero-chip {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    font-size: 0.88rem;
    font-weight: 600;
    margin-bottom: 16px;
}

.hero-title {
    font-size: clamp(1.8rem, 3vw, 2.6rem);
    line-height: 1.15;
    font-weight: 700;
    margin-bottom: 12px;
}

.hero-desc {
    max-width: 660px;
    color: rgba(255, 255, 255, 0.82);
    line-height: 1.8;
    margin-bottom: 22px;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.btn-add,
.btn-soft {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border-radius: 999px;
    padding: 12px 20px;
    text-decoration: none;
    font-weight: 600;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.btn-add {
    background: linear-gradient(135deg, #fff4d6 0%, #ffd57a 100%);
    color: #6b4900;
    box-shadow: 0 14px 28px rgba(232, 176, 61, 0.22);
}

.btn-soft {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.16);
}

.btn-add:hover,
.btn-soft:hover,
.btn-edit:hover {
    transform: translateY(-2px);
}

.hero-metric {
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.1));
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 24px;
    padding: 24px;
    backdrop-filter: blur(10px);
}

.metric-icon {
    width: 68px;
    height: 68px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.14);
    font-size: 1.65rem;
    margin-bottom: 16px;
}

.metric-label {
    color: rgba(255, 255, 255, 0.76);
    font-size: 0.9rem;
    margin-bottom: 6px;
}

.metric-value {
    font-size: 2.4rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 8px;
}

.metric-note {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    line-height: 1.7;
}

.kategori-panel {
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, var(--mint-50) 100%);
    border-radius: 26px;
    padding: 28px;
    box-shadow: 0 18px 40px rgba(22, 51, 31, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.75);
}

.panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 22px;
}

.panel-title-wrap h3 {
    margin: 0 0 6px;
    color: var(--forest-900);
    font-size: 1.35rem;
    font-weight: 700;
}

.panel-title-wrap p {
    margin: 0;
    color: var(--text-600);
}

.panel-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 999px;
    background: var(--mint-100);
    color: var(--forest-800);
    font-weight: 600;
}

.table-wrap {
    overflow-x: auto;
}

.table-kategori {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px;
}

.table-kategori thead th {
    color: var(--text-600);
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    padding: 0 14px 6px;
    border: none;
}

.table-kategori tbody tr {
    background: #fff;
    box-shadow: 0 12px 24px rgba(30, 81, 40, 0.06);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}

.table-kategori tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 28px rgba(30, 81, 40, 0.1);
}

.table-kategori td {
    padding: 18px 14px;
    text-align: center;
    vertical-align: middle;
    border-top: 1px solid var(--line-soft);
    border-bottom: 1px solid var(--line-soft);
}

.table-kategori td:first-child {
    border-left: 1px solid var(--line-soft);
    border-radius: 18px 0 0 18px;
    width: 80px;
}

.table-kategori td:last-child {
    border-right: 1px solid var(--line-soft);
    border-radius: 0 18px 18px 0;
}

.number-pill {
    width: 40px;
    height: 40px;
    margin: 0 auto;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--forest-800), var(--forest-400));
    color: #fff;
    font-weight: 700;
}

.kategori-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 18px;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--mint-100), var(--mint-200));
    color: var(--forest-800);
    font-size: 0.95rem;
    font-weight: 600;
}

.kategori-badge i {
    color: var(--gold-500);
}

.btn-edit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 16px;
    border: none;
    border-radius: 999px;
    background: linear-gradient(135deg, #ffe69a, #f5b942);
    color: #523400;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(245, 185, 66, 0.22);
    cursor: pointer;
}

.empty-state {
    text-align: center;
    padding: 30px 20px 8px;
    color: var(--text-600);
}

.empty-state i {
    font-size: 2rem;
    color: var(--forest-600);
    margin-bottom: 14px;
}

@media (max-width: 991px) {
    .kategori-hero-grid,
    .panel-head {
        grid-template-columns: 1fr;
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 767px) {
    .kategori-hero,
    .kategori-panel {
        padding: 22px;
        border-radius: 22px;
    }

    .hero-actions {
        flex-direction: column;
    }

    .btn-add,
    .btn-soft,
    .btn-edit {
        width: 100%;
    }

    .table-kategori {
        min-width: 620px;
    }
}

</style>


<div class="kategori-shell">
    <section class="kategori-hero">
        <div class="kategori-hero-grid">
            <div>
                <div class="hero-chip">
                    <i class="fas fa-tags"></i>
                    Pengelolaan kategori pengaduan
                </div>
                <h2 class="hero-title">Atur kategori agar setiap laporan lebih rapi dan mudah diproses.</h2>
                <p class="hero-desc">
                    Kategori yang tersusun dengan baik membantu admin membaca pola aduan, memilah prioritas,
                    dan menjaga data tetap konsisten di seluruh sistem.
                </p>
                <div class="hero-actions">
                    <a href="?page=tambah-kategori" class="btn-add">
                        <i class="fas fa-plus-circle"></i> Tambah Kategori
                    </a>
                    <a href="?page=pengaduan" class="btn-soft">
                        <i class="fas fa-clipboard-list"></i> Lihat Pengaduan
                    </a>
                </div>
            </div>

            <div class="hero-metric">
                <div class="metric-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="metric-label">Total kategori aktif</div>
                <div class="metric-value"><?= number_format($totalKategori) ?></div>
                <div class="metric-note">Semua kategori yang tersedia untuk membantu pengelompokan laporan siswa.</div>
            </div>
        </div>
    </section>

    <section class="kategori-panel">
        <div class="panel-head">
            <div class="panel-title-wrap">
                <h3>Daftar kategori</h3>
                <p>Kelola nama kategori dan masuk ke halaman edit untuk pembaruan atau penghapusan.</p>
            </div>
            <div class="panel-badge">
                <i class="fas fa-swatchbook"></i>
                <?= number_format($totalKategori) ?> kategori
            </div>
        </div>

        <div class="table-wrap">
            <table class="table-kategori">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Kategori</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php if ($data && mysqli_num_rows($data) > 0): ?>
                        <?php while ($kategori = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td>
                                    <span class="number-pill"><?= $no++ ?></span>
                                </td>
                                <td>
                                    <span class="kategori-badge">
                                        <i class="fas fa-bookmark"></i>
                                        <?= htmlspecialchars($kategori['ket_kategori']) ?>
                                    </span>
                                </td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="window.location.href='?page=edit-kategori&id=<?= $kategori['id_kategori'] ?>'">
                                        <i class="fas fa-pen"></i>
                                        Edit Kategori
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <i class="fas fa-folder-open"></i>
                                    <div>Belum ada kategori yang dibuat.</div>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
