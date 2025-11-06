<?php 
    include 'connection.php';

    $nama = isset($_POST['nama']) ? $_POST['nama'] : 'kosong';
    $email = isset($_POST['email']) ? $_POST['email'] : 'kosong';
    $paket = isset($_POST['paket']) ? $_POST['paket'] : 'kosong';
    $fasilitas = isset($_POST['fasilitas']) ? $_POST['fasilitas'] : 'kosong';
    $lokasi = isset($_POST['lokasi']);
    $metode_pembayaran = isset($_POST['lokasi_pembayaran']);
    $catatan = isset($_POST['catatan']);
    $price1 = isset($_POST['price1']);
    $price2 = isset($_POST['price2']);
    $price3 = isset($_POST['price3']);
    $price4 = isset($_POST['price4']);
    $tax = isset($_POST['tax']);
    $taxes = isset($_POST['taxes']);
    $total_biaya = isset($_POST['total_biaya']);
    $tanggal_daftar = isset($_POST['tanggal_daftar']);
?>