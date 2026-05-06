<?php
session_start();
include __DIR__ . '/../koneksi.php';

/* PROSES KIRIM */
if (isset($_POST['tombol'])) {

    $nama = $_POST['nama'];
    $nis = $_POST['nis'];

    if (strlen($nis) != 5) {
        $_SESSION['error'] = "❌ NIS harus 5 digit!";
        header("location:index.php");
        exit;
    }

    $kelas = $_POST['kelas'];
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];

    date_default_timezone_set('Asia/Jakarta');
    $tgl = date('Y-m-d H:i:s');

    $cek = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($koneksi, "INSERT INTO siswa(nis,kelas,nama) VALUES('$nis','$kelas','$nama')");
    } else {
        mysqli_query($koneksi, "UPDATE siswa SET kelas='$kelas', nama='$nama' WHERE nis='$nis'");
    }

    $sql = "INSERT INTO input_aspirasi(nis,id_kategori,lokasi,ket,tgl_input)
    VALUES('$nis','$id_kategori','$lokasi','$ket','$tgl')";
    mysqli_query($koneksi, $sql);

    $id_pelaporan = mysqli_insert_id($koneksi);

    $status = "Menunggu";

    mysqli_query($koneksi, "INSERT INTO aspirasi(id_pelaporan,id_kategori,status)
    VALUES('$id_pelaporan','$id_kategori','$status')");

    $_SESSION['status'] = "Pengaduan berhasil dikirim";

    header("location:index.php");
    exit;
}

