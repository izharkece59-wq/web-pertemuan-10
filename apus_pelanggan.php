
<?php
include 'koneksi.php';

if(!isset($_GET['id'])){
    die("ID pelanggan tidak ditemukan!");
}

$id=(int)$_GET['id'];

$query=mysqli_query($koneksi,"
    DELETE FROM pelanggan
    WHERE id_pelanggan=$id
");

if($query){
    header("Location: pelanggan.php");
    exit;
}else{
    die("Gagal menghapus: ".mysqli_error($koneksi));
}
?>
