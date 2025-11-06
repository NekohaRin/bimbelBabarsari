<?php
include 'koneksi/connection.php';

// Ambil data dari database
$query = "SELECT * FROM pendaftar ORDER BY id ASC";
$result = mysqli_query($connect, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($connect));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Pendaftar - Bimbel Babarsari</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            /* height: 100vh; */
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            background-color: darkgray;
            background-image: url(../img/study.jpg);
            background-size: cover;
        }

        .container {
            /* justify-content: center; */
            width: 80%;
            margin: 40px auto;
            padding: 25px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        /* th,
        td {
            border: 1px solid #ccc;
            text-align: center;
            padding: 8px;
        }

        th {
            background-color: #2a5298;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        } */

        .btn {
            background: orange;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            margin: 2px;
            display: inline-block;
        }

        .btn-edit {
            background-color: #27ae60;
        }
        .btn-del {
            background-color: #c0392b;
        }

        .btn:hover {
            background: #2a5298;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            color: #555;
            background-color: #f9f9f9;
        }

        th,
        td {
            border: 1px solid #ccc;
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
        <h2>📋 Dashboard Pendaftar Bimbel Babarsari</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Paket</th>
                    <th>Total Biaya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars(ucfirst($row['paket'])) ?></td>
                            <td>Rp<?= number_format($row['total_biaya'], 0, ",", ".") ?></td>
                            <td>
                                <a href="detail/detail.php?id=<?= $row['id'] ?>" class="btn">Lihat</a>
                                <a href="update/update.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="delete/hapus.php?id=<?= $row['id'] ?>" class="btn btn-del" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-data">Tidak ada data pendaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="pendaftaran/pendaftaran.php">tambah data</a>
    </div>
</body>

</html>