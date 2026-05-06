<?php
session_start();
include __DIR__ . '/../koneksi.php';

$totalPengaduan = 0;
$totalMenunggu = 0;
$totalProses = 0;
$totalSelesai = 0;

$queryTotal = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM input_aspirasi");
if ($queryTotal) {
    $rowTotal = mysqli_fetch_assoc($queryTotal);
    $totalPengaduan = (int) $rowTotal['total'];
}

$queryStatus = mysqli_query($koneksi, "SELECT status, COUNT(*) AS total FROM aspirasi GROUP BY status");
if ($queryStatus) {
    while ($rowStatus = mysqli_fetch_assoc($queryStatus)) {
        if ($rowStatus['status'] === 'Menunggu') {
            $totalMenunggu = (int) $rowStatus['total'];
        } elseif ($rowStatus['status'] === 'Proses') {
            $totalProses = (int) $rowStatus['total'];
        } elseif ($rowStatus['status'] === 'Selesai') {
            $totalSelesai = (int) $rowStatus['total'];
        }
    }
}

$pengaduanTerbaru = mysqli_query($koneksi, "SELECT input_aspirasi.id_pelaporan, input_aspirasi.nis, input_aspirasi.lokasi, input_aspirasi.ket, input_aspirasi.tgl_input, kategori.ket_kategori, aspirasi.status, siswa.kelas FROM input_aspirasi JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan JOIN siswa ON siswa.nis = input_aspirasi.nis ORDER BY input_aspirasi.id_pelaporan DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | Pengaduan Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1f6f5c;
            --primary-dark: #124734;
            --accent: #f0b429;
            --soft: #eef7f3;
            --text: #1f2937;
            --muted: #6b7280;
            --danger: #dc3545;
            --info: #2563eb;
            --success: #198754;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(240, 180, 41, 0.16), transparent 28%),
                linear-gradient(180deg, #f6fbf8 0%, #edf5f1 100%);
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            box-shadow: 0 10px 30px rgba(18, 71, 52, 0.18);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.82) !important;
            font-weight: 500;
            border-radius: 999px;
            padding: 0.6rem 1rem !important;
            transition: all 0.25s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff !important;
            background: rgba(255, 255, 255, 0.14);
        }

        .hero {
            padding: 52px 0 24px;
        }

        .hero-card {
            background: linear-gradient(135deg, rgba(31, 111, 92, 0.96), rgba(18, 71, 52, 0.98));
            color: #fff;
            border-radius: 28px;
            padding: 38px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 20px 45px rgba(18, 71, 52, 0.18);
        }

        .hero-card::before,
        .hero-card::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .hero-card::before {
            width: 220px;
            height: 220px;
            top: -90px;
            right: -50px;
        }

        .hero-card::after {
            width: 140px;
            height: 140px;
            bottom: -50px;
            left: 45%;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            font-size: 0.92rem;
            margin-bottom: 18px;
        }

        .hero-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .hero-desc {
            max-width: 670px;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.8;
            position: relative;
            z-index: 1;
        }

        .hero-actions {
            position: relative;
            z-index: 1;
        }

        .btn-main,
        .btn-outline-soft {
            border-radius: 999px;
            padding: 0.85rem 1.35rem;
            font-weight: 600;
        }

        .btn-main {
            background: var(--accent);
            color: #1f2937;
            border: none;
        }

        .btn-main:hover {
            background: #ffc94d;
            color: #111827;
        }

        .btn-outline-soft {
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
        }

        .btn-outline-soft:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
        }

        .stats-card,
        .feature-card,
        .table-card,
        .info-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 24px;
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.06);
            backdrop-filter: blur(8px);
        }

        .stats-card {
            padding: 24px;
            height: 100%;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .stats-card:hover,
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 22px 38px rgba(15, 23, 42, 0.1);
        }

        .stats-icon {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 18px;
        }

        .icon-total {
            background: rgba(31, 111, 92, 0.14);
            color: var(--primary);
        }

        .icon-wait {
            background: rgba(240, 180, 41, 0.18);
            color: #8a5b00;
        }

        .icon-process {
            background: rgba(37, 99, 235, 0.14);
            color: var(--info);
        }

        .icon-done {
            background: rgba(25, 135, 84, 0.14);
            color: var(--success);
        }

        .stats-title {
            font-size: 0.95rem;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .stats-value {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 8px;
        }

        .stats-note {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .section-space {
            padding-bottom: 28px;
        }

        .feature-card,
        .info-card {
            padding: 28px;
            height: 100%;
        }

        .feature-icon {
            width: 62px;
            height: 62px;
            border-radius: 20px;
            background: linear-gradient(135deg, #dbf5e8, #f7f3d8);
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 18px;
        }

        .feature-card h4,
        .table-title,
        .info-card h4 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .feature-card p,
        .info-card p,
        .table-subtitle {
            color: var(--muted);
            line-height: 1.7;
        }

        .table-card {
            padding: 28px;
        }

        .custom-table {
            margin-bottom: 0;
        }

        .custom-table thead th {
            color: var(--muted);
            font-size: 0.86rem;
            border-bottom-width: 1px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .custom-table tbody td {
            vertical-align: middle;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .badge-status {
            padding: 0.55rem 0.85rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-menunggu {
            background: #fff4cf;
            color: #946200;
        }

        .badge-proses {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .empty-state {
            padding: 32px 18px;
            text-align: center;
            color: var(--muted);
        }

        .mini-list {
            list-style: none;
            padding: 0;
            margin: 18px 0 0;
        }

        .mini-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
            color: var(--muted);
        }

        .mini-list i {
            color: var(--primary);
            margin-top: 4px;
        }

        @media (max-width: 991.98px) {
            .hero-card,
            .table-card,
            .feature-card,
            .info-card,
            .stats-card {
                border-radius: 20px;
            }

            .hero-card {
                padding: 28px;
            }
        }

        @media (max-width: 767.98px) {
            .hero {
                padding-top: 28px;
            }

            .hero-actions .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            .table-responsive {
                border-radius: 16px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-school me-2"></i>
                <span>Dashboard Siswa</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSiswa" aria-controls="navbarSiswa" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSiswa">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-house me-1"></i>Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="form-aspirasi.php"><i class="fas fa-pen-to-square me-1"></i>Buat Pengaduan</a></li>
                    <li class="nav-item"><a class="nav-link" href="data-pengaduan.php"><i class="fas fa-table-list me-1"></i>Data Pengaduan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        <section class="hero">
            <div class="hero-card">
                <div class="hero-badge">
                    <i class="fas fa-bullhorn"></i>
                    <span>Layanan aspirasi siswa aktif</span>
                </div>
                <h1 class="hero-title">Laporkan sarana sekolah dengan cepat, jelas, dan terpantau.</h1>
                <p class="hero-desc">
                    Halaman ini menghubungkan proses pengiriman aspirasi, pemantauan status laporan, dan detail tindak lanjut dalam satu dashboard siswa yang ringkas.
                </p>
                <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                    <a href="form-aspirasi.php" class="btn btn-main">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Pengaduan
                    </a>
                    <a href="data-pengaduan.php" class="btn btn-outline-soft">
                        <i class="fas fa-eye me-2"></i>Lihat Riwayat Pengaduan
                    </a>
                </div>
            </div>
        </section>

        <section class="section-space">
            <div class="row g-4">
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="stats-card">
                        <div class="stats-icon icon-total"><i class="fas fa-file-lines"></i></div>
                        <div class="stats-title">Total pengaduan</div>
                        <div class="stats-value"><?php echo $totalPengaduan; ?></div>
                        <div class="stats-note">Jumlah seluruh laporan yang sudah masuk.</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="stats-card">
                        <div class="stats-icon icon-wait"><i class="fas fa-hourglass-half"></i></div>
                        <div class="stats-title">Menunggu</div>
                        <div class="stats-value"><?php echo $totalMenunggu; ?></div>
                        <div class="stats-note">Laporan yang belum diproses admin.</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="stats-card">
                        <div class="stats-icon icon-process"><i class="fas fa-spinner"></i></div>
                        <div class="stats-title">Proses</div>
                        <div class="stats-value"><?php echo $totalProses; ?></div>
                        <div class="stats-note">Laporan yang sedang ditindaklanjuti.</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="stats-card">
                        <div class="stats-icon icon-done"><i class="fas fa-circle-check"></i></div>
                        <div class="stats-title">Selesai</div>
                        <div class="stats-value"><?php echo $totalSelesai; ?></div>
                        <div class="stats-note">Laporan yang sudah mendapatkan penyelesaian.</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-pen-ruler"></i></div>
                        <h4>Buat laporan baru</h4>
                        <p>Gunakan formulir siswa untuk mengirim pengaduan sarana lengkap dengan kategori, lokasi, dan keterangan yang jelas.</p>
                        <a href="form-aspirasi.php" class="btn btn-success rounded-pill px-4 mt-2">
                            Buka Form Aspirasi
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                        <h4>Pantau status laporan</h4>
                        <p>Semua laporan yang telah dikirim dapat dipantau melalui halaman data pengaduan berikut perubahan statusnya.</p>
                        <a href="data-pengaduan.php" class="btn btn-outline-success rounded-pill px-4 mt-2">
                            Lihat Data Pengaduan
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="info-card">
                        <h4>Alur penggunaan</h4>
                        <p>Dashboard ini dirancang agar siswa langsung tahu halaman mana yang perlu dibuka untuk setiap kebutuhan.</p>
                        <ul class="mini-list">
                            <li><i class="fas fa-check-circle"></i><span>Isi laporan di `form-aspirasi.php` dengan data yang akurat.</span></li>
                            <li><i class="fas fa-check-circle"></i><span>Cek daftar laporan di `data-pengaduan.php` untuk melihat progres.</span></li>
                            <li><i class="fas fa-check-circle"></i><span>Buka `detail.php?id=...` untuk melihat feedback admin secara rinci.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space pb-5">
            <div class="table-card">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                    <div>
                        <h3 class="table-title mb-1">Pengaduan terbaru</h3>
                        <p class="table-subtitle mb-0">Ringkasan 5 laporan terakhir untuk memudahkan pemantauan dari dashboard utama.</p>
                    </div>
                    <a href="data-pengaduan.php" class="btn btn-outline-success rounded-pill px-4">Lihat Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="table custom-table align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Kelas</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($pengaduanTerbaru && mysqli_num_rows($pengaduanTerbaru) > 0) { ?>
                                <?php $no = 1; ?>
                                <?php while ($item = mysqli_fetch_assoc($pengaduanTerbaru)) { ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($item['nis']); ?></td>
                                        <td><?php echo htmlspecialchars($item['kelas']); ?></td>
                                        <td><?php echo htmlspecialchars($item['ket_kategori']); ?></td>
                                        <td><?php echo htmlspecialchars($item['lokasi']); ?></td>
                                        <td>
                                            <?php
                                            $statusClass = 'badge-menunggu';
                                            if ($item['status'] === 'Proses') {
                                                $statusClass = 'badge-proses';
                                            } elseif ($item['status'] === 'Selesai') {
                                                $statusClass = 'badge-selesai';
                                            }
                                            ?>
                                            <span class="badge-status <?php echo $statusClass; ?>">
                                                <?php echo htmlspecialchars($item['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="detail.php?id=<?php echo $item['id_pelaporan']; ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                            Belum ada data pengaduan yang tampil pada dashboard siswa.
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
