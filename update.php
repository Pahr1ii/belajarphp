<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

$q = mysqli_query($koneksi, "
    SELECT t.*, p.nama_pelanggan, j.nama_jenis, j.harga
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    JOIN jenis_laundry j ON t.id_jenis = j.id_jenis
    WHERE t.id_transaksi='$id'
");
$data = mysqli_fetch_assoc($q);

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$jenis = mysqli_query($koneksi, "SELECT * FROM jenis_laundry");

if (isset($_POST['update'])) {
    $id_pelanggan  = $_POST['id_pelanggan'];
    $id_jenis      = $_POST['id_jenis'];
    $jumlah_barang = $_POST['jumlah_barang'];

    $tanggal_terima  = $data['tanggal_terima'];
    $tanggal_selesai = date('Y-m-d', strtotime('+3 days', strtotime($tanggal_terima)));

    $qHarga = mysqli_query($koneksi, "SELECT harga FROM jenis_laundry WHERE id_jenis='$id_jenis'");
    $row = mysqli_fetch_assoc($qHarga);
    $harga = $row['harga'];

    $total = $jumlah_barang * $harga;

    mysqli_query($koneksi, "UPDATE transaksi 
        SET id_pelanggan='$id_pelanggan', id_jenis='$id_jenis', jumlah_barang='$jumlah_barang',
            tanggal_selesai='$tanggal_selesai', total='$total'
        WHERE id_transaksi='$id'");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>Update Transaksi</header>
    <div class="container">
    
        <div class="left">
            <h3>Data Transaksi Lama</h3>
            <table>
                <tr><th>ID</th><td><?= $data['id_transaksi'] ?></td></tr>
                <tr><th>Pelanggan</th><td><?= $data['nama_pelanggan'] ?></td></tr>
                <tr><th>Jenis Laundry</th><td><?= $data['nama_jenis'] ?></td></tr>
                <tr><th>Harga</th><td>Rp<?= number_format($data['harga'],0,',','.') ?></td></tr>
                <tr><th>Jumlah</th><td><?= $data['jumlah_barang'] ?></td></tr>
                <tr><th>Total</th><td>Rp<?= number_format($data['total'],0,',','.') ?></td></tr>
                <tr><th>Tgl Terima</th><td><?= $data['tanggal_terima'] ?></td></tr>
                <tr><th>Tgl Selesai</th><td><?= $data['tanggal_selesai'] ?></td></tr>
            </table>
        </div>

    
        <div class="right">
            <h3>Form Update Transaksi</h3>
            <form method="POST">
                <div>
                    <label>Pelanggan</label>
                    <select name="id_pelanggan" required>
                        <?php mysqli_data_seek($pelanggan, 0); while($p = mysqli_fetch_assoc($pelanggan)) { ?>
                            <option value="<?= $p['id_pelanggan'] ?>" <?= $p['id_pelanggan']==$data['id_pelanggan'] ? 'selected' : '' ?>>
                                <?= $p['nama_pelanggan'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label>Jenis Laundry</label>
                    <select name="id_jenis" required>
                        <?php mysqli_data_seek($jenis, 0); while($j = mysqli_fetch_assoc($jenis)) { ?>
                            <option value="<?= $j['id_jenis'] ?>" <?= $j['id_jenis']==$data['id_jenis'] ? 'selected' : '' ?>>
                                <?= $j['nama_jenis'] ?> - Rp<?= number_format($j['harga'],0,',','.') ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label>Jumlah Barang</label>
                    <input type="number" name="jumlah_barang" value="<?= $data['jumlah_barang'] ?>" required>
                </div>
                <button type="submit" name="update">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>
