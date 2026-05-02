<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama_produk'];
    $harga = intval($_POST['harga']);

    mysqli_query($conn,"UPDATE produk SET
        nama_produk='$nama',
        harga='$harga'
        WHERE id='$id'");

    header("location:index.php");
}

if(isset($_POST['delete'])){
    mysqli_query($conn,"DELETE FROM produk WHERE id='$id'");
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background: #f8f9fa; }
.card { border-radius: 15px; }
</style>

</head>
<body>

<div class="container mt-5 col-md-5">
<div class="card shadow p-4">

<h4 class="fw-bold mb-3">Edit Produk</h4>

<form method="post">
<input type="text" name="nama_produk" value="<?= $d['nama_produk']; ?>" class="form-control mb-3">
<input type="number" name="harga" value="<?= $d['harga']; ?>" class="form-control mb-3">

<button name="update" class="btn btn-warning w-100 mb-2">Update</button>
<button name="delete" class="btn btn-danger w-100"
onclick="return confirm('Yakin hapus?')">Delete</button>
</form>

</div>
</div>

</body>
</html>