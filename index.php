<?php
include "koneksi.php";

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$jenis = mysqli_query($koneksi, "SELECT * FROM jenis_laundry");


if (isset($_POST['save'])) {
    $id_pelanggan   = $_POST['id_pelanggan'];
    $id_jenis       = $_POST['id_jenis'];
    $jumlah_barang  = $_POST['jumlah_barang'];

    $tanggal_terima = date('Y-m-d');
    $tanggal_selesai = date('Y-m-d', strtotime('+3 days'));

    $qHarga = mysqli_query($koneksi, "SELECT harga FROM jenis_laundry WHERE id_jenis='$id_jenis'");
    $row = mysqli_fetch_assoc($qHarga);
    $harga = $row['harga'];

    $total = $jumlah_barang * $harga;

    mysqli_query($koneksi, "INSERT INTO transaksi (id_pelanggan, id_jenis, tanggal_terima, tanggal_selesai, jumlah_barang, total)
    VALUES ('$id_pelanggan', '$id_jenis', '$tanggal_terima', '$tanggal_selesai', '$jumlah_barang', '$total')");
    header("Location: index.php");
    exit;
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi='$id'");
    header("Location: index.php");
    exit;
}


$transaksi = mysqli_query($koneksi, "
    SELECT t.id_transaksi, p.nama_pelanggan, j.nama_jenis, j.harga,
           t.jumlah_barang, t.total, t.tanggal_terima, t.tanggal_selesai
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    JOIN jenis_laundry j ON t.id_jenis = j.id_jenis
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Laundry</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table, th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #3498db }
        </style>
</head>
<body>
    <h2>Sistem Laundry</h2>
    <div class="container">
        <div class="left">
            <h3>Daftar Transaksi</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Jenis Laundry</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Tgl Terima</th>
                    <th>Tgl Selesai</th>
                    <th>Aksi</th>
                </tr>
                <?php while($t = mysqli_fetch_assoc($transaksi)) { ?>
                <tr>
                    <td><?= $t['id_transaksi'] ?></td>
                    <td><?= $t['nama_pelanggan'] ?></td>
                    <td><?= $t['nama_jenis'] ?></td>
                    <td><?= $t['harga'] ?></td>
                    <td><?= $t['jumlah_barang'] ?></td>
                    <td><?= $t['total'] ?></td>
                    <td><?= formatTanggal($t['tanggal_terima']) ?></td>
                    <td><?= formatTanggal($t['tanggal_selesai']) ?></td>
                    <td>
                        <a href="update.php?id=<?= $t['id_transaksi'] ?>" class="btn btn-edit">Update</a>
                        <?php echo "<br>" ?>
                        <a href="index.php?delete=<?= $t['id_transaksi'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <!-- Bagian kanan: form input -->
        <div class="right">
            <h3>Form Input Transaksi</h3>
            <form method="POST">
                <label>Pelanggan:</label>
                <select name="id_pelanggan" required>
                    <option value="">--Pilih--</option>
                    <?php mysqli_data_seek($pelanggan, 0); while($p = mysqli_fetch_assoc($pelanggan)) { ?>
                        <option value="<?= $p['id_pelanggan'] ?>"><?= $p['nama_pelanggan'] ?></option>
                    <?php } ?>
                </select>

                <label>Jenis Laundry:</label>
                <select name="id_jenis" required>
                    <option value="">--Pilih--</option>
                    <?php mysqli_data_seek($jenis, 0); while($j = mysqli_fetch_assoc($jenis)) { ?>
                        <option value="<?= $j['id_jenis'] ?>"><?= $j['nama_jenis'] ?> - Rp<?= $j['harga'] ?></option>
                    <?php } ?>
                </select>

                <label>Jumlah Barang:</label>
                <input type="number" name="jumlah_barang" required>

                <button type="submit" name="save">Save</button>
            </form>
        </div>
    </div>
</body>
</html>
