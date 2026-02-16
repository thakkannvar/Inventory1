<!DOCTYPE html>
<html>
<head>
  <title>Supplier</title>
</head>
<body>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script type="text/javascript" src="js/master_function.js"></script>
<style type="text/css">
  
  body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #e6dbc0 url("bg.png") no-repeat center top; /* put bg.png in same folder */
      background-size: cover;
      min-height: 100vh;
      padding: 18px;
      
    }
    /*.win{
      width: 820px;
      margin: 40px auto;
      background: rgba(246,244,239,0.98);
      border: 1px solid #bfb4a3;
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
      border-radius: 4px;
      overflow: hidden;
    }*/

    .win {
  position: relative;
  margin-left: 220px;     /* Space for sidebar */
  margin-top: 80px;       /* Space for header */
  width: calc(90% - 220px); /* Full width minus sidebar + padding */
  min-height: 300px;
  background: rgba(246,244,239,0.98);
  border: 1px solid #bfb4a3;
  box-shadow: 0 6px 18px rgba(0,0,0,0.25);
  border-radius: 4px;
  overflow: hidden;
  padding-bottom: 30px;
}
      .titlebar{
        height: 34px;
        background:linear-gradient(#f7f5f4, #e9e6e3);
        border-bottom: 1px solid #c9bfb1;
        display: flex;
        align-items: center;
        padding: 0 10px;
      }
      .titlebar .title {
        font-weight: 600px;
        font-size: 13px;
        color:#333;
        margin: 5px;
      }

      .top-menu{
        padding: 8px 14px;
        font-size: 14px;
        display: flex;
        border-bottom: 1px solid #e5dfd3;
        background: transparent;
        align-items: center;
      }
      .top-menu a{
        color: #2b2b2b;
        text-decoration:none;
        font-weight: 600;
        cursor: pointer;

      }
      .content {
        padding: 26px 36px;
        background-image: url("bg.png"); 
        background-repeat: no-repeat;
        background-size: cover;
        min-height: 300px;
        box-sizing: border-box;
        position: relative;
      }

      .form-row{
        display: flex;
        align-items: center;
        margin: 18px 0;
      }

      .label-col{
        width: 160px;
        text-align: left;
        padding-left: 6px;
        font-weight: 700;
        font-size: 15px;
        color: #2e2e2e;
      }
      .menu-bar {
            background: white;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: 600;
            margin-right:15px;
        }

    
      .input-col{
        flex: 1;
      }
      .form-control, .form-select{
        height: 40px;
        padding: 3px 8px;
        font-size: 14px;
        border: 1px solid #bdb2a6;
        background: rgba(255,255,255,0.9);
      }
      .actions-row{
        display: flex;
        align-items: center;
        margin-top: 26px;
      }
      .actions-label{
        width: 160px;
        font-weight: 700;
        font-size: 14px;
        color:#2e2e2e;
        padding-left: 6px;

      }

       .buttons-wrap{
      display: flex;
      justify-content: center;
      align-items: center;
      margin-left: 300px;
      margin-top: 40px;

    }
      .btn-wood{
        display: inline-block;
        border:1px solid rgba(0,0,0,0.12);
        background: linear-gradient(#f0d7b0, #e2b282);
        padding:6px 8px;
        margin-right:2px;
        min-width: 80px;
        font-weight: 700;
        font-size: 13px;
        border-radius: 3px;
        box-shadow: 0 2px 0 rgba(0,0,0,0.08) inset, 0 2px 0 rgba(0,0,0,0.06);
        cursor:pointer;

      }
      .btn-wood:active { transform: translateY(1px); }
    .btn-wood.disabled { opacity:0.5; pointer-events:none; }

    /* small spacing same as screenshot */
    .buttons-wrap { display:flex; flex-wrap:wrap; gap:6px 10px; align-items:center; }
    

</style>
<body>
<!-- <div class="menu-bar">
  <a style="margin-right: 10px">Master</a>
  <a style="margin-right: 10px">Transaction</a>
  <a >Report</a>
  <a style="margin-left:auto;color:#b33">Exit</a>
</div> -->
<?php include("menu.php"); ?>
  <?php include("header.php"); ?>
 <div class="win">

    <!-- Title bar -->
    <div class="titlebar">
      <!-- small app icon box -->
      <div style="width:18px;height:18px;border-radius:2px;background:#ffde59;border:1px solid #d3b800"></div>
      <div class="title">Supplier Master</div>
    </div>

   

    <!-- Content panel -->
    <div class="content">

  
     <div class="form-row">
        <div class="label-col">ID</div>
        <div class="input-col">
          <select id="id" name="id" class="form-select" disabled="disabled" onchange='getdata();'>
            <option value="-1">-- Select ID --</option>
          <?php
           include("dbconnection.php");
               $qs1=mysql_query("select * from db_supplier");
      
              while ($sqsl=mysql_fetch_array($qs1)) 
              {
                  $sid=$sqsl['id'];
                  $supplier_name=$sqsl['supplier_name'];

                  ?>
                  <option value='<?php echo $sid;?>'><?php echo $sid;?>--<?php echo $supplier_name;?></option>
                  <?
              }
              ?>
          </select>
        </div>
      </div>
      
      <!-- Opening Balance -->
      <div class="form-row">
        <div class="label-col">Supplier Name</div>
        <div class="input-col">
          <input type="text" class="form-control" placeholder="Enter name" id="name" name="name" onkeypress='ValidateAlpha(event)' >
        </div>
      </div>
     
     

     <input type="hidden" name="modifybit" id="modifybit" value="0">

    
     <!-- <div class="actions-label" >Actions</div> -->

      <div class="actions-row">
        <center>
        <div class="buttons-wrap">
          <button class="btn-wood" id="new" onclick="adddetails();">NEW</button>
          <button class="btn-wood" id="save" onclick="savedetails();" disabled="disabled">SAVE</button>
          <button class="btn-wood" id="edit" onclick="editdetails();" disabled="disabled">MODIFY</button>
          <button class="btn-wood" id="search" onclick="searchdetails();">SEARCH</button>
          <button class="btn-wood" id="close" onclick="closedetails()">CLOSE</button>
          <button class="btn-wood" id="cancel" onclick="canceldetails();">CANCEL</button>
           <button class="btn-wood" id="delete" onclick="deletedetails();" disabled="disabled">DELETE</button>


        </div>
        </center>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- small demo JS to show buttons working -->
  <script src="js/supplier.js"></script>
</body>
</html>