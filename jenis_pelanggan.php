
<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM jenis_pelanggan");

if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Jenis Pelanggan</title>

<style>
body {
    font-family: Arial;
    padding: 30px;
    color: #34495e;
}

h1 {
    border-bottom: 3px solid #368b98;
    padding-bottom: 15px;
}

.btn {
    display: inline-block;
    background: #368b98;
    color: white;
    padding: 12px 18px;
    text-decoration: none;
    border-radius: 5px;
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #368b98;
    color: white;
    padding: 15px;
}

td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.edit {
    background: #d1eeee;
    color: #286d78;
    padding: 7px 12px;
    text-decoration: none;
    border-radius: 5px;
}

.hapus {
    background: #f8dce3;
    color: #8b4054;
    padding: 7px 12px;
    text-decoration: none;
    border-radius: 5px;
}
</style>
</head>

<body>

<h1>Daftar Jenis Pelanggan</h1>

<a href="tambah_jenis_pelanggan.php" class="btn">
+ Tambah Jenis Pelanggan
</a>

<a href="pelanggan.php" class="btn">
Data Pelanggan
</a>

<a href="index.php" class="btn">
Daftar Produk
</a>

<table>

<tr>
    <th>NO</th>
    <th>JENIS PELANGGAN</th>
    <th>AKSI</th>
</tr>

<?php
$no = 1;

while ($data = mysqli_fetch_assoc($query)) {
?>

<tr>
    <td><?php echo $no++; ?></td>

    <td><?php echo htmlspecialchars($data['jenis']); ?></td>

    <td>
        <a class="edit"
        href="edit_jenis_pelanggan.php?id=<?php echo $data['id_jenis']; ?>">
        Edit
        </a>

        <a class="hapus"
        href="hapus_jenis_pelanggan.php?id=<?php echo $data['id_jenis']; ?>"
        onclick="return confirm('Yakin ingin menghapus?')">
        Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>
