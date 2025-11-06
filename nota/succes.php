<?php
// ----------------------------
//  Koneksi ke database
// ----------------------------
include '../koneksi/connection.php';

// ----------------------------
//  Data harga dasar
// ----------------------------
$paketHarga = [
    "intensif" => 500000,
    "reguler"  => 750000,
    "supercamp" => 1000000
];

$fasilitasHarga = [
    "modul"   => 50000,
    "pdf"     => 25000,
    "rekaman" => 75000,
    "grup"    => 40000
];

$lokasiHarga = [
    "Jakarta Pusat" => 100000,
    "Yogyakarta"    => 80000,
    "Aceh"          => 120000,
    "Surabaya"      => 150000,
    "Makassar"      => 115000
];

$paymentFee = [
    "transfer" => 3000,
    "ewallet"  => 2000,
    "tunai"    => 0
];

// ----------------------------
//  Ambil data dari form
// ----------------------------
$usr       = trim($_POST['usr'] ?? '');
$email     = trim($_POST['email'] ?? '');
$paket     = $_POST['package'] ?? '';
$fasilitas = $_POST['fasility'] ?? [];
$lokasi    = $_POST['location'] ?? '';
$payment   = $_POST['payment'] ?? '';
$note      = trim($_POST['note'] ?? '');

// ----------------------------
//  Validasi input
// ----------------------------
if (empty($usr) || empty($email) || empty($paket) || empty($lokasi) || empty($payment)) {
    die("<h3 style='color:red;text-align:center;'>Error: Semua field wajib diisi!</h3>");
}

// ----------------------------
//  Hitung harga dan total
// ----------------------------
$fasilitasStr = implode(", ", $fasilitas);

$hargaPaket     = $paketHarga[$paket] ?? 0;
$hargaFasilitas = 0;
foreach ($fasilitas as $f) {
    if (isset($fasilitasHarga[$f])) {
        $hargaFasilitas += $fasilitasHarga[$f];
    }
}
$hargaLokasi  = $lokasiHarga[$lokasi] ?? 0;
$biayaAdmin   = $paymentFee[$payment] ?? 0;

$totalSebelumPajak = $hargaPaket + $hargaFasilitas + $hargaLokasi + $biayaAdmin;
$persenPajak = 10;
$nilaiPajak  = $totalSebelumPajak * ($persenPajak / 100);
$total       = $totalSebelumPajak + $nilaiPajak;

$tanggal = date("Y-m-d H:i:s");

// ----------------------------
//  Simpan ke database
// ----------------------------
$sql = "INSERT INTO pendaftar 
(nama, email, paket, fasilitas, lokasi, metode_pembayaran, catatan, 
price1, price2, price3, price4, tax, taxes, total_biaya, tanggal_daftar)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($connect, $sql);
if (!$stmt) {
    die("Gagal mempersiapkan query: " . mysqli_error($connect));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssssiiiiiiis",
    $usr,
    $email,
    $paket,
    $fasilitasStr,
    $lokasi,
    $payment,
    $note,
    $hargaPaket,
    $hargaFasilitas,
    $hargaLokasi,
    $biayaAdmin,
    $persenPajak,
    $nilaiPajak,
    $total,
    $tanggal
);

if (!mysqli_stmt_execute($stmt)) {
    die("Error saat menyimpan data: " . mysqli_error($connect));
}

mysqli_stmt_close($stmt);
mysqli_close($connect);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pendaftaran</title>
    <link rel="stylesheet" href="success.css">
</head>
<body>
    <div class="container">
        <h2>Nota Pendaftaran Bimbel Babarsari</h2>
        <table>
            <tr><th>Nama</th><td><?= htmlspecialchars($usr) ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
            <tr><th>Paket Bimbingan</th><td><?= ucfirst($paket) ?> (Rp<?= number_format($hargaPaket, 0, ",", ".") ?>)</td></tr>
            <tr>
                <th>Fasilitas Tambahan</th>
                <td>
                    <?php
                    if (!empty($fasilitas)) {
                        foreach ($fasilitas as $f) {
                            echo ucfirst($f) . " (Rp" . number_format($fasilitasHarga[$f], 0, ",", ".") . ")<br>";
                        }
                    } else {
                        echo "-";
                    }
                    ?>
                </td>
            </tr>
            <tr><th>Lokasi Cabang</th><td><?= $lokasi ?> (Rp<?= number_format($hargaLokasi, 0, ",", ".") ?>)</td></tr>
            <tr><th>Metode Pembayaran</th><td><?= ucfirst($payment) ?> (Rp<?= number_format($biayaAdmin, 0, ",", ".") ?>)</td></tr>
            <tr><th>Pajak (<?= $persenPajak ?>%)</th><td>Rp<?= number_format($nilaiPajak, 0, ",", ".") ?></td></tr>
            <tr><th>Catatan</th><td><?= !empty($note) ? htmlspecialchars($note) : "-" ?></td></tr>
            <tr class="total"><th>Total Bayar</th><td>Rp<?= number_format($total, 0, ",", ".") ?></td></tr>
            <tr><th>Tanggal Pendaftaran</th><td><?= $tanggal ?></td></tr>
        </table>
        <a href="../index.php">kembali ke home</a>
    </div>
</body>
</html>
