<?php
include "../config/koneksi.php";

// BASE URL OTOMATIS (ANTI 404)
$baseUrl = dirname(dirname($_SERVER['SCRIPT_NAME']));

// VALIDASI PARAMETER
if (!isset($_GET['tthno']) || $_GET['tthno'] == '') {
    die("TTH tidak ditemukan");
}

$tthno = $_GET['tthno'];

// PROSES SIMPAN HADIAH
if (isset($_POST['simpan'])) {
    $jenis = $_POST['jenis'];
    $qty   = $_POST['qty'];
    $unit  = ($jenis === 'voucher') ? 'Lembar' : 'Buah';

    $insert = mysqli_query($conn, "
        INSERT INTO `dbo.customertthdetail`
        (TTHNo, Jenis, Qty, Unit)
        VALUES
        ('$tthno', '$jenis', '$qty', '$unit')
    ");

    if (!$insert) {
        die(mysqli_error($conn));
    }

    header("Location: $baseUrl/tth/detail.php?tthno=$tthno");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Hadiah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white fw-bold">
            Tambah Hadiah
        </div>
        <div class="card-body">

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Jenis Hadiah</label>
                    <select name="jenis" id="jenis" class="form-select" required onchange="setUnit()">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="emas">Emas</option>
                        <option value="voucher">Voucher</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="qty" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" id="unit" class="form-control" disabled>
                </div>

                <button type="submit" name="simpan" class="btn btn-success">
                    Simpan
                </button>

                <a href="<?= $baseUrl; ?>/tth/detail.php?tthno=<?= htmlspecialchars($tthno); ?>"
                   class="btn btn-secondary">
                    Batal
                </a>
            </form>

        </div>
    </div>
</div>

<script>
function setUnit() {
    const jenis = document.getElementById('jenis').value;
    const unit  = document.getElementById('unit');

    if (jenis === 'emas') {
        unit.value = 'Buah';
    } else if (jenis === 'voucher') {
        unit.value = 'Lembar';
    } else {
        unit.value = '';
    }
}
</script>
</body>
</html>
