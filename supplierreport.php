<?php
    if(!isset($_SESSION))
        {
          session_start();
        }
include("dbconnection.php");

// ---- Fetch all saved pickup records ----

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="card" ><center>
    <h3>supplier Master Report</h3>

    <table class="table table-bordered table-striped" style="border:1px solid dotted; width: 30%; align-items: center; ">
       
            <tr>
                <th style="text-align: center;">ID</th>
                <th style="text-align: center;">Supplier Name</th>
               
                
            </tr>
        </thead>
        <tbody>
<?php
$sql=mysql_query("select * from db_supplier");



      $sr_no=1;
        while($row=mysql_fetch_array($sql))
        {
            $gsid=$row['id'];
            $gsname=$row['supplier_name'];
            
        


?>
<tr>
<td style="text-align: center;"><?php echo $sr_no?></td>
<td style="text-align: left;"><?php echo $gsname?> </td>

</tr>
<?php

$sr_no++;
}

?>
         </tbody>
    </table>


    
</div></center>
</body>
    </html>