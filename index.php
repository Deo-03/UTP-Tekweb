<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>VisionOptic</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f8f9fa;
    font-family: 'Segoe UI', sans-serif;
}

.card {
    border: none;
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.navbar {
    border-radius: 0 0 15px 15px;
}

.btn-custom {
    border-radius: 10px;
}
</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-4 py-3">
    <span class="navbar-brand fw-bold">👓 VisionOptic</span>
    <a href="create.php" class="btn btn-light btn-sm btn-custom">+ Tambah</a>
</nav>

<div class="container mt-4">

<h3 class="mb-4 fw-bold">Daftar Produk</h3>

<div class="row">
<?php
$query=mysqli_query($conn,"SELECT * FROM produk");
while($data=mysqli_fetch_array($query)){
?>
<div class="col-md-4">
<div class="card p-3 mb-4 shadow-sm">

<h5 class="fw-bold"><?= $data['nama_produk']; ?></h5>
<p class="text-muted mb-2">Harga</p>
<h6 class="fw-bold text-dark">Rp <?= number_format($data['harga']); ?></h6>

<a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-warning btn-sm mt-2 btn-custom">Edit</a>

</div>
</div>
<?php } ?>
</div>

</div>

</body>
</html>