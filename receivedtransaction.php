<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Received Transaction</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script type="text/javascript" src="js/master_function.js"></script>

    <style>
        body {
            background: #e2cfa4;  /* same background style */
        }

        .menu-bar {
            background: white;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: 600;
        }



        .menu-bar a {
            margin-right: 30px;
            text-decoration: none;
            color: black;
        }

        .menu-bar a:hover {
            color: brown;
        }

        .popup-box {
            width: 700px;
            background: #f7f4ef;
            padding: 25px;
            margin: 40px auto;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        label {
            font-weight: 600;
        }
        .win {
  position: relative;
  margin-left: 220px;     /* Space for sidebar */
  margin-top: 80px;       /* Space for header */
  width: calc(100% - 260px); /* Full width minus sidebar + padding */
  min-height: 600px;
  background: rgba(246,244,239,0.98);
  border: 1px solid #bfb4a3;
  box-shadow: 0 6px 18px rgba(0,0,0,0.25);
  border-radius: 4px;
  overflow: hidden;
  padding-bottom: 30px;
}

        .btn-custom {
            background: #d9b27a;
            border: 1px solid #b89462;
            font-weight: bold;
            margin-right: 6px;
            white-space: nowrap;
            padding: 3px 10px;
            font-size: 17px;
        }
        .action-buttons{
            white-space: nowrap;
        }

        .btn-wood {
      display:inline-block;
      border:1px solid rgba(0,0,0,0.12);
      background: linear-gradient(#f0d7b0, #e2b282);
      padding: 6px 8px;
      margin-right: 2px;
      min-width: 80px;
      font-weight:700;
      font-size:13px;
      border-radius:3px;
      box-shadow: 0 2px 0 rgba(0,0,0,0.08) inset, 0 2px 0 rgba(0,0,0,0.06);
      cursor:pointer;
    }

    .btn-wood:active { transform: translateY(1px); }
    .btn-wood.disabled { opacity:0.5; pointer-events:none; }

    /* small spacing same as screenshot */
    .buttons-wrap { display:flex; flex-wrap:wrap; gap:6px 10px; align-items:center; }
    </style>
</head>

<body>
<form method="post" enctype="multipart/form-data"  name="senddata" id="senddata">
    <!-- TOP MENU -->
   <!--  <div class="menu-bar">
        <a href="#">Masters</a>
        <a href="#">Transactions</a>
        <a href="#">Reports</a>
       <a style="margin-left:auto;color:#b33">Exit</a>
    </div> -->
    <?php include("menu.php"); ?>
  <?php include("header.php"); ?>

    <!-- POPUP FORM BOX -->
    <div class="popup-box">

        <h5 class="mb-3">Received Transaction</h5>

       

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>TrNo</label>
                    <select id="id" name="id" class="form-select" disabled="disabled" onchange='getdata();'>
            <option value="-1">-- Select TrNo --</option>
          <?php
           include("dbconnection.php");
               $qs1=mysql_query("select * from db_receivedtransaction");
      
              while ($sqsl=mysql_fetch_array($qs1)) 
              {

                  $sid=$sqsl['tr_no'];
                  $date=$sqsl['date'];
                  $item_name=$sqsl['item_name'];
                  $qty=$sqsl['no_quatity'];
                  $model_no=$sqsl['model_no'];
                  $rate=$sqsl['rate'];
                  $sr_no=$sqsl['sr_no'];
                  $amount=$sqsl['total_amt'];
                  $supplier=$sqsl['supplier'];
                  $manufacturer=$sqsl['manufacturer'];
                  $warranty=$sqsl['warranty_month'];
                  $due=$sqsl['due_date'];


                  ?>
                  <option value='<?php echo $sid;?>'><?php echo $sid;?>--<?php echo $item_name;?></option>
                  <?
              }
              ?>
          </select>
                </div>
                <div class="col-md-6">
                    <label>Date</label>
                    <input type="date" value="<?php echo date('Y-m-01'); ?>" class="form-control" id="dateid" name="dateid">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Item Name</label>
                   <!--  <input type="text" class="form-control" id="itemid" name="itemid" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
                   <select id="itemid" name="itemid" class="form-select" disabled="disabled">
                      <option value="-1">-- Select Item --</option>
                          <?php
                          $qs122=mysql_query("select * from db_itemmaster");

                          while ($sqsl22=mysql_fetch_array($qs122)) 
                          {
                              $id=$sqsl22['id'];
                              $name=$sqsl22['name'];
                               ?>
                              <option value="<?php echo $id."--".$name;?>"><?php echo $name;?></option>
                              <?
                          }
                          ?>
                      
                    </select>
                </div>
                <div class="col-md-6">
                    <label>No of Qty</label>
                    <input type="text" class="form-control" id="qtyid" name="qtyid"  onkeyup='calamt()' disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Model No.</label>
                    <input type="text" class="form-control" id="modelid" name="modelid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Rate</label>
                    <input type="text" class="form-control" id="rateid" name="rateid" onkeyup='calamt()'  disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>SR. No.</label>
                    <input type="file" class="form-control" id="file" name="file"  >
                </div>
                <div class="col-md-6">
                    <label>Total Amt</label>
                    <input type="text" class="form-control" id="amountid" name="amountid" onfocus='calamt()' disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Supplier</label>
                    <!-- <input type="text" class="form-control" id="Supplierid" name="Supplierid" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
                     <select id="Supplierid" name="Supplierid" class="form-select"  disabled="disabled">
                      <option value="-1">-- Select Supplier --</option>
                          <?php
                          $qs122=mysql_query("select * from db_supplier");

                          while ($sqsl22=mysql_fetch_array($qs122)) 
                          {
                              $id=$sqsl22['id'];
                              $name=$sqsl22['supplier_name'];
                               ?>
                              <option value="<?php echo $id."--".$name;?>"><?php echo $name;?></option>
                              <?
                          }
                          ?>
                      
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Manufacturer</label>
                    <input type="text" class="form-control" id="Manufacturerid" name="Manufacturerid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
            </div>

            <div class="row mb-3">
               <div class="col-md-6">
  <label>Warranty in Months</label>
  <input type="number"
         class="form-control"
         id="warrantyid"
         onkeyup="caldue()">
</div>

                <div class="col-md-6">
                    <label>Due Date</label>
                    <input type="date" value="<?php echo date('Y-m-01'); ?>" class="form-control" id="dueid" name="dueid" >
                </div>
            </div>
          <input type="hidden" name="modifybit" id="modifybit" value="0">
            <!-- ACTION BUTTONS -->
           <!--  <div class="mt-3">
          <button class="btn-wood" id="new" onclick="newdetails();">NEW</button>
          <button class="btn-wood" id="save" onclick="savedetails();" disabled="disabled">SAVE</button>
          <button class="btn-wood" id="edit" onclick="editdetails();" disabled="disabled">MODIFY</button>
          <button class="btn-wood" id="search" onclick="searchdetails();" >SEARCH</button>
          <button class="btn-wood" id="close" >CLOSE</button>
          <button class="btn-wood" id="cancel" onclick="canceldetails();">CANCEL</button>
           <button class="btn-wood" id="delete" onclick="deletedetails();" disabled="disabled">DELETE</button>
            </div> -->

             <div class="buttons-wrap">
            <button class="btn-wood" id="new" onclick="adddetails();">NEW</button>
          <button class="btn-wood" id="save" onclick="savedetails();" disabled="disabled">SAVE</button>
          <button class="btn-wood" id="edit" onclick="editdetails();" disabled="disabled">MODIFY</button>
          <button class="btn-wood" id="search" onclick="searchdetails();" >SEARCH</button>
          <button class="btn-wood" id="close" onclick="closedetails()">CLOSE</button>
          <button class="btn-wood" id="cancel" onclick="canceldetails();">CANCEL</button>
           <button class="btn-wood" id="delete" onclick="deletedetails();" disabled="disabled">DELETE</button>

        </div>
            </div>

        
    </div>
<script src="js/receivedtransaction.js"></script>
</form>
</body>
</html>
