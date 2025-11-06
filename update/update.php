<?php
include '../koneksi/connection.php';
date_default_timezone_set('Asia/Jakarta');

if (!isset($_GET['id'])) {
    die("<h3 style='color:red;text-align:center;'>Error: ID tidak ditemukan!</h3>");
}

$id = intval($_GET['id']);
$query = "SELECT * FROM pendaftar WHERE id = $id";
$result = mysqli_query($connect, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($connect));
}

if (mysqli_num_rows($result) === 0) {
    die("<h3 style='color:red;text-align:center;'>Data tidak ditemukan!</h3>");
}

$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = $_POST['nama'];
    $email   = $_POST['email'];
    $paket   = $_POST['paket'];
    $lokasi  = $_POST['lokasi'];
    $metode  = $_POST['metode'];
    $catatan = $_POST['catatan'];
    $tanggal = date("Y-m-d H:i:s");

    $sql = "UPDATE pendaftar 
            SET nama='$nama', email='$email', paket='$paket', lokasi='$lokasi',
                metode_pembayaran='$metode', catatan='$catatan', tanggal_daftar='$tanggal'
            WHERE id=$id";

    if (mysqli_query($connect, $sql)) {
        echo "<script>alert('✅ Data berhasil diperbarui!');window.location='../index.php';</script>";
    } else {
        echo "<p style='color:red;text-align:center;'>❌ Gagal update data: " . mysqli_error($connect) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pendaftar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 70%;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #1e3c72;
        }
        form {
            width: 100%;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }
        .btn {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-update {
            background: #1e3c72;
            color: white;
        }
        .btn-update:hover {
            background: #2a5298;
        }
        .btn-reset {
            background: #888;
            color: white;
            margin-left: 10px;
        }
        .btn-reset:hover {
            background: #666;
        }
        a.back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #777;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
        }
        a.back:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit Data Pendaftar</h2>
        <form method="post">
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($data['email']); ?>" required>

            <label for="paket">Paket Bimbingan</label>
            <select name="paket" id="paket">
                <option value="intensif" <?= $data['paket'] == 'intensif' ? 'selected' : ''; ?>>Intensif</option>
                <option value="reguler" <?= $data['paket'] == 'reguler' ? 'selected' : ''; ?>>Reguler</option>
                <option value="supercamp" <?= $data['paket'] == 'supercamp' ? 'selected' : ''; ?>>Supercamp</option>
            </select>

            <label for="lokasi">Lokasi Cabang</label>
            <select name="lokasi" id="lokasi">
                <option value="Jakarta Pusat" <?= $data['lokasi'] == 'Jakarta Pusat' ? 'selected' : ''; ?>>Jakarta Pusat</option>
                <option value="Surabaya" <?= $data['lokasi'] == 'Surabaya' ? 'selected' : ''; ?>>Surabaya</option>
                <option value="Yogyakarta" <?= $data['lokasi'] == 'Yogyakarta' ? 'selected' : ''; ?>>Yogyakarta</option>
                <option value="Makassar" <?= $data['lokasi'] == 'Makassar' ? 'selected' : ''; ?>>Makassar</option>
                <option value="Aceh" <?= $data['lokasi'] == 'Aceh' ? 'selected' : ''; ?>>Aceh</option>
            </select>

            <label for="metode">Metode Pembayaran</label>
            <select name="metode" id="metode">
                <option value="transfer" <?= $data['metode_pembayaran'] == 'transfer' ? 'selected' : ''; ?>>Transfer Bank</option>
                <option value="tunai" <?= $data['metode_pembayaran'] == 'tunai' ? 'selected' : ''; ?>>Tunai</option>
                <option value="ewallet" <?= $data['metode_pembayaran'] == 'ewallet' ? 'selected' : ''; ?>>E-Wallet</option>
            </select>

            <label for="catatan">Catatan</label>
            <textarea name="catatan" id="catatan" rows="3"><?= htmlspecialchars($data['catatan']); ?></textarea>

            <button type="submit" class="btn btn-update">🔁 Update Data</button>
            <button type="reset" class="btn btn-reset">↩️ Reset</button>
            <a href="../index.php" class="back">← Kembali</a>
        </form>
    </div>
</body>
</html>
