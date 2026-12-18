
<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT pelanggan.*, jenis_pelanggan.jenis
    FROM pelanggan
    LEFT JOIN jenis_pelanggan
    ON pelanggan.id_jenis = jenis_pelanggan.id_jenis
");
if (!$query) die(mysqli_error($koneksi));
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar Pelanggan</title>
<style>
body {font-family:Arial;padding:30px;color:#34495e}
.container {width:90%;margin:auto}
h1 {border-bottom:3px solid #368b98;padding-bottom:15px}
.btn {display:inline-block;background:#368b98;color:white;padding:12px 18px;text-decoration:none;border-radius:7px;margin-bottom:15px}
table {width:100%;border-collapse:collapse}
th {background:#368b98;color:white;padding:15px}
td {padding:14px;text-align:center;border-bottom:1px solid #eee}
.edit {background:#d1eeee;color:#286d78;padding:7px 12px;text-decoration:none;border-radius:5px}
.hapus {background:#f8dce3;color:#8b4054;padding:7px 12px;text-decoration:none;border-radius:5px}
</style>
</head>
<body>
<div class="container">
<h1>Daftar Pelanggan</h1>

<a href="tambah_pelanggan.php" class="btn">+ Tambah Pelanggan</a>
<a href="edit_pelanggan.php?id=<?php echo $data['id_pelanggan']; ?>">
</a>
<a href="index.php" class="btn">Daftar Produk</a>

<table>
<tr>
<th>NO</th>
<th>NAMA PELANGGAN</th>
<th>JENIS</th>
<th>ALAMAT</th>
<th>NO HANDPHONE</th>
<th>AKSI</th>
</tr>

<?php $no=1; while($data=mysqli_fetch_assoc($query)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($data['nama_pelanggan']) ?></td>
<td>
<?php
if (isset($data['jenis'])) {
    echo htmlspecialchars($data['jenis']);
} else {
    echo '-';
}
?>
</td>
<td><?= htmlspecialchars($data['alamat']) ?></td>
<td><?= htmlspecialchars($data['no_handphone']) ?></td>
<td>
<a class="edit" href="edit_pelanggan.php?id=<?= $data['id_pelanggan'] ?>">Edit</a>
<a class="hapus" href="apus_pelanggan.php?id=<?= $data['id_pelanggan'] ?>"
onclick="return confirm('Yakin ingin menghapus pelanggan?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
