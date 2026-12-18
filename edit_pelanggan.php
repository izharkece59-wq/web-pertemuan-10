
<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID pelanggan tidak ditemukan");
}

$id = (int) $_GET['id'];

$query = mysqli_query($koneksi,
    "SELECT * FROM pelanggan WHERE id_pelanggan = $id"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pelanggan tidak ditemukan");
}

if (isset($_POST['update'])) {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $id_jenis = (int) $_POST['id_jenis'];
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $hp = mysqli_real_escape_string($koneksi, $_POST['no_handphone']);

    $cek = mysqli_query($koneksi,
        "SELECT id_jenis FROM jenis_pelanggan
         WHERE id_jenis = $id_jenis"
    );

    if (mysqli_num_rows($cek) == 0) {
        die("Jenis pelanggan tidak tersedia");
    }

    $update = mysqli_query($koneksi,
        "UPDATE pelanggan SET
        nama_pelanggan = '$nama',
        id_jenis = $id_jenis,
        alamat = '$alamat',
        no_handphone = '$hp'
        WHERE id_pelanggan = $id"
    );

    if ($update) {
        header("Location: pelanggan.php");
        exit;
    } else {
        die("Gagal mengedit: " . mysqli_error($koneksi));
    }
}

$jenis = mysqli_query($koneksi,
    "SELECT * FROM jenis_pelanggan"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data Pelanggan</title>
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
form {
    width: 400px;
}
input, select {
    width: 100%;
    padding: 11px;
    margin: 8px 0 18px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}
button, a {
    background: #368b98;
    color: white;
    padding: 11px 17px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
}
</style>
</head>
<body>

<h1>Edit Data Pelanggan</h1>

<form method="POST">

<label>Nama Pelanggan</label>
<input type="text" name="nama_pelanggan"
value="<?php echo htmlspecialchars($data['nama_pelanggan']); ?>" required>

<label>Jenis Pelanggan</label>
<select name="id_jenis" required>

<?php while ($j = mysqli_fetch_assoc($jenis)) { ?>

<option value="<?php echo $j['id_jenis']; ?>"
<?php
if ($j['id_jenis'] == $data['id_jenis']) {
    echo "selected";
}
?>>
<?php echo htmlspecialchars($j['jenis']); ?>
</option>

<?php } ?>

</select>

<label>Alamat</label>
<input type="text" name="alamat"
value="<?php echo htmlspecialchars($data['alamat']); ?>" required>

<label>No Handphone</label>
<input type="text" name="no_handphone"
value="<?php echo htmlspecialchars($data['no_handphone']); ?>" required>

<button type="submit" name="update">Update</button>
<a href="pelanggan.php">Kembali</a>

</form>
</body>
</html>
