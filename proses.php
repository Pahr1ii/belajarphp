<?php
include "koneksi.php";

$id_pelanggan  = $_POST['id_pelanggan'];
$id_jenis      = $_POST['id_jenis'];
$jumlah_barang = $_POST['jumlah_barang'];

$j = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT harga FROM jenis WHERE id_jenis=$id_jenis"));
$total = $j['harga'] * $jumlah_barang;

$tanggal_terima  = date('Y-m-d');
$tanggal_selesai = date('Y-m-d', strtotime('+3 days'));

mysqli_query($koneksi,"INSERT INTO transaksi VALUES(
    NULL,'$id_pelanggan','$id_jenis','$jumlah_barang','$total','$tanggal_terima','$tanggal_selesai'
)");

header("Location: index.php");
