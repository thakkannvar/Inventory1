<?php
if (!isset($_SESSION)) {
    session_start();
}

include("dbconnection.php");

/* ======================
   GET FORM VALUES
====================== */

$fromdate = $_POST['fromdate'];
$todate   = $_POST['todate'];
$item_raw = $_POST['itemid'];

/* ======================
   EXTRACT ITEM ID
====================== */

$item_arr = explode("--", $item_raw);
$itemid   = $item_arr[0];

/* ======================
   BUILD WHERE CONDITION
====================== */

$where = "`date` >= '$fromdate' AND `date` <= '$todate'";

if ($itemid != "-1" && $itemid != "") {
    $where .= " AND item_id = '$itemid'";
}

/* ======================
   FINAL QUERY
====================== */

$sql = mysql_query("SELECT * FROM db_issuedtransaction WHERE $where");

// DEBUG (optional)
// echo "SELECT * FROM db_issuedtransaction WHERE $where";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Issued Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
<div class="card p-3">

<h3 class="text-center mb-3">Issued Report</h3>

<table class="table table-bordered table-striped table-sm text-center">
    <thead class="table-dark">
        <tr>
            <th>Sl No</th>
            <th>Date</th>
            <th>Item Name</th>
            <th>No Qty</th>
            <th>Model No</th>
            <th>Issued To</th>
            <th>Sr No</th>
            <th>Description</th>
            <th>Manufacturer</th>
            <th>Issued Qty</th>
            <th>Warranty Due Dt</th>
            <th>Balance Stock</th>
            <th>Server / Client</th>
            <th>Closing Stock</th>
        </tr>
    </thead>

    <tbody>
<?php
$sr_no = 1;

if (mysql_num_rows($sql) > 0) {

    while ($row = mysql_fetch_array($sql)) {

        $gsdate = date('d-m-Y', strtotime($row['date']));
        $wdate  = date('d-m-Y', strtotime($row['warranty_dl']));
?>
        <tr>
            <td><?= $sr_no ?></td>
            <td><?= $gsdate ?></td>
            <td><?= $row['item_name'] ?></td>
            <td><?= $row['no_qty'] ?></td>
            <td><?= $row['model_no'] ?></td>
            <td><?= $row['issued_to'] ?></td>
            <td><?= $row['sr_no'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['manufacturer'] ?></td>
            <td><?= $row['issued_qty'] ?></td>
            <td><?= $wdate ?></td>
            <td><?= $row['balance_stock'] ?></td>
            <td><?= $row['server'] ?></td>
            <td><?= $row['closing_stock'] ?></td>
        </tr>
<?php
        $sr_no++;
    }

} else {
    echo "<tr><td colspan='14' class='text-center text-danger'>No records found</td></tr>";
}
?>
    </tbody>
</table>

</div>
</div>

</body>
</html>