
<?php
if (!isset($_SESSION)) {
    session_start();
}

include("dbconnection.php");

$fromdate = $_POST['fromdate'];
$todate   = $_POST['todate'];
$item_raw = $_POST['itemid'];

$item_arr = explode("--", $item_raw);
$itemid   = $item_arr[0];

$where = "`date` BETWEEN '$fromdate' AND '$todate'";

if ($itemid != "-1" && $itemid != "") {
    $where .= " AND item_id = '$itemid'";
}

$sql = mysql_query("SELECT * FROM db_receivedtransaction WHERE $where");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Received Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
<div class="card p-3">

<h3 class="text-center">Received Report</h3>

<table class="table table-bordered table-striped table-sm text-center">
<thead class="table-dark">
<tr>
    <th>Sl</th>
    <th>Date</th>
    <th>Item</th>
    <th>Quantity</th>
    <th>Model No</th>
    <th>Rate</th>
    <th>SR No</th>
    <th>Total Amount</th>
    <th>Supplier</th>
    <th>Manufacturer</th>
    <th>Warranty (Months)</th>
    <th>Due Date</th>
</tr>
</thead>

<tbody>
<?php
$sl = 1;

while ($row = mysql_fetch_array($sql)) {

    $date = date('d-m-Y', strtotime($row['date']));

    /* ✅ FETCH FROM TABLE */
    $item_name   = $row['item_name'];
    $qty         = $row['no_quantity'];
    $model       = $row['model_no'];
    $rate        = $row['rate'];
    $sr_no       = $row['sr_no'];
    $amount      = $row['total_amt'];
    $supplier    = $row['supplier'];
    $manufacturer= $row['manufacturer'];
    $warranty    = $row['warranty_month'];
    $due_date    = $row['due_date'];
?>
<tr>
    <td><?= $sl++ ?></td>
    <td><?= $date ?></td>
    <td><?= $item_name ?></td>
    <td><?= $qty ?></td>
    <td><?= $model ?></td>
    <td><?= $rate ?></td>
    <td><?= $sr_no ?></td>
    <td><?= $amount ?></td>
    <td><?= $supplier ?></td>
    <td><?= $manufacturer ?></td>
    <td><?= $warranty ?></td>
    <td><?= ($due_date!='') ? date('d-m-Y',strtotime($due_date)) : '' ?></td>
</tr>
<?php } ?>

<?php if (mysql_num_rows($sql) == 0) { ?>
<tr>
    <td colspan="12" class="text-danger fw-bold">No records found</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>
</body>
</html>

  
