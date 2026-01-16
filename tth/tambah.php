<?php
include "../config/koneksi.php";

// PROSES TAMBAH TTH
if (isset($_POST['simpan'])) {
    $tthno = $_POST['tthno'];
    $custid = $_POST['custid'];
    
    // Insert ke customertth
    mysqli_query($conn, "
        INSERT INTO `dbo.customertth` (TTHNo, CustID)
        VALUES ('$tthno', '$custid')
    ");
    
    // Insert detail hadiah jika ada
    if (isset($_POST['jenis']) && is_array($_POST['jenis'])) {
        foreach ($_POST['jenis'] as $index => $jenis) {
            if (!empty($jenis) && !empty($_POST['qty'][$index])) {
                $qty = $_POST['qty'][$index];
                $unit = ($jenis == 'voucher') ? 'Lembar' : 'Buah';
                
                mysqli_query($conn, "
                    INSERT INTO `dbo.customertthdetail` (TTHNo, Jenis, Qty, Unit)
                    VALUES ('$tthno', '$jenis', '$qty', '$unit')
                ");
            }
        }
    }
    
    header("Location: index.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT 
        tth.TTHNo,
        c.Name AS NamaToko,
        IFNULL(SUM(d.Qty), 0) AS TotalHadiah
    FROM `dbo.customertth` tth
    JOIN `dbo.customer` c ON tth.CustID = c.CustID
    LEFT JOIN `dbo.customertthdetail` d ON d.TTHNo = tth.TTHNo
    GROUP BY tth.TTHNo, c.Name
    ORDER BY tth.TTHNo DESC
");
if (!$query) {
    die(mysqli_error($conn));
}

// Query untuk dropdown customer di modal
$customers = mysqli_query($conn, "SELECT CustID, Name FROM `dbo.customer` ORDER BY Name");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data TTH</title>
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

        .btn-add {
            background: white;
            color: #667eea;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            color: #667eea;
        }

        .table-container {
            padding: 40px;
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

        .badge-hadiah {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-detail {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            border: none;
            padding: 25px 30px;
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
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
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

        .detail-section {
            background: #f8f9ff;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .detail-section h6 {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .btn-add-detail {
            background: #38ef7d;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-add-detail:hover {
            background: #11998e;
            color: white;
        }

        .detail-item {
            background: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #e9ecef;
        }

        .btn-remove-detail {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .table-container {
                padding: 20px;
                overflow-x: auto;
            }
            
            .header-section {
                padding: 20px;
            }

            .header-section h2 {
                font-size: 22px;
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
                <li class="breadcrumb-item active">Data TTH</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="header-section">
            <h2><i class="fas fa-file-invoice me-2"></i> Data TTH (Tanda Terima Hadiah)</h2>
            <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-2"></i>Tambah TTH
            </button>
        </div>

        <!-- Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode TTH</th>
                            <th>Nama Toko</th>
                            <th>Total Hadiah</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['TTHNo']) ?></strong></td>
                            <td><i class="fas fa-store me-2"></i><?= htmlspecialchars($row['NamaToko']) ?></td>
                            <td>
                                <span class="badge-hadiah">
                                    <i class="fas fa-gift me-1"></i><?= htmlspecialchars($row['TotalHadiah']) ?> Item
                                </span>
                            </td>
                            <td>
                                <a href="detail.php?tthno=<?= urlencode($row['TTHNo']) ?>"
                                   class="btn btn-detail btn-sm">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah TTH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-plus me-2"></i>Tambah TTH Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="formTTH">
                    <div class="mb-3">
                        <label for="tthno" class="form-label">Nomor TTH</label>
                        <input type="text" class="form-control" id="tthno" name="tthno" 
                               placeholder="Contoh: TTH001" required>
                    </div>
                    <div class="mb-3">
                        <label for="custid" class="form-label">Pilih Customer</label>
                        <select class="form-select" id="custid" name="custid" required>
                            <option value="">-- Pilih Customer --</option>
                            <?php while ($cust = mysqli_fetch_assoc($customers)) { ?>
                                <option value="<?= htmlspecialchars($cust['CustID']) ?>">
                                    <?= htmlspecialchars($cust['Name']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Detail Hadiah Section -->
                    <div class="detail-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6><i class="fas fa-gifts me-2"></i>Detail Hadiah</h6>
                            <button type="button" class="btn btn-add-detail" onclick="tambahDetail()">
                                <i class="fas fa-plus me-1"></i>Tambah Item
                            </button>
                        </div>
                        <div id="detailContainer">
                            <!-- Detail items akan ditambahkan di sini -->
                        </div>
                    </div>

                    <button type="submit" name="simpan" class="btn btn-submit">
                        <i class="fas fa-save me-2"></i>Simpan TTH
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let detailCount = 0;

function tambahDetail() {
    detailCount++;
    const container = document.getElementById('detailContainer');
    const detailItem = document.createElement('div');
    detailItem.className = 'detail-item';
    detailItem.id = 'detail-' + detailCount;
    detailItem.innerHTML = `
        <div class="row flex-grow-1 me-2">
            <div class="col-md-6 mb-2">
                <select class="form-select" name="jenis[]" required>
                    <option value="">-- Jenis Hadiah --</option>
                    <option value="emas">Emas</option>
                    <option value="voucher">Voucher</option>
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <input type="number" class="form-control" name="qty[]" 
                       placeholder="Qty" min="1" required>
            </div>
            <div class="col-md-3 mb-2">
                <input type="text" class="form-control" 
                       placeholder="Unit otomatis" disabled>
            </div>
        </div>
        <button type="button" class="btn btn-remove-detail" onclick="hapusDetail(${detailCount})">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(detailItem);
}

function hapusDetail(id) {
    const element = document.getElementById('detail-' + id);
    element.remove();
}

// Auto tambah 1 detail saat modal dibuka
document.getElementById('modalTambah').addEventListener('shown.bs.modal', function () {
    if (detailCount === 0) {
        tambahDetail();
    }
});
</script>
</body>
</html>