<?php
include '../koneksi/connection.php';

// Cek apakah ada ID dikirim lewat URL
if (!isset($_GET['id'])) {
    die("<h3 style='color:red;text-align:center;'>Error: ID tidak ditemukan!</h3>");
}

$id = intval($_GET['id']);

// Ambil data pendaftar berdasarkan ID
$query = "SELECT * FROM pendaftar WHERE id = $id";
$result = mysqli_query($connect, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($connect));
}

if (mysqli_num_rows($result) === 0) {
    die("<h3 style='color:red;text-align:center;'>Data dengan ID $id tidak ditemukan!</h3>");
}

$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pendaftar - <?= htmlspecialchars($data['nama']) ?></title>
    <link rel="stylesheet" href="../nota/success.css">
    <style>
        /* body {
            background: #f7f7f7;
            font-family: Arial, sans-serif;
        }

        .container {
            background: white;
            width: 80%;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        } */

        h2 {
            text-align: center;
            color: #1e3c72;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            background-color: darkgray;
            background-image: url(../img/study.jpg);
            background-size: cover;
        }

        .container {
            justify-content: center;
            width: 80%;
            padding: 30px;
            margin: 50px auto;
            border-radius: 25px;
            background-color: rgba(226, 226, 226, 0.75);
            backdrop-filter: blur(20px);
            box-shadow: 5px 5px 10px rgba(158, 158, 158, 0.85);
        }

        /* for succes.php */
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            color: #333;
        }

        th {
            background: rgba(0, 0, 0, 0.5);
            color: #fff;
        }

        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.3);
        }

        .total {
            font-weight: bold;
            color: darkred;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Detail Pendaftar Bimbel Babarsari</h2>
        <table>
            <tr>
                <th>Nama</th>
                <td><?= htmlspecialchars($data['nama']); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($data['email']); ?></td>
            </tr>
            <tr>
                <th>Paket Bimbingan</th>
                <td><?= ucfirst($data['paket']); ?> (Rp<?= number_format($data['price1'], 0, ",", "."); ?>)</td>
            </tr>
            <tr>
                <th>Fasilitas Tambahan</th>
                <td><?= !empty($data['fasilitas']) ? $data['fasilitas'] : "-"; ?> (Rp<?= number_format($data['price2'], 0, ",", "."); ?>)</td>
            </tr>
            <tr>
                <th>Lokasi Cabang</th>
                <td><?= $data['lokasi']; ?> (Rp<?= number_format($data['price3'], 0, ",", "."); ?>)</td>
            </tr>
            <tr>
                <th>Metode Pembayaran</th>
                <td><?= ucfirst($data['metode_pembayaran']); ?> (Rp<?= number_format($data['price4'], 0, ",", "."); ?>)</td>
            </tr>
            <tr>
                <th>Pajak</th>
                <td><?= $data['tax']; ?>% (Rp<?= number_format($data['taxes'], 0, ",", "."); ?>)</td>
            </tr>
            <tr>
                <th>Catatan</th>
                <td><?= !empty($data['catatan']) ? htmlspecialchars($data['catatan']) : "-"; ?></td>
            </tr>
            <tr>
                <th class="total">Total Bayar</th>
                <td class="total">Rp<?= number_format($data['total_biaya'], 0, ",", "."); ?></td>
            </tr>
            <tr>
                <th>Tanggal Pendaftaran</th>
                <td><?= $data['tanggal_daftar']; ?></td>
            </tr>
        </table>
        <a href="../index.php" class="back">← Kembali ke Dashboard</a>
    </div>
</body>

</html>