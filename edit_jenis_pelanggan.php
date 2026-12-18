
<?php
include 'koneksi.php';

if(!isset($_GET['id'])) die("ID tidak ditemukan!");

$id=(int)$_GET['id'];

$query=mysqli_query($koneksi,"
    SELECT * FROM jenis_pelanggan WHERE id_jenis=$id
");
$data=mysqli_fetch_assoc($query);

if(!$data) die("Data tidak ditemukan!");

if(isset($_POST['update'])){
    $jenis=mysqli_real_escape_string($koneksi,$_POST['jenis']);

    $update=mysqli_query($koneksi,"
        UPDATE jenis_pelanggan
        SET jenis='$jenis'
        WHERE id_jenis=$id
    ");

    if($update){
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
<title>Edit Jenis Pelanggan</title>
<style>
body{font-family:Arial;padding:30px;color:#34495e}
h1{border-bottom:3px solid #368b98;padding-bottom:15px}
input{width:300px;padding:11px;margin:10px 0 18px;border:1px solid #ccc;border-radius:5px}
button,a{background:#368b98;color:white;padding:11px 17px;border:0;border-radius:5px;text-decoration:none;cursor:pointer}
</style>
</head>
<body>

<h1>Edit Jenis Pelanggan</h1>

<form method="POST">
<label>Jenis Pelanggan</label><br>
<input type="text" name="jenis"
value="<?= htmlspecialchars($data['jenis']) ?>" required><br>

<button type="submit" name="update">Update</button>
<a href="jenis_pelanggan.php">Kembali</a>
</form>

</body>
</html>
