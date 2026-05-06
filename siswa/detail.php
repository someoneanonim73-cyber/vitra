<?php
session_start();
include __DIR__ . "/../koneksi.php";

$id = $_GET['id'];

$sql = "SELECT input_aspirasi.*, kategori.ket_kategori, aspirasi.status, aspirasi.feedback, siswa.kelas
FROM input_aspirasi
JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori
JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan
JOIN siswa ON siswa.nis = input_aspirasi.nis
WHERE input_aspirasi.id_pelaporan='$id'";

$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Detail Pengaduan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .card-custom {
            border-radius: 12px;
            border: none;
        }

        .header {
            background: #4e73df;
            color: white;
            padding: 15px;
            border-radius: 12px 12px 0 0;
        }

        .info-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #e3e6f0;
            margin-bottom: 10px;
        }

        .label {
            font-size: 13px;
            color: #6c757d;
        }

        .value {
            font-weight: bold;
            font-size: 15px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">

        <div class="card card-custom shadow">

            <div class="header text-center">
                <h5 class="mb-1">Detail Pengaduan</h5>
                <small>Aplikasi Pengaduan Sarana Sekolah</small>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="label">NIS</div>
                            <div class="value"><?php echo $data['nis']; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="label">Kelas</div>
                            <div class="value"><?php echo $data['kelas']; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="label">Kategori</div>
                            <div class="value"><?php echo $data['ket_kategori']; ?></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="label">Status</div>
                            <div class="value">
                                <?php
                                if ($data['status'] == "Selesai") {
                                    echo "<span class='badge badge-success'>Selesai</span>";
                                } elseif ($data['status'] == "Proses") {
                                    echo "<span class='badge badge-primary'>Proses</span>";
                                } else {
                                    echo "<span class='badge badge-warning'>Menunggu</span>";
                                }
                                ?>
                            </div>
                        </div>

                        <div class="info-box">
                            <div class="label">Lokasi</div>
                            <div class="value"><?php echo $data['lokasi']; ?></div>
                        </div>
                    </div>

                </div>

                <div class="info-box">
                    <div class="label">Isi Pengaduan</div>
                    <div class="value"><?php echo $data['ket']; ?></div>
                </div>

                <div class="info-box">
                    <div class="label">Feedback</div>
                    <div class="value"><?php echo $data['feedback']; ?></div>
                </div>

                <a href="data-pengaduan.php" class="btn btn-primary btn-block mt-3">
                    ← Kembali
                </a>

            </div>

        </div>

    </div>

</body>

</html>
