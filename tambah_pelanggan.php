
<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi,$_POST['nama_pelanggan']);
    $jenis = (int)$_POST['id_jenis'];
    $alamat = mysqli_real_escape_string($koneksi,$_POST['alamat']);
    $hp = mysqli_real_escape_string($koneksi,$_POST['no_handphone']);

    $cek = mysqli_query($koneksi,"SELECT id_jenis FROM jenis_pelanggan WHERE id_jenis=$jenis");

    if(mysqli_num_rows($cek)==0){
        die("Jenis pelanggan tidak ditemukan!");
    }

    $query = mysqli_query($koneksi,"
        INSERT INTO pelanggan
        (nama_pelanggan,id_jenis,alamat,no_handphone)
        VALUES ('$nama',$jenis,'$alamat','$hp')
    ");

    if($query){
        header("Location: pelanggan.php");
        exit;
    } else {
        echo mysqli_error($koneksi);
    }
}

$jenis = mysqli_query($koneksi,"SELECT * FROM jenis_pelanggan");
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Pelanggan</title>
<style>
body{font-family:Arial;padding:30px;color:#34495e}
h1{border-bottom:3px solid #368b98;padding-bottom:15px}
form{width:400px}
input,select{width:100%;padding:11px;margin:8px 0 18px;border:1px solid #ccc;border-radius:5px;box-sizing:border-box}
button,a{background:#368b98;color:white;padding:11px 17px;border:0;border-radius:5px;text-decoration:none;cursor:pointer}
</style>
</head>
<body>
<h1>Tambah Pelanggan</h1>

<form method="POST">
<label>Nama Pelanggan</label>
<input type="text" name="nama_pelanggan" required>

<label>Jenis Pelanggan</label>
<select name="id_jenis" required>
<option value="">-- Pilih Jenis --</option>
<?php while($j=mysqli_fetch_assoc($jenis)){ ?>
<option value="<?= $j['id_jenis'] ?>"><?= htmlspecialchars($j['jenis']) ?></option>
<?php } ?>
</select>

<label>Alamat</label>
<input type="text" name="alamat" required>

<label>No Handphone</label>
<input type="text" name="no_handphone" required>

<button type="submit" name="simpan">Simpan</button>
<a href="pelanggan.php">Kembali</a>
</form>
</body>
</html>
