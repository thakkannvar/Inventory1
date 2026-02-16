<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re Issued</title>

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

        .btn-custom {
            background: #d9b27a;
            border: 1px solid #b89462;
            font-weight: bold;
            margin-right: 4px;
            white-space: nowrap;
            padding: 3px 10px;
            font-size: 17px;
        }
        .action-buttons{
            white-space: nowrap;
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

    <!-- TOP MENU -->
    <!-- <div class="menu-bar">
        <a href="#">Masters</a>
        <a href="#">Transactions</a>
        <a href="#">Reports</a>
       <a style="margin-left:auto;color:#b33">Exit</a>
    </div> -->
    <?php include("menu.php"); ?>
  <?php include("header.php"); ?>
   <div class="win">

    <!-- POPUP FORM BOX -->
    <div class="popup-box">

        <h5 class="mb-3">Item Details</h5>

  

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>TrNo</label>
                      <select id="id" name="id" class="form-select" disabled="disabled" onchange='getdata();'>
            <option value="-1">-- Select TrNo --</option>
          <?php
           include("dbconnection.php");
               $qs1=mysql_query("select * from db_reisssued");
      
              while ($sqsl=mysql_fetch_array($qs1)) 
              {

                  $sid=$sqsl['tr_no'];
                  $date=$sqsl['date'];
                  $name=$sqsl['name'];
                  $region=$sqsl['region'];
                  $sr=$sqsl['sr_no'];
                  $issued_to=$sqsl['issued_to'];
                  $Manufacturer=$sqsl['Manufacturer'];
                  $branch=$sqsl['branch'];
                  $model=$sqsl['model_no'];
                  $description=$sqsl['description'];
                  $server=$sqsl['server'];
                  $no=$sqsl['no_qty'];
                  $warranty=$sqsl['warranty_month'];
                  $warranty_dl=$sqsl['warranty_dl'];
                  $issued=$sqsl['issued_qty'];
                  $closing=$sqsl['closing_stock'];


                  ?>
                  <option value='<?php echo $sid;?>'><?php echo $sid;?>--<?php echo $name;?></option>
                  <?
              }
              ?>
          </select>
                </div>
                <div class="col-md-6">
                    <label>Date</label>
                    <input type="date" value="<?php echo date('Y-m-01'); ?>" class="form-control" id="dateid" class="dateid" disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Item Name</label>
                    <!-- <input type="text" class="form-control" id="itemid" class="itemid" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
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
                    <label>Region</label>
                   <!--  <input type="text" class="form-control" id="regionid" class="regionid" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
                     <select id="regionid" name="regionid" class="form-select" disabled="disabled">
                      <option value="-1">-- Select Region --</option>
                          <?php
                          $qs1=mysql_query("select region_name from db_branchmaster");

                          while ($sqsl=mysql_fetch_array($qs1)) 
                          {
                              $region_name=$sqsl['region_name'];
                               ?>
                              <option value="<?php echo $region_name;?>"><?php echo $region_name;?></option>
                              <?
                          }
                          ?>
                      
                    </select>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>SR. No.</label>
                    <input type="text" class="form-control" id="srid" class="srid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Issued To</label>
                    <input type="text" class="form-control" id="issuedid" class="issuedid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Manufacturer</label>
                    <input type="text" class="form-control" id="Manufacturerid" name="Manufacturerid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Branch</label>
                   <!--  <input type="text" class="form-control" id="branchid" name="branchid" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
                     <select id="branchid" name="branchid" class="form-select" disabled="disabled">
                      <option value="-1">-- Select Branch --</option>
                          <?php
                          $qs11=mysql_query("select branch_name from db_branchmaster");

                          while ($sqs11=mysql_fetch_array($qs11)) 
                          {
                              $branch_name=$sqs11['branch_name'];
                               ?>
                              <option value="<?php echo $branch_name;?>"><?php echo $branch_name;?></option>
                              <?
                          }
                          ?>
                      
                    </select>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Model No</label>
                    <input type="text" class="form-control" id="modelid" name="modelid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Description</label>
                 <!--    <input type="text" style="height: 60px;" placeholder="Enter a Description" class="form-control" > -->
                 <textarea type="text" style="height: 80px;" placeholder="Enter a Description" class="form-control" id="descriptionid" name="descriptionid" onkeypress='ValidateAlpha(event)' disabled="disabled"></textarea>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Server/Client</label>
                    <input type="text" class="form-control" id="Serverid" class="Serverid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>No. of Qty</label>
                    <input type="text" class="form-control" id="qtyid" class="qtyid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div></div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Warranty In Months</label>
                    <input type="text" class="form-control" id="warrantyid" class="warrantyid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Warranty Due DL</label>
                    <input type="date" value="<?php echo date('Y-m-01'); ?>" class="form-control" id="warrantydlid" name="warrantydlid" disabled="disabled">
                </div></div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Issued Qty</label>
                    <input type="text" class="form-control" id="issuedqtyid" name="issuedqtyid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Closing Stock</label>
                    <input type="text" class="form-control" id="closingid" name="closingid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
            </div>

           <input type="hidden" name="modifybit" id="modifybit" value="0">
             <!-- <div class="mt-2">
          <button class="btn-wood" id="new" onclick="adddetails();">NEW</button>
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
          <button class="btn-wood" id="close"  onclick="closedetails()">CLOSE</button>
          <button class="btn-wood" id="cancel" onclick="canceldetails();">CANCEL</button>
           <button class="btn-wood" id="delete" onclick="deletedetails();" disabled="disabled">DELETE</button>

        </div>

       
    </div>
<script src="js/reissued.js"></script>
</body>
</html>