<?php
session_start();
include __DIR__ . "/../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Pengaduan</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        /* HEADER */

        .header {
            background: linear-gradient(90deg, #1f4037, #99f2c8);
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        /* BUTTON */

        .btn {
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-back {
            background: #ef4444;
            color: white;
        }

        .btn-detail {
            background: #10b981;
            color: white;
        }

        /* CONTAINER */

        .container {
            padding: 25px;
        }

        /* CARD */

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        /* TABLE */

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #1f4037;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        tr:hover {
            background: #f0fdf4;
        }

        /* STATUS */

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .selesai {
            background: #dcfce7;
            color: #166534;
        }

        .proses {
            background: #dbeafe;
            color: #1e40af;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }
    </style>

</head>

<body>

    <div class="header">
        <div class="title">📋 Daftar Pengaduan</div>
        <a href="index.php" class="btn btn-back">← Kembali</a>
    </div>

    <div class="container">

        <div class="card">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    $sql = "SELECT * FROM input_aspirasi
JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori
JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan
JOIN siswa ON siswa.nis = input_aspirasi.nis";

                    $query = mysqli_query($koneksi, $sql);

                    while ($data = mysqli_fetch_array($query)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['nis']; ?></td>
                            <td><?= $data['kelas']; ?></td>
                            <td><?= $data['ket_kategori']; ?></td>
                            <td><?= $data['ket']; ?></td>

                            <td>
                                <?php
                                if ($data['status'] == "Selesai") {
                                    echo "<span class='status selesai'>Selesai</span>";
                                } elseif ($data['status'] == "Proses") {
                                    echo "<span class='status proses'>Proses</span>";
                                } else {
                                    echo "<span class='status menunggu'>Menunggu</span>";
                                }
                                ?>
                            </td>

                            <td>
                                <a href="detail.php?id=<?= $data['id_pelaporan']; ?>" class="btn btn-detail">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>
