
<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $jenis=mysqli_real_escape_string($koneksi,$_POST['jenis']);

    $query=mysqli_query($koneksi,"
        INSERT INTO jenis_pelanggan (jenis)
        VALUES ('$jenis')
    ");

    if($query){
        header("Location: jenis_pelanggan.php");
        exit;
    }else{
        echo mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Jenis Pelanggan</title>
<style>
body{font-family:Arial;padding:30px;color:#34495e}
h1{border-bottom:3px solid #368b98;padding-bottom:15px}
input{width:300px;padding:11px;margin:10px 0 18px;border:1px solid #ccc;border-radius:5px}
button,a{background:#368b98;color:white;padding:11px 17px;border:0;border-radius:5px;text-decoration:none;cursor:pointer}
</style>
</head>
<body>

<h1>Tambah Jenis Pelanggan</h1>

<form method="POST">
<label>Jenis Pelanggan</label><br>
<input type="text" name="jenis" placeholder="Member atau Biasa" required><br>

<button type="submit" name="simpan">Simpan</button>
<a href="jenis_pelanggan.php">Kembali</a>
</form>

</body>
</html>
