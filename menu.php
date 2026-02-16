<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Branch Master</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script type="text/javascript" src="js/master_function.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/4.5.10-0/css/ionicons.min.css">


  <script>
function toggleMasterMenu() {
  let sub = document.getElementById("master-submenu");

  if (sub.style.display === "block") {
    sub.style.display = "none";  
  } else {
    sub.style.display = "block";
  }
}

function toggleTransactionMenu() {
  let sub = document.getElementById("transaction-submenu");

  if (sub.style.display === "block") {
    sub.style.display = "none";  
  } else {
    sub.style.display = "block";
  }
}

function toggleReportMenu() {
  let sub = document.getElementById("report-submenu");

  if (sub.style.display === "block") {
    sub.style.display = "none";  
  } else {
    sub.style.display = "block";
  }
}


</script>

<style>
  /* Vertical sidebar menu */
/*.menu-bar {
  position: fixed;
  left: 0;
  top: 0;
  width:250px;
  height: 100vh;
  background: #f4e7c3;
  border-right: 2px solid #c5b28a;
  padding-top: 20px;

  display: flex;
  flex-direction: column;
  gap: 20px;
  padding-left: 20px;

  font-size: 16px;
}

*/

  .menu-bar {
    position: fixed;
    left: 0;
    top: 0;
    width: 250px;
    height: 100vh;
    background: #f4e7c3;
    border-right: 2px solid #c5b28a;
    padding: 25px 20px;
    display: flex;
    flex-direction: column;
    font-size: 16px;
}
.menu-bar a {
  color: #2b2b2b;
  font-weight: bold;
  text-decoration: none;
  cursor: pointer;
}

.menu-bar .exit {
  margin-top: auto;
  color: #b33;
}

/* Push window to the right so menu doesn't overlap */
.win {
  margin-left: 300px;
}

/*.submenu {
  display: none;
  flex-direction: column;
  padding-left: 20px;
  gap: 10px;
}
*/
/* Submenu links */
/*.submenu a {
  font-size: 15px;
  font-weight: 500;
  color: #444;
  text-decoration: none;
}

*/
.submenu {
    display: none;
    padding-left: 10px;
    margin-bottom: 15px;
}

.submenu ul {
    padding-left: 10px;
}

.submenu a {
    display: block;
    padding: 6px 5px;
    color: #333;
    text-decoration: none;
    border-left: 3px solid transparent;
}

/*.menu-item {
  cursor: pointer;
  font-weight: bold;
}
..menu-item {
  cursor: pointer;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-right: 15px;           
}
.menu-item h5 i{
  margin-left: 50px;
  font-size: 20px;
}
.menu-item i {
  font-size: 18px;
}*/

/*#tran h5 i{
  margin-left: 40px;
}*/

.menu-item i {
    font-size: 18px;
    margin-left: 10px;
}

.menu-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    /*padding: 10px 10px;*/
    margin-bottom: 12px;
    font-weight: bold;
  
}


</style>
<div class="menu-bar">

  <!-- MASTER MENU -->
  <div class="menu-item" onclick="toggleMasterMenu()">
    <h5 >Master <i class="fa fa-angle-right"></i></h5>
  </div>

  <!-- SUBMENU (HIDDEN BY DEFAULT) -->
  <div id="master-submenu" class="submenu">
        <ul class="treeview-menu">
    <li><a href="branchmaster.php">Branch Master </a></li>
    <li><a href="itemmaster.php">Item Master</a></li>
    <li><a href="manufacturer.php">Manufacturer Master</a></li>
    <li><a href="supplier.php">Supplier Master</a></li>
  </ul> 
    <!-- <a href="customermaster.php">Customer Master</a> -->
  </div>

  <div class="menu-item" onclick="toggleTransactionMenu()">
    <h5>Transaction <i class="fa fa-angle-right"></i></h5>
  </div>

  <div id="transaction-submenu" class="submenu">
     <ul class="treeview-menu">
     <li><a href="issuedtransaction.php">Issued Transaction</a></li>
    <li> <a href="reissued.php">Reissued Transaction</a></li>
     <li><a href="return.php">Return Transaction</a></li>
     <li><a href="rerecieved.php">Rereceived Transaction</a></li>
     <li><a href="returnreceipt.php">Returnreceipt Transaction</a></li>
     <li><a href="receivedtransaction.php">Received Transaction</a></li>
   </ul>
  </div>

  
  <div class="menu-item" onclick="toggleReportMenu()">
    <h5>Report <i class="fa fa-angle-right"></i></h5>
  </div>
   <div id="report-submenu" class="submenu">
     <ul class="treeview-menu">
     <li><a href="itemreport.php">Item Master Report</a></li>
    <li> <a href="supplierreport.php">Supplier Report Transaction</a></li>
    <li> <a href="issuedreport1.php">Issued Report Transaction</a></li>
    <li> <a href="receivedreport1.php">Received Report Transaction</a></li>
   
    
   </ul>
  </div>
  <div id="report-submenu" class="submenu">

  </div>

  <!-- <a>Report <i class="fa fa-angle-right"></i></a> -->
  <a class="exit">Exit</a>

</div> 
</head>
<body>
  </body>
</html>
