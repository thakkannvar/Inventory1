<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Issued Transaction</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<script type="text/javascript" src="js/master_function.js"></script>
<script type="text/javascript" src="js/datetimepicker.js"></script>

<style>
body { background:#e2cfa4; }
.popup-box{
width:700px;background:#f7f4ef;padding:25px;
margin:40px auto;border-radius:8px;border:1px solid #ccc;
box-shadow:0 0 15px rgba(0,0,0,0.2);
}
label{font-weight:600;}
.win{
position:relative;margin-left:220px;margin-top:80px;
width:calc(100% - 260px);min-height:600px;
background:rgba(246,244,239,0.98);
border:1px solid #bfb4a3;
box-shadow:0 6px 18px rgba(0,0,0,0.25);
border-radius:4px;padding-bottom:30px;
}
.btn-wood{
background:linear-gradient(#f0d7b0,#e2b282);
padding:6px 10px;font-weight:700;font-size:13px;
border-radius:3px;cursor:pointer;
border:1px solid rgba(0,0,0,0.12);
}
</style>

<!-- DATE CONVERSION SCRIPT -->
<script>
function convertDatesBeforeSubmit() {

function convert(dateStr) {
if (dateStr === "") return "";

let parts = dateStr.split("-");
let day = parts[0];
let mon = parts[1];
let year = parts[2];

let months = {
Jan:"01", Feb:"02", Mar:"03", Apr:"04",
May:"05", Jun:"06", Jul:"07", Aug:"08",
Sep:"09", Oct:"10", Nov:"11", Dec:"12"
};

return year + "-" + months[mon] + "-" + day;
}

document.getElementById("fromdate").value =
convert(document.getElementById("fromdate").value);

document.getElementById("todate").value =
convert(document.getElementById("todate").value);

return true;
}
</script>
</head>

<?php include("dbconnection.php"); ?>

<body>

<?php include("menu.php"); ?>
<?php include("header.php"); ?>

<div class="win">

<form method="post" action="receivedreport.php" onsubmit="return convertDatesBeforeSubmit();">

<div class="popup-box">

<h5 class="mb-3">Received Transaction</h5>

<div class="row mb-3">

<!-- FROM DATE -->
<div class="col-md-4">
<label>From Date</label>
<div class="d-flex align-items-center">
<input type="text" class="form-control" id="fromdate" name="fromdate" autocomplete="" lete="off">
&nbsp;
<a href="javascript:NewCal('fromdate','DDMMMYYYY',false,24)">
<img src="img/cal.gif" width="16" height="16" border="0">
</a>
</div>
</div>

<!-- TO DATE -->
<div class="col-md-4">
<label>To Date</label>
<div class="d-flex align-items-center">
<input type="text" class="form-control" id="todate" name="todate" autocomplete="off">
&nbsp;
<a href="javascript:NewCal('todate','DDMMMYYYY',false,24)">
<img src="img/cal.gif" width="16" height="16" border="0">
</a>
</div>
</div>

<!-- ITEM -->
<div class="col-md-4">
<label>Item Name</label>
<select id="itemid" name="itemid" class="form-select">
<option value="-1">-- Select Item --</option>
<?php
$qs122 = mysql_query("select * from db_itemmaster");
while ($sqsl22 = mysql_fetch_array($qs122)) {
echo "<option value='{$sqsl22['id']}--{$sqsl22['name']}'>
{$sqsl22['name']}
</option>";
}
?>
</select>
</div>

</div>

<div class="buttons-wrap" style="margin-left:40%;">
<button class="btn-wood" type="submit">View</button>
</div>

</div>
</form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>