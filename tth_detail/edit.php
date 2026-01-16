<?php
include "../config/koneksi.php";

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

// AMBIL DATA DETAIL HADIAH
$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT DetailID, TTHNo, Jenis, Qty, Unit
    FROM `dbo.customertthdetail`
    WHERE DetailID = '$id'
"));

if (!$data) {
    die("Data hadiah tidak ditemukan");
}

$tthno = $data['TTHNo'];

// PROSES UPDATE
if (isset($_POST['simpan'])) {
    $jenis = $_POST['jenis'];
    $qty   = $_POST['qty'];

    $unit  = ($jenis == 'voucher') ? 'Lembar' : 'Buah';

    mysqli_query($conn, "
        UPDATE `dbo.customertthdetail`
        SET 
            Jenis = '$jenis',
            Qty   = '$qty',
            Unit  = '$unit'
        WHERE DetailID = '$id'
    ");

    header("Location: ../tth/detail.php?tthno=$tthno");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hadiah</title>

    <!-- DESIGN TIDAK DIUBAH -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .popup-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .popup-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .popup-header h5 {
            margin: 0;
            font-weight: 600;
            font-size: 20px;
        }

        .popup-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #f093fb;
            box-shadow: 0 0 0 0.2rem rgba(240, 147, 251, 0.25);
        }

        .form-control:disabled {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }

        .btn-group-custom {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-save {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            flex: 1;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(17, 153, 142, 0.4);
            color: white;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            flex: 1;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(108, 117, 125, 0.4);
            color: white;
        }

        .mb-3 {
            margin-bottom: 20px;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .input-icon .form-control,
        .input-icon .form-select {
            padding-left: 45px;
        }
    </style>
</head>

<body>
<div class="popup-container">
    <div class="popup-header">
        <i class="fas fa-edit"></i>
        <h5>Edit Hadiah</h5>
    </div>

    <div class="popup-body">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-gift"></i> Jenis Hadiah
                </label>
                <div class="input-icon">
                    <i class="fas fa-box"></i>
                    <select name="jenis" class="form-select" required>
                        <option value="emas" <?= $data['Jenis']=='emas'?'selected':'' ?>>Emas</option>
                        <option value="voucher" <?= $data['Jenis']=='voucher'?'selected':'' ?>>Voucher</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-hashtag"></i> Jumlah
                </label>
                <div class="input-icon">
                    <i class="fas fa-sort-numeric-up"></i>
                    <input type="number" name="qty" class="form-control"
                           value="<?= $data['Qty']; ?>" min="1" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-ruler"></i> Unit
                </label>
                <div class="input-icon">
                    <i class="fas fa-tag"></i>
                    <input type="text" class="form-control"
                           value="<?= $data['Unit']; ?>" disabled>
                </div>
            </div>

            <div class="btn-group-custom">
                <button type="submit" name="simpan" class="btn-save">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
                <a href="../tth/detail.php?tthno=<?= $tthno; ?>" class="btn-cancel">
                    <i class="fas fa-times me-2"></i>Batal
                </a>
            </div>

        </form>
    </div>
</div>
</body>
</html>
