<?php
require "db.php";
requireLogin();
$u = user();

// Filters
$start = $_GET["start"] ?? "";
$end = $_GET["end"] ?? "";

$where = "";
$params = [];

if($start){
    $where .= " AND o.date_added >= :s";
    $params[":s"] = $start . " 00:00:00";
}
if($end){
    $where .= " AND o.date_added <= :e";
    $params[":e"] = $end . " 23:59:59";
}

$sql = "SELECT o.*, u.username FROM orders o 
LEFT JOIN users u ON o.created_by = u.id
WHERE 1 $where ORDER BY o.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<a href="pos.php" class="btn btn-secondary mb-3">⬅ Back</a>

<div class="card shadow-sm">
<div class="card-header"><b>Sales Report</b></div>
<div class="card-body">

<form class="row mb-3">
<div class="col-md-4">
<label>Start Date</label>
<input type="date" name="start" value="<?= $start ?>" class="form-control">
</div>
<div class="col-md-4">
<label>End Date</label>
<input type="date" name="end" value="<?= $end ?>" class="form-control">
</div>
<div class="col-md-4 d-flex align-items-end">
<button class="btn btn-primary me-2">Filter</button>
<a href="/dompdf/report_pdf.php?start=<?= $start ?>&end=<?= $end ?>" class="btn btn-danger" target="_blank">Export PDF</a>
</div>
</form>

<table class="table table-bordered">
<tr>
<th>ID</th><th>Date</th><th>Cashier</th><th>Total</th><th>Cash</th><th>Change</th>
</tr>

<?php 
$sum = 0;
foreach($orders as $o):
$sum += $o["total_amount"];
?>
<tr>
<td><?= $o["id"] ?></td>
<td><?= $o["date_added"] ?></td>
<td><?= $o["username"] ?></td>
<td><?= number_format($o["total_amount"],2) ?></td>
<td><?= number_format($o["cash_tendered"],2) ?></td>
<td><?= number_format($o["change_amount"],2) ?></td>
</tr>

<?php endforeach; ?>

<tr class="table-warning">
<td colspan="3"><b>Total Sales:</b></td>
<td colspan="3"><b><?= number_format($sum,2) ?> PHP</b></td>
</tr>

</table>

</div>
</div>
</div>

</body>
</html>
