<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_produk'];
    $harga = intval($_POST['harga']);

    if($nama != "" && $harga > 0){
        $query = "INSERT INTO produk(nama_produk,harga)
                  VALUES('$nama','$harga')";
        
        if(mysqli_query($conn, $query)){
            header("location:index.php");
            exit();
        } else {
            echo "Gagal: " . mysqli_error($conn);
        }
    } else {
        echo "Data tidak valid!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background: #f8f9fa; }
.card {
    border-radius: 15px;
}
</style>

</head>
<body>

<div class="container mt-5 col-md-5">
<div class="card shadow p-4">

<h4 class="fw-bold mb-3">Tambah Produk</h4>

<form method="post">
<input type="text" name="nama_produk" class="form-control mb-3" placeholder="Nama Produk" required>
<input type="number" name="harga" class="form-control mb-3" placeholder="Harga" required>

<button type="submit" name="simpan" class="btn btn-dark w-100">Simpan</button>
</form>

</div>
</div>

</body>
</html>