<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rereceived Transaction</title>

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
        win {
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

    <!-- TOP MENU -->
   <!--  <div class="menu-bar">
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
               $qs1=mysql_query("select * from db_rereceived");
      
              while ($sqsl=mysql_fetch_array($qs1)) 
              {

                  $sid=$sqsl['tr_no'];
                  $date=$sqsl['date'];
                  $name=$sqsl['name'];
                  $region=$sqsl['region'];
                  $model_no=$sqsl['model_no'];
                  $issued_to=$sqsl['issued_to'];
                  $sr_no=$sqsl['sr_no'];
                  $branch=$sqsl['branch'];
                  $description=$sqsl['description'];
                  $server=$sqsl['server'];
                  $no_qty=$sqsl['no_qty'];
                  $warranty_month=$sqsl['warranty_month'];
                  $warranty_dl=$sqsl['warranty_dl'];
                  


                  ?>
                  <option value='<?php echo $sid;?>'><?php echo $sid;?>--<?php echo $name;?></option>
                  <?
              }
              ?>
          </select>
                </div>
                <div class="col-md-6">
                    <label>Date</label>
                    <input type="date" value="<?php echo date('Y-m-01'); ?>" class="form-control" id="date" name="date" disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Item Name</label>
                    <!-- <input type="text" class="form-control" id="item" name="item" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
                     <select id="item" name="item" class="form-select" disabled="disabled">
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
                   <!--  <input type="text" class="form-control" id="region" name="region" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
                      <select id="region" name="region" class="form-select" disabled="disabled">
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
                    <label>Model No.</label>
                    <input type="text" class="form-control" id="model" name="model" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Issued To</label>
                    <input type="text" class="form-control" id="issued" name="issued" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>SR. No.</label>
                    <input type="text" class="form-control" id="sr" name="sr" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Branch</label>
                  <!--   <input type="text" class="form-control" id="branch" name="branch" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->
                      <select id="branch" name="branch" class="form-select" disabled="disabled">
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
                    <label>Description</label>
                     <textarea type="text" style="height: 80px;" placeholder="Enter a Description" class="form-control" id="description" name="description" onkeypress='ValidateAlpha(event)' disabled="disabled"></textarea>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Server/Client</label>
                    <input type="text" class="form-control" id="server" name="server" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>No. of Qty</label>
                    <input type="text" class="form-control" id="qtyid" name="qtyid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div></div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Warranty In Months</label>
                    <input type="text" class="form-control" id="warrantyid" name="warrantyid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Warranty Due DL</label>
                    <input type="date" value="<?php echo date('Y-m-01'); ?>" class="form-control" id="warrantydl" name="warrantydl" >
                </div>

            
            </div>
            <br>
 <input type="hidden" name="modifybit" id="modifybit" value="0">
            <!-- ACTION BUTTONS -->
           <!--  <div class="mt-3">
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
   <script src="js/rerecieved.js"></script>
</body>
</html>