<?php

$koneksi = mysqli_connect("localhost","root","","laundry_db");
if (!$koneksi) die("koneksi gagal: " . mysqli_connect_error());

function formatTanggal($tgl) {
    return date('d-m-Y', strtotime($tgl));
}
?>
