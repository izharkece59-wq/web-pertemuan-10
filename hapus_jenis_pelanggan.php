
<?php
include 'koneksi.php';

if(!isset($_GET['id'])){
    die("ID tidak ditemukan!");
}

$id=(int)$_GET['id'];

$query=mysqli_query($koneksi,"
    DELETE FROM jenis_pelanggan
    WHERE id_jenis=$id
");

if($query){
    header("Location: jenis_pelanggan.php");
    exit;
}else{
    die("Gagal menghapus: ".mysqli_error($koneksi));
}
?>
