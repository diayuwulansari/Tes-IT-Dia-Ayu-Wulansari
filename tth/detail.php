<?php
include "../config/koneksi.php";

if (!isset($_GET['tthno'])) {
    die("TTH tidak ditemukan");
}

$tthno = $_GET['tthno'];

// ambil data customer
$header = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        tth.TTHNo,
        tth.CustID,
        c.Name,
        c.Address,
        c.PhoneNo,
        c.BranchCode
    FROM `dbo.customertth` tth
    JOIN `dbo.customer` c ON tth.CustID = c.CustID
    WHERE TTHNo = '$tthno'
"));

if (!$header) {
    die("Data TTH tidak ditemukan");
}

// AMBIL DETAIL HADIAH
$detail = mysqli_query($conn, "
    SELECT DetailID, Jenis, Qty, Unit
    FROM `dbo.customertthdetail`
    WHERE TTHNo = '$tthno'
");

// PROSES EDIT HADIAH
if (isset($_POST['simpan_edit'])) {
    $edit_id = $_POST['edit_id'];
    $jenis = $_POST['jenis'];
    $qty   = $_POST['qty'];
    $unit  = ($jenis == 'voucher') ? 'lembar' : 'buah';
    mysqli_query($conn, "
        UPDATE `dbo.customertthdetail`
        SET Jenis='$jenis', Qty='$qty', Unit='$unit'
        WHERE DetailID='$edit_id'
    ");
    header("Location: detail.php?tthno=$tthno");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail TTH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 0;
        }

        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 0;
            overflow: hidden;
        }

        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-section h2 {
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }

        .header-info {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 10px;
            font-weight: 500;
        }

        .breadcrumb-nav {
            padding: 20px 40px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .breadcrumb {
            margin: 0;
            background: transparent;
        }

        .breadcrumb-item a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-item.active {
            color: #6c757d;
        }

        .content-section {
            padding: 40px;
        }

        .info-card {
            background: #f8f9ff;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
        }

        .info-card h5 {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            min-width: 140px;
            font-weight: 600;
            color: #495057;
        }

        .info-value {
            color: #212529;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h5 {
            color: #667eea;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9ff;
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }

        .badge-qty {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-add {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(17, 153, 142, 0.4);
            color: white;
        }

        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-edit {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(240, 147, 251, 0.4);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4);
            color: white;
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            border: none;
            padding: 25px 30px;
        }

        .modal-header.edit-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #11998e;
            box-shadow: 0 0 0 0.2rem rgba(17, 153, 142, 0.25);
        }

        .form-control:disabled {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }

        .btn-submit {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(17, 153, 142, 0.4);
            color: white;
        }

        .btn-submit-edit {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .btn-submit-edit:hover {
            box-shadow: 0 8px 20px rgba(240, 147, 251, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .content-section {
                padding: 20px;
            }
            
            .header-section {
                padding: 20px;
            }

            .header-section h2 {
                font-size: 22px;
            }

            .info-row {
                flex-direction: column;
                gap: 5px;
            }

            .info-label {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
<div class="container mt-4 mb-4">
    <div class="main-container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data TTH</a></li>
                <li class="breadcrumb-item active">Detail TTH</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="header-section">
            <h2><i class="fas fa-file-invoice me-2"></i> Detail TTH</h2>
            <div class="header-info">
                <i class="fas fa-hashtag me-1"></i> <?= htmlspecialchars($header['TTHNo']); ?>
            </div>
        </div>

        <!-- Content -->
        <div class="content-section">
            <!-- Customer Info -->
            <div class="info-card">
                <h5><i class="fas fa-user-circle"></i> Informasi Customer</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Customer ID</div>
                            <div class="info-value"><?= htmlspecialchars($header['CustID']); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Nama Toko</div>
                            <div class="info-value"><?= htmlspecialchars($header['Name']); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Alamat</div>
                            <div class="info-value"><?= htmlspecialchars($header['Address']); ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">No. Telepon</div>
                            <div class="info-value"><?= htmlspecialchars($header['PhoneNo']); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Kode Cabang</div>
                            <div class="info-value"><?= htmlspecialchars($header['BranchCode']); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gift Table -->
            <div class="table-container">
                <div class="table-header">
                    <h5><i class="fas fa-gifts"></i> Daftar Hadiah</h5>
                    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahHadiah">
                        <i class="fas fa-plus me-2"></i>Tambah Hadiah
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Jenis Hadiah</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(mysqli_num_rows($detail) == 0) { ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p class="mb-0">Belum ada hadiah yang ditambahkan</p>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php while($d = mysqli_fetch_assoc($detail)) { ?>
                            <tr>
                                <td><i class="fas fa-gift me-2"></i><?= htmlspecialchars($d['Jenis']); ?></td>
                                <td>
                                    <span class="badge-qty">
                                        <?= htmlspecialchars($d['Qty']); ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($d['Unit']); ?></td>
                                <td>
                                    <button class="btn btn-edit btn-sm me-1" 
                                            onclick="editHadiah(<?= $d['DetailID']; ?>, '<?= htmlspecialchars($d['Jenis']); ?>', <?= $d['Qty']; ?>, '<?= htmlspecialchars($d['Unit']); ?>')">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <a href="../tth_detail/delete.php?id=<?= $d['DetailID']; ?>"
                                       onclick="return confirm('Hapus hadiah ini?')"
                                       class="btn btn-delete btn-sm">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <a href="index.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar TTH
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Hadiah -->
<div class="modal fade" id="modalTambahHadiah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-gift me-2"></i>Tambah Hadiah Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
                <form action="../tth_detail/tambah.php?tthno=<?= htmlspecialchars($header['TTHNo']); ?>" method="POST">
                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Jenis Hadiah</label>
                            <select name="jenis" id="jenis_tambah" class="form-select" required onchange="setUnitTambah()">
                                <option value="">-- Pilih Jenis Hadiah --</option>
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
                            <input type="text" id="unit_tambah" class="form-control" disabled>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Hadiah
                        </button>
                    </div>
                </form>

        </div>
    </div>
</div>

<!-- Modal Edit Hadiah -->
<div class="modal fade" id="modalEditHadiah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header edit-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Hadiah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="edit_id">

                    <div class="mb-3">
                        <label class="form-label">Jenis Hadiah</label>
                        <select name="jenis" id="edit_jenis" class="form-select" required>
                            <option value="emas">Emas</option>
                            <option value="voucher">Voucher</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="qty" id="edit_qty" class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Unit</label>
                        <input type="text" id="edit_unit" class="form-control" disabled>
                    </div>

                    <button type="submit" name="simpan_edit" class="btn btn-submit btn-submit-edit">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editHadiah(id, jenis, qty, unit) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_jenis').value = jenis.toLowerCase();
    document.getElementById('edit_qty').value = qty;
    document.getElementById('edit_unit').value = unit;
    
    var modal = new bootstrap.Modal(document.getElementById('modalEditHadiah'));
    modal.show();
}
</script>
</body>
</html>