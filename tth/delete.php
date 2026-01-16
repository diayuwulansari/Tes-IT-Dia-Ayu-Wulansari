<?php
include "../config/koneksi.php";

mysqli_query($conn, "
    DELETE FROM `dbo.customertth` WHERE id_tth = '$_GET[id]'
");

header("Location: index.php");
