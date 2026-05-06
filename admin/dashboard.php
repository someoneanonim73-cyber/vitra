<?php
include 'auth.php';
include __DIR__ . '/../koneksi.php';

function dashboardCount($koneksi, $query)
{
    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        return 0;
    }

    $row = mysqli_fetch_row($result);
    return isset($row[0]) ? (int) $row[0] : 0;
}

$totalPengaduan = dashboardCount($koneksi, "SELECT COUNT(*) FROM input_aspirasi");
$totalKategori = dashboardCount($koneksi, "SELECT COUNT(*) FROM kategori");
$totalMenunggu = dashboardCount($koneksi, "SELECT COUNT(*) FROM aspirasi WHERE status='Menunggu'");
$totalProses = dashboardCount($koneksi, "SELECT COUNT(*) FROM aspirasi WHERE status='Proses'");
$totalSelesai = dashboardCount($koneksi, "SELECT COUNT(*) FROM aspirasi WHERE status='Selesai'");
$totalSiswa = dashboardCount($koneksi, "SELECT COUNT(*) FROM siswa");

$safePages = [
    'kategori',
    'pengaduan',
    'tambah-kategori',
    'edit-kategori',
    'hapus-kategori'
];

$page = isset($_GET['page']) ? trim($_GET['page']) : '';
$isValidPage = $page !== '' && in_array($page, $safePages, true) && file_exists(__DIR__ . '/' . $page . '.php');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Panel Admin | Pengaduan Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --forest-900: #16331f;
            --forest-800: #1e5128;
            --forest-700: #2f6b3b;
            --forest-500: #4e944f;
            --mint-200: #dff3e4;
            --mint-100: #eef8ef;
            --sand-100: #f8f3e8;
            --gold-500: #f2b84b;
            --sky-100: #eaf4ff;
            --text-900: #223127;
            --text-600: #607363;
            --white: #ffffff;
            --shadow-soft: 0 24px 60px rgba(22, 51, 31, 0.12);
            --shadow-card: 0 16px 35px rgba(28, 70, 39, 0.10);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --radius-md: 18px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background:
                radial-gradient(circle at top left, rgba(242, 184, 75, 0.18), transparent 28%),
                radial-gradient(circle at top right, rgba(78, 148, 79, 0.14), transparent 30%),
                linear-gradient(180deg, #edf6ef 0%, #f7fbf8 45%, #eef4ef 100%);
            font-family: 'Poppins', sans-serif;
            color: var(--text-900);
            min-height: 100vh;
            position: relative;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            z-index: -1;
            border-radius: 50%;
            filter: blur(10px);
            opacity: 0.7;
        }

        body::before {
            width: 280px;
            height: 280px;
            background: rgba(78, 148, 79, 0.12);
            top: 90px;
            left: -80px;
        }

        body::after {
            width: 360px;
            height: 360px;
            background: rgba(242, 184, 75, 0.12);
            right: -120px;
            bottom: 60px;
        }

        .navbar {
            background: linear-gradient(135deg, rgba(22, 51, 31, 0.96) 0%, rgba(30, 81, 40, 0.94) 50%, rgba(78, 148, 79, 0.90) 100%);
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.14);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .nav-link {
            font-weight: 500;
            padding: 0.6rem 1.2rem !important;
            margin: 0 5px;
            border-radius: 999px;
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff !important;
            transform: translateY(-2px);
        }

        .nav-link.active {
            background: white !important;
            color: var(--forest-800) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .dashboard-container {
            margin-top: 34px;
        }

        .dashboard-box {
            background: rgba(255, 255, 255, 0.82);
            border-radius: var(--radius-xl);
            padding: 34px;
            box-shadow: var(--shadow-soft);
            border: 1px solid rgba(255, 255, 255, 0.72);
            min-height: 60vh;
            animation: slideUp 0.65s ease-out;
            backdrop-filter: blur(18px);
            overflow: visible;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatGlow {
            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .dashboard-shell {
            display: grid;
            gap: 28px;
        }

        .hero-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--forest-900) 0%, var(--forest-800) 48%, #6aad63 100%);
            border-radius: var(--radius-xl);
            padding: 34px;
            color: var(--white);
            box-shadow: 0 25px 55px rgba(22, 51, 31, 0.22);
        }

        .hero-panel::before,
        .hero-panel::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-panel::before {
            width: 220px;
            height: 220px;
            top: -80px;
            right: -50px;
            background: rgba(255, 255, 255, 0.09);
        }

        .hero-panel::after {
            width: 160px;
            height: 160px;
            bottom: -55px;
            left: 36%;
            background: rgba(242, 184, 75, 0.18);
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(280px, 0.95fr);
            gap: 24px;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            font-size: 0.92rem;
            font-weight: 500;
            margin-bottom: 18px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .hero-title {
            font-size: clamp(2rem, 4vw, 3.1rem);
            line-height: 1.15;
            font-weight: 700;
            margin-bottom: 14px;
            max-width: 680px;
        }

        .hero-desc {
            font-size: 1.02rem;
            line-height: 1.8;
            max-width: 680px;
            color: rgba(255, 255, 255, 0.82);
            margin-bottom: 26px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn-hero-primary,
        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 999px;
            padding: 13px 22px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .btn-hero-primary {
            background: linear-gradient(135deg, #fff4d6 0%, #ffd57a 100%);
            color: #604300;
            box-shadow: 0 12px 30px rgba(242, 184, 75, 0.28);
        }

        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .btn-hero-primary:hover,
        .btn-hero-secondary:hover {
            transform: translateY(-2px);
        }

        .hero-aside {
            position: relative;
            display: grid;
            gap: 16px;
        }

        .hero-orbit {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.10));
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 26px;
            padding: 24px;
            backdrop-filter: blur(8px);
            animation: floatGlow 4.8s ease-in-out infinite;
        }

        .orbit-icon {
            width: 72px;
            height: 72px;
            border-radius: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            font-size: 1.8rem;
            margin-bottom: 16px;
        }

        .orbit-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .orbit-value {
            font-size: 2.4rem;
            line-height: 1;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .orbit-note {
            color: rgba(255, 255, 255, 0.76);
            font-size: 0.92rem;
        }

        .mini-progress {
            display: grid;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 22px;
            padding: 18px 20px;
        }

        .mini-progress-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.92rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 22px;
            box-shadow: var(--shadow-card);
            border: 1px solid rgba(27, 68, 38, 0.06);
        }

        .stat-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, rgba(78, 148, 79, 0.12), transparent 55%);
            pointer-events: none;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 16px;
        }

        .stat-card.warning .stat-icon {
            background: #fff3d8;
            color: #bf7b00;
        }

        .stat-card.info .stat-icon {
            background: #e5f4ff;
            color: #0b74b5;
        }

        .stat-card.success .stat-icon {
            background: #e3f6e4;
            color: #237a32;
        }

        .stat-card.neutral .stat-icon {
            background: #f3efe4;
            color: #6d5532;
        }

        .stat-label {
            color: var(--text-600);
            font-size: 0.92rem;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .stat-note {
            font-size: 0.9rem;
            color: #7a8b7d;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(280px, 0.75fr);
            gap: 20px;
        }

        .info-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 26px;
            box-shadow: var(--shadow-card);
            border: 1px solid rgba(27, 68, 38, 0.06);
            height: 100%;
        }

        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--mint-100);
            color: var(--forest-800);
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--forest-900);
        }

        .section-desc {
            color: var(--text-600);
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .flow-list {
            display: grid;
            gap: 14px;
        }

        .flow-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 18px;
            background: linear-gradient(180deg, #fbfdfb 0%, #f2f8f3 100%);
            border: 1px solid rgba(78, 148, 79, 0.10);
        }

        .flow-number {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--forest-800), var(--forest-500));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.92rem;
        }

        .flow-title {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .flow-text {
            color: var(--text-600);
            font-size: 0.92rem;
            line-height: 1.65;
        }

        .pulse-card {
            background: linear-gradient(180deg, #fffdf7 0%, #fff6e3 100%);
            border-radius: var(--radius-lg);
            border: 1px solid rgba(242, 184, 75, 0.18);
            padding: 24px;
            box-shadow: var(--shadow-card);
        }

        .pulse-list {
            display: grid;
            gap: 14px;
            margin-top: 18px;
        }

        .pulse-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.82);
            border-radius: 16px;
        }

        .pulse-label {
            font-weight: 600;
            color: #594726;
        }

        .pulse-sub {
            color: #8a7858;
            font-size: 0.88rem;
        }

        .pulse-value {
            min-width: 48px;
            text-align: center;
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 700;
            background: #fff;
            color: #8a5c00;
        }

        .content-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid rgba(30, 81, 40, 0.08);
        }

        .content-title {
            margin: 0;
            color: var(--forest-800);
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .breadcrumb-shell {
            background: var(--mint-100);
            padding: 8px 14px;
            border-radius: 999px;
        }

        .logout-btn {
            background: rgba(220, 53, 69, 0.1) !important;
            color: #dc3545 !important;
        }

        .logout-btn:hover {
            background: #dc3545 !important;
            color: #fff !important;
        }

        .content-frame {
            animation: slideUp 0.5s ease-out;
        }

        @media (max-width: 991px) {
            .nav-link {
                margin: 5px 0;
            }

            .dashboard-box,
            .hero-panel {
                padding: 24px;
            }

            .hero-grid,
            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 767px) {
            .dashboard-container {
                margin-top: 20px;
            }

            .dashboard-box {
                padding: 18px;
                border-radius: 22px;
            }

            .hero-title {
                font-size: 1.8rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                flex-direction: column;
            }

            .btn-hero-primary,
            .btn-hero-secondary {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <span class="brand-mark me-3"><i class="fas fa-school-flag"></i></span>
                <span>Admin Panel</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php $curr_page = $page; ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $curr_page == '' ? 'active' : '' ?>" href="dashboard.php">
                            <i class="fas fa-th-large me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $curr_page == 'kategori' ? 'active' : '' ?>" href="?page=kategori">
                            <i class="fas fa-tags me-1"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $curr_page == 'pengaduan' ? 'active' : '' ?>" href="?page=pengaduan">
                            <i class="fas fa-clipboard-list me-1"></i> Pengaduan
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link logout-btn" href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                            <i class="fas fa-power-off"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container pb-5">
        <div class="dashboard-box">
            <?php
            if ($isValidPage) {
                $pageTitle = ucwords(str_replace('-', ' ', $page));

                echo "<div class='content-frame'>";
                echo "<div class='content-header'>";
                echo "<h4 class='content-title'><i class='fas fa-chevron-right me-2 small'></i> $pageTitle</h4>";
                echo "<nav aria-label='breadcrumb' class='breadcrumb-shell'><ol class='breadcrumb m-0'><li class='breadcrumb-item small'>Admin</li><li class='breadcrumb-item active small'>$pageTitle</li></ol></nav>";
                echo "</div>";

                include __DIR__ . '/' . $page . '.php';
                echo "</div>";
            } else {
                $progressTotal = $totalMenunggu + $totalProses + $totalSelesai;
                $selesaiPersen = $progressTotal > 0 ? round(($totalSelesai / $progressTotal) * 100) : 0;
                $prosesPersen = $progressTotal > 0 ? round(($totalProses / $progressTotal) * 100) : 0;

                echo '
                <div class="dashboard-shell">
                    <section class="hero-panel">
                        <div class="hero-grid">
                            <div>
                                <div class="hero-badge">
                                    <i class="fas fa-sparkles"></i>
                                    Pusat kendali pengaduan sekolah
                                </div>
                                <h1 class="hero-title">Dashboard admin yang lebih hidup, fokus, dan enak dipantau.</h1>
                                <p class="hero-desc">
                                    Pantau laporan masuk, cek progres penanganan, dan kelola kategori dalam satu tampilan yang lebih segar.
                                    Semua alur utama dibuat cepat dijangkau agar pekerjaan admin terasa lebih ringan.
                                </p>
                                <div class="hero-actions">
                                    <a href="?page=pengaduan" class="btn-hero-primary">
                                        <i class="fas fa-clipboard-list"></i> Tinjau Pengaduan
                                    </a>
                                    <a href="?page=kategori" class="btn-hero-secondary">
                                        <i class="fas fa-tags"></i> Atur Kategori
                                    </a>
                                </div>
                            </div>
                            <div class="hero-aside">
                                <div class="hero-orbit">
                                    <div class="orbit-icon"><i class="fas fa-user-shield"></i></div>
                                    <div class="orbit-title">Total pengaduan tercatat</div>
                                    <div class="orbit-value">' . number_format($totalPengaduan) . '</div>
                                    <div class="orbit-note">Ringkasan langsung dari seluruh aspirasi yang masuk ke sistem.</div>
                                </div>
                                <div class="mini-progress">
                                    <div class="mini-progress-item"><span>Selesai ditangani</span><strong>' . $selesaiPersen . '%</strong></div>
                                    <div class="mini-progress-item"><span>Sedang diproses</span><strong>' . $prosesPersen . '%</strong></div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="stats-grid">
                        <article class="stat-card warning">
                            <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
                            <div class="stat-label">Menunggu</div>
                            <div class="stat-value">' . number_format($totalMenunggu) . '</div>
                            <div class="stat-note">Laporan yang perlu segera ditindaklanjuti.</div>
                        </article>

                        <article class="stat-card info">
                            <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                            <div class="stat-label">Dalam proses</div>
                            <div class="stat-value">' . number_format($totalProses) . '</div>
                            <div class="stat-note">Pengaduan yang sedang dikerjakan tim admin.</div>
                        </article>

                        <article class="stat-card success">
                            <div class="stat-icon"><i class="fas fa-circle-check"></i></div>
                            <div class="stat-label">Selesai</div>
                            <div class="stat-value">' . number_format($totalSelesai) . '</div>
                            <div class="stat-note">Kasus yang sudah mendapatkan penyelesaian.</div>
                        </article>

                        <article class="stat-card neutral">
                            <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
                            <div class="stat-label">Kategori aktif</div>
                            <div class="stat-value">' . number_format($totalKategori) . '</div>
                            <div class="stat-note">Kelompok aduan yang siap digunakan.</div>
                        </article>
                    </section>

                    <section class="content-grid">
                        <article class="info-card">
                            <div class="section-kicker"><i class="fas fa-route"></i> Alur kerja harian</div>
                            <h2 class="section-title">Prioritas admin dalam satu pandangan</h2>
                            <p class="section-desc">
                                Tampilan ini membantu admin menjaga ritme kerja: mulai dari memeriksa laporan baru,
                                memproses tindak lanjut, sampai memastikan semua aduan benar-benar selesai.
                            </p>

                            <div class="flow-list">
                                <div class="flow-item">
                                    <div class="flow-number">1</div>
                                    <div>
                                        <div class="flow-title">Cek laporan baru</div>
                                        <div class="flow-text">Fokus utama ada pada status menunggu agar tidak ada aduan yang terlewat.</div>
                                    </div>
                                </div>
                                <div class="flow-item">
                                    <div class="flow-number">2</div>
                                    <div>
                                        <div class="flow-title">Pastikan proses berjalan</div>
                                        <div class="flow-text">Lanjutkan pengaduan yang sudah ditangani sebagian sampai statusnya jelas.</div>
                                    </div>
                                </div>
                                <div class="flow-item">
                                    <div class="flow-number">3</div>
                                    <div>
                                        <div class="flow-title">Rapikan kategori</div>
                                        <div class="flow-text">Kategori yang rapi membantu klasifikasi laporan jadi lebih cepat dan konsisten.</div>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <aside class="pulse-card">
                            <div class="section-kicker"><i class="fas fa-bolt"></i> Snapshot sistem</div>
                            <h2 class="section-title">Sorotan aktivitas</h2>
                            <p class="section-desc mb-0">Ringkasan cepat untuk membaca kondisi dashboard tanpa harus membuka tabel terlebih dahulu.</p>

                            <div class="pulse-list">
                                <div class="pulse-item">
                                    <div>
                                        <div class="pulse-label">Siswa terdata</div>
                                        <div class="pulse-sub">Basis pengguna yang dapat mengirim aspirasi</div>
                                    </div>
                                    <div class="pulse-value">' . number_format($totalSiswa) . '</div>
                                </div>
                                <div class="pulse-item">
                                    <div>
                                        <div class="pulse-label">Pengaduan aktif</div>
                                        <div class="pulse-sub">Gabungan status menunggu dan proses</div>
                                    </div>
                                    <div class="pulse-value">' . number_format($totalMenunggu + $totalProses) . '</div>
                                </div>
                                <div class="pulse-item">
                                    <div>
                                        <div class="pulse-label">Tingkat penyelesaian</div>
                                        <div class="pulse-sub">Persentase kasus selesai dari seluruh progress</div>
                                    </div>
                                    <div class="pulse-value">' . $selesaiPersen . '%</div>
                                </div>
                            </div>
                        </aside>
                    </section>
                </div>';
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modalTanggapi = document.getElementById('modalTanggapi');

            if (!modalTanggapi || modalTanggapi.dataset.modalReady === 'true') {
                return;
            }

            if (modalTanggapi.parentNode !== document.body) {
                document.body.appendChild(modalTanggapi);
            }

            modalTanggapi.addEventListener('hidden.bs.modal', function() {
                document.body.classList.remove('modal-open');
                document.body.style.removeProperty('overflow');
                document.body.style.removeProperty('padding-right');

                document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
                    backdrop.remove();
                });
            });

            modalTanggapi.dataset.modalReady = 'true';
        });
    </script>

</body>

</html>
