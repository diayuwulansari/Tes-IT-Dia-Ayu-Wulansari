<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $custid  = $_POST['CustID'];
    $name    = $_POST['Name'];
    $address = $_POST['Address'];
    $phone   = $_POST['PhoneNo'];

    mysqli_query($conn, "
        INSERT INTO `dbo.customer`
        (CustID, Name, Address, PhoneNo)
        VALUES
        ('$custid', '$name', '$address', '$phone')
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<div class="card shadow-sm">
<div class="card-header bg-primary text-white">
    Tambah Customer
</div>

<div class="card-body">
<form method="post">

<div class="mb-3">
    <label class="form-label">Cust ID</label>
    <input type="text" name="CustID" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Nama Toko</label>
    <input type="text" name="Name" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="Address" class="form-control" rows="3"></textarea>
</div>

<div class="mb-3">
    <label class="form-label">No. Telp</label>
    <input type="text" name="PhoneNo" class="form-control">
</div>

<button type="submit" name="simpan" class="btn btn-success">
    Simpan
</button>

<a href="index.php" class="btn btn-secondary">
    Kembali
</a>

</form>
</div>
</div>

</div>

</body>
</html>
