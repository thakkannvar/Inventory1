<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issued Transaction</title>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="css/jquery.autocomplete.css" type="text/css" rel="stylesheet">
    <script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="js/jquerymigrate.js"></script>
    <script type="text/javascript" src="js/jquery.autocomplete.js"></script>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- <script type="text/javascript" src="js/master_function.js"></script> -->
<!-- <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
 -->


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
          margin-left: 220px;     
          margin-top: 80px;       
         width: calc(100% - 260px); 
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
<?
include("dbconnection.php");
?>
<body>

    <!-- TOP MENU -->
    <!-- <div class="menu-bar">
        <a href="#">Masters</a>
        <a href="#">Transactions</a>
        <a href="#">Reports</a>
       <a style="margin-left:auto;color:#b33">Exit</a>
    </div>


 -->
    <!-- POPUP FORM BOX -->
    <?php include("menu.php"); ?>
  <?php include("header.php"); ?>
   <div class="win">
    <div class="popup-box">

        <h5 class="mb-3">Issued Transaction</h5>

        
            <div class="row mb-2">
                <div class="col-md-6">
                    <label>TrNo</label>
                      <select id="id" name="id" class="form-select" disabled="disabled" onchange='getdata1();'>
            <option value="-1">-- Select TrNo --</option>
          <?php
               $qs1=mysql_query("select tr_no,item_name from db_issuedtransaction");
             
      
              while ($sqsl=mysql_fetch_array($qs1)) 
              {

                  $sid=$sqsl['tr_no'];  
                  $date=$sqsl['date'];
                  $item_name=$sqsl['item_name'];
                  ?>
                  <option value='<?php echo $sid;?>'><?php echo $item_name;?></option>
                  <?
              }
              ?>
          </select>
                </div>
                <div class="col-md-6">
                    <label>Date</label>
                    <input type="date" class="form-control" id="dateid" name="dateid" disabled="disabled" value="<?php echo date('Y-m-01'); ?>">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Item Name</label>
                  
                    <select id="itemid" name="itemid" class="form-select" onchange="getdata()" disabled="disabled">
                      <option value="-1">-- Select Item --</option>
                          <?php
                          $qs122=mysql_query("select * from db_receivedtransaction");

                          while ($sqsl22=mysql_fetch_array($qs122)) 
                          {
                            
                              $sid=$sqsl22['tr_no'];  
                  $date=$sqsl22['date'];
                  $item_name=$sqsl22['item_name'];
                               ?>
                              <option value="<?php echo $sid;?>"><?php echo $item_name;?></option>
                              <?
                          }
                          ?>
                      
                    </select>
                </div>
                <div class="col-md-6">
                    <label>No of Qty</label>
                    <input type="text" class="form-control" id="qtyid" name="qtyid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Model No.</label>
                    <input type="text" class="form-control"  id="modelid" name="modelid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
                <div class="col-md-6">
                    <label>Issued To</label>
                    <input type="text" class="form-control"  id="issuedid" name="Issuedid" onkeypress='ValidateAlpha(event)' disabled="disabled" >
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>SR. No.</label>
                   

                    
                       <input type="text"
       class="form-control"
       name="srid"
       id="srid"
       onclick="load('srid','issuedtransaction_ajax.php?oper=searchc');"
       autocomplete="off" />

                </div>
                <div class="col-md-6">
                    <label>Description</label>
                     <textarea type="text" style="height: 80px;" placeholder="Enter a Description" class="form-control" id="descriptionid" name="descriptionid" onkeypress='ValidateAlpha(event)' disabled="disabled"></textarea>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Manufacturer</label>
                    <input type="text" class="form-control" id="manufacturerid" name="manufacturerid" onkeypress='ValidateAlpha(event)' disabled="disabled">
                </div>
                 <div class="col-md-6">
                    <label>Issued Qty</label>
                    <input type="text" class="form-control" id="issuedqty" name="issuedqty" onkeyup='calstock()' disabled="disabled">
                </div>
               
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Warranty Due DL</label>
                    <input type="date" value="<?php echo date('Y-m-01'); ?>" class="form-control" id="warratyid" name="warratyid" disabled="disabled">
                </div>
                 <div class="col-md-6">
                    <label>Balance stock</label>
                    <input type="text" class="form-control" id="balanceid" name="balanceid"  disabled="disabled">
                </div>
               </div>
                   <div class="row mb-2">
                    <div class="col-md-6">
                    <label>Server/Client</label>
                    <input type="text" class="form-control" id="serverid" name="serverid"  disabled="disabled">
                </div>

                   <div class="col-md-6">
                    <label>Closing Stock</label>
                    <input type="text" class="form-control" id="closingid" name="closingid" onkeypress='isInputNumber(event)' disabled="disabled">
                </div>
            </div>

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
            <input type="hidden" name="modifybit" id="modifybit" value="0">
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

 <script src="js/issuedtransaction.js"></script>


</body>
</html>