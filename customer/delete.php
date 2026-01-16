<?php
include "../config/koneksi.php";

if (!isset($_GET['custid'])) {
    die("Customer tidak ditemukan");
}

$custid = $_GET['custid'];

mysqli_query($conn, "
    DELETE FROM `dbo.customer`
    WHERE CustID = '$custid'
");

header("Location: index.php");
exit;
