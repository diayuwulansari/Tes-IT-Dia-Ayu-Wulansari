<?php
include "../config/koneksi.php";

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT TTHNo
    FROM `dbo.customertthdetail`
    WHERE DetailID = '$id'
"));

$tthno = $data['TTHNo'];

mysqli_query($conn, "
    DELETE FROM `dbo.customertthdetail`
    WHERE DetailID = '$id'
");

header("Location: ../tth/detail.php?tthno=$tthno");
exit;
