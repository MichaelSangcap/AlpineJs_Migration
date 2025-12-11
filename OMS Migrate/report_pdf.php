<?php
require "db.php";
requireLogin();
require __DIR__ . "/dompdf/autoload.inc.php";

use Dompdf\Dompdf;

$start = $_GET["start"] ?? "";
$end = $_GET["end"] ?? "";

$where = "";
$params = [];

if($start){
    $where .= " AND o.date_added >= :s";
    $params[":s"] = $start." 00:00:00";
}
if($end){
    $where .= " AND o.date_added <= :e";
    $params[":e"] = $end." 23:59:59";
}

$sql = "SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.created_by = u.id WHERE 1 $where ORDER BY o.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

$total = 0;
$html = "<h2>Sales Report</h2>";
$html .= "<p>Period: $start to $end</p>";
$html .= "<table border='1' width='100%' cellpadding='5'>
<tr><th>ID</th><th>Date</th><th>Cashier</th><th>Total</th><th>Cash</th><th>Change</th></tr>";

foreach($data as $r){
    $total += $r["total_amount"];
    $html .= "<tr>
    <td>{$r['id']}</td>
    <td>{$r['date_added']}</td>
    <td>{$r['username']}</td>
    <td>{$r['total_amount']}</td>
    <td>{$r['cash_tendered']}</td>
    <td>{$r['change_amount']}</td>
    </tr>";
}

$html .= "<tr><td colspan='3'><b>Total Sales</b></td><td colspan='3'><b>$total PHP</b></td></tr>";
$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4","portrait");
$dompdf->render();
$dompdf->stream("sales_report.pdf", ["Attachment"=>false]);