/* ambil kategori */
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukan Saran | Aplikasi Pengaduan Sarana Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #14532d;
            --secondary: #2f855a;
            --accent: #f4b740;
            --soft: #eefbf3;
            --ink: #1f2937;
            --muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(244, 183, 64, 0.20), transparent 30%),
                radial-gradient(circle at bottom right, rgba(34, 197, 94, 0.18), transparent 28%),
                linear-gradient(135deg, #0f3d2f 0%, #1f6f54 45%, #98e2b6 100%);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(10px);
        }

        body::before {
            width: 260px;
            height: 260px;
            top: -70px;
            right: -70px;
            background: rgba(255, 255, 255, 0.14);
            animation: floatOne 10s ease-in-out infinite;
        }

        body::after {
            width: 220px;
            height: 220px;
            bottom: -60px;
            left: -40px;
            background: rgba(244, 183, 64, 0.18);
            animation: floatTwo 12s ease-in-out infinite;
        }

        @keyframes floatOne {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(18px); }
        }

        @keyframes floatTwo {
            0%, 100% { transform: translateY(0) translateX(0); }
            50% { transform: translateY(-14px) translateX(14px); }
        }

        .page-wrap {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 36px 0;
        }

        .hero-side {
            color: #fff;
            padding-right: 28px;
        }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.16);
            padding: 10px 16px;
            border-radius: 999px;
            font-size: 0.92rem;
            margin-bottom: 20px;
        }

        .hero-side h1 {
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 16px;
        }

        .hero-side p {
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.9;
            max-width: 560px;
            margin-bottom: 28px;
        }

        .hero-points {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            max-width: 560px;
        }

        .hero-point {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 18px;
            padding: 16px;
            backdrop-filter: blur(6px);
        }

        .hero-point i {
            font-size: 1.2rem;
            color: #ffe082;
        }

        .hero-point strong {
            display: block;
            margin: 10px 0 6px;
            font-size: 0.98rem;
        }

        .hero-point span {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .form-shell {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(10, 45, 35, 0.2);
            backdrop-filter: blur(10px);
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            padding: 28px 30px;
            position: relative;
        }

        .form-header::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            top: -35px;
            right: -25px;
            background: rgba(255, 255, 255, 0.12);
        }

        .form-header h3 {
            margin: 0;
            font-size: 1.6rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .form-header p {
            margin: 8px 0 0;
            color: rgba(255, 255, 255, 0.82);
            position: relative;
            z-index: 1;
        }

        .form-body {
            padding: 28px 30px 30px;
        }

        .section-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: var(--secondary);
            font-weight: 700;
            margin-bottom: 4px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-group-text {
            border-radius: 14px 0 0 14px;
            border: 1px solid #d1fae5;
            border-right: none;
            background: #f0fdf4;
            color: var(--primary);
            padding: 0 16px;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            border: 1px solid #dbe7df;
            padding: 13px 15px;
            background: #fff;
            transition: all 0.25s ease;
            box-shadow: none;
        }

        .input-group .form-control,
        .input-group .form-select {
            border-radius: 0 14px 14px 0;
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #49b97f;
            box-shadow: 0 0 0 0.22rem rgba(34, 197, 94, 0.15);
        }

        .info-strip {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            background: linear-gradient(135deg, #fef8e7, #f2fbea);
            color: #5b6470;
            margin-bottom: 22px;
        }

        .info-strip i {
            color: var(--accent);
            font-size: 1.2rem;
            margin-top: 2px;
        }

        .btn-kirim {
            border: none;
            border-radius: 16px;
            padding: 14px 18px;
            font-weight: 700;
            font-size: 1rem;
            background: linear-gradient(135deg, var(--accent), #ffd36b);
            color: #25313b;
            box-shadow: 0 16px 24px rgba(244, 183, 64, 0.28);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-kirim:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 28px rgba(244, 183, 64, 0.34);
            color: #25313b;
        }

        .btn-dashboard {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 16px;
            padding: 13px 18px;
            font-weight: 600;
            background: #eef7f2;
            color: var(--primary);
            border: 1px solid #d5e9dd;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-dashboard:hover {
            background: #e1f2e8;
            color: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .btn-back:hover {
            color: #fff;
        }

        .alert {
            border-radius: 14px;
            border: none;
        }

        @media (max-width: 991.98px) {
            .hero-side {
                padding-right: 0;
                margin-bottom: 28px;
            }
        }

        @media (max-width: 767.98px) {
            .page-wrap {
                padding: 20px 0;
            }

            .hero-points {
                grid-template-columns: 1fr;
            }

            .form-header,
            .form-body {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
    </style>

</head>

<body>
    <div class="page-wrap">
        <div class="container">
            <a href="index.php" class="btn-back">
                <i class="bi bi-arrow-left-circle"></i>
                <span>Kembali ke Dashboard Siswa</span>
            </a>

            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="hero-side">
                        <div class="hero-chip">
                            <i class="bi bi-megaphone-fill"></i>
                            <span>Salurkan aspirasi dengan cepat</span>
                        </div>
                        <h1>Form pengaduan yang lebih jelas, hangat, dan mudah diisi.</h1>
                        <p>
                            Gunakan halaman ini untuk melaporkan sarana atau fasilitas sekolah yang perlu diperbaiki. Isi data dengan lengkap agar admin lebih cepat menindaklanjuti laporanmu.
                        </p>

                        <div class="hero-points">
                            <div class="hero-point">
                                <i class="bi bi-lightning-charge-fill"></i>
                                <strong>Isi lebih cepat</strong>
                                <span>Struktur form dibuat lebih rapi supaya siswa tidak bingung saat mengirim laporan.</span>
                            </div>
                            <div class="hero-point">
                                <i class="bi bi-patch-check-fill"></i>
                                <strong>Data lebih jelas</strong>
                                <span>Kategori, lokasi, dan deskripsi membantu admin memahami masalah dengan tepat.</span>
                            </div>
                            <div class="hero-point">
                                <i class="bi bi-bar-chart-fill"></i>
                                <strong>Status terpantau</strong>
                                <span>Setelah terkirim, laporan bisa dipantau dari halaman data pengaduan siswa.</span>
                            </div>
                            <div class="hero-point">
                                <i class="bi bi-stars"></i>
                                <strong>Tampilan lebih hidup</strong>
                                <span>Warna, kartu, dan komposisi baru membuat pengalaman isi form terasa lebih modern.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <form action="" method="post" class="form-shell">
                        <div class="form-header">
                            <h3><i class="bi bi-chat-square-heart-fill me-2"></i>Form Aspirasi Siswa</h3>
                            <p>Aplikasi Pengaduan Sarana Sekolah</p>
                        </div>

                        <div class="form-body">
                            <div class="section-label">Isi Data Laporan</div>
                            <div class="info-strip">
                                <i class="bi bi-info-circle-fill"></i>
                                <div>Tuliskan laporan dengan detail yang cukup agar tim admin bisa memproses pengaduan dengan lebih cepat dan akurat.</div>
                            </div>

                            <?php if (isset($_SESSION['error'])) { ?>
                                <div class="alert alert-danger">
                                    <?php
                                    echo $_SESSION['error'];
                                    unset($_SESSION['error']);
                                    ?>
                                </div>
                            <?php } ?>

                            <div class="mb-3">
                                <label class="form-label">Nama Siswa</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap siswa">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIS</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" name="nis" class="form-control"
                                        maxlength="5"
                                        pattern="[0-9]{5}"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                        required
                                        placeholder="Masukkan NIS 5 digit">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-mortarboard-fill"></i></span>
                                    <select name="kelas" class="form-select" required>
                                        <option value="">Pilih kelas</option>
                                        <option value="X TKJ 1">X TKJ 1</option>
                                        <option value="XI TKJ 2">XI TKJ 2</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-list-task"></i></span>
                                    <select name="id_kategori" class="form-select" required>
                                        <option value="">Pilih kategori pengaduan</option>
                                        <?php while ($data = mysqli_fetch_assoc($kategori)) { ?>
                                            <option value="<?= $data['id_kategori'] ?>">
                                                <?= $data['ket_kategori'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lokasi</label>
                                <textarea name="lokasi" class="form-control" required placeholder="Contoh: Laboratorium komputer, ruang kelas XI TKJ 2, perpustakaan"></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Keterangan / Deskripsi</label>
                                <textarea name="ket" class="form-control" rows="4" required placeholder="Jelaskan kerusakan atau kendala yang ditemukan secara singkat tetapi jelas"></textarea>
                            </div>

                            <button type="submit" name="tombol" class="btn btn-kirim w-100">
                                <i class="bi bi-send-fill me-2"></i>Kirim Pengaduan Sekarang
                            </button>

                            <a href="index.php" class="btn-dashboard w-100 mt-3">
                                <i class="bi bi-arrow-left-circle"></i>Kembali ke Halaman Dashboard Siswa
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
