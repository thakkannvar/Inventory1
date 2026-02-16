<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Branch Master</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script type="text/javascript" src="js/master_function.js"></script>

  <style>
    /* Use a Windows-like UI font */
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #e6dbc0 url("bg.png") no-repeat center top; /* put bg.png in same folder */
      background-size: cover;
      min-height: 100vh;
      padding: 18px;
      padding-left: 100px;
    }

    /* Simulated window */
    /*.win {
      width: 820px;                     
      margin: 40px auto;
      background: rgba(246,244,239,0.98);
      border: 1px solid #bfb4a3;
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
      border-radius: 4px;
      overflow: hidden;
    }
*/
    .win {
  position: relative;
  margin-left: 260px;     /* Space for sidebar */
  margin-top: 80px;       /* Space for header */
  width: calc(90% - 220px); /* Full width minus sidebar + padding */
  min-height: 200px;
  background: rgba(246,244,239,0.98);
  border: 1px solid #bfb4a3;
  box-shadow: 0 6px 18px rgba(0,0,0,0.25);
  border-radius: 4px;
  overflow: hidden;
  padding-bottom: 30px;
}

    /* Title bar */
    .titlebar {
      height: 34px;
      background: linear-gradient(#f7f5f4, #e9e6e3);
      border-bottom: 1px solid #c9bfb1;
      display:flex;
      align-items:center;
      padding: 0 10px;
     /*gap : 12px;*/
    }
    .titlebar .title {
      font-weight:600;
      font-size:13px;
      color:#333;
      margin: 5px;
    }

    /* Top menu (Master Transaction Reports Exit) */
    .top-menu {
      padding: 8px 14px;
      font-size: 14px;
      display:flex;
      column-gap: 100px;
      border-bottom:1px solid #e5dfd3;
      background:transparent;
      align-items:center;
    }
    .top-menu a {
      color:#2b2b2b;
      text-decoration:none;
      font-weight:600;
      cursor:pointer;
    }

    /* Form area */
    .content {
      padding: 26px 36px;
      background-image: url("bg.png"); /* textured panel like screenshot */
      background-repeat: no-repeat;
      background-size: cover;
      min-height: 300px;
      box-sizing: border-box;
      position: relative;
    }

    .form-row {
      display:flex;
      align-items:center;
      margin: 18px 0;
    }
    .label-col {
      width: 160px;
      text-align: left;
      padding-left: 6px;
      font-weight: 700;
      font-size: 15px;
      color:#2e2e2e;
    }
    .input-col {
      flex:1;
    }

    /* make inputs smaller to match look */
    .form-control, .form-select {
      height: 40px;
      padding: 3px 8px;
      font-size: 14px;
      border: 1px solid #bdb2a6;
      background: rgba(255,255,255,0.9);
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.5);
      border-radius: 2px;
    }

    /* Actions area */
    .actions-row {
      display:flex;
      align-items:center;
      margin-top: 26px;
    }

    .actions-label {
      width: 160px;
      font-weight:700;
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

    .btn-wood {
      display:inline-block;
      border:1px solid rgba(0,0,0,0.12);
      background: linear-gradient(#f0d7b0, #e2b282);
      padding: 6px 8px;
      margin-right: 4px;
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
  <?php include("menu.php"); ?>
  <?php include("header.php"); ?>

  <div class="win">

    <!-- Title bar -->
    <div class="titlebar">
      <!-- small app icon box -->
      <div style="width:18px;height:18px;border-radius:2px;background:#ffde59;border:1px solid #d3b800"></div>
      <div class="title">Branch Master</div>
    </div>

   

    <!-- Content panel -->
    <div class="content">

      <!-- ID -->
      <div class="form-row">
        <div class="label-col">ID</div>
        <div class="input-col">
          <select id="id" name="id" class="form-select" disabled="disabled" onchange='getdata();'>
            <option value="-1">-- Select ID --</option>
          <?php
           include("dbconnection.php");
               // $qs1=mysql_query("select * from db_branchmaster");
               $qs1=mysql_query("SELECT b.id, b.branch_name, b.region_name, r.cregionname FROM
    db_branchmaster AS b LEFT JOIN db_mregionmaster AS r ON b.region_name = r.nregionno order by b.id");
      
              while ($sqsl=mysql_fetch_array($qs1)) 
              {
                  $sid=$sqsl['id'];
                  $branch_name=$sqsl['branch_name'];
                  $region_name=$sqsl['cregionname'];  

                  ?>
                  <option value='<?php echo $sid;?>'><?php echo $sid;?>--<?php echo $branch_name;?>--<?php echo $region_name;?></option>
                  <?
              }
              ?>
          </select>
        </div>
      </div>

      <!-- Item Name -->
     <!--  <div class="form-row">
        <div class="label-col">Branch Name</div>
        <div class="input-col">
          <input type="text" class="form-control" placeholder="Enter branch name" id="name" name="name" onkeypress='ValidateAlpha(event)' disabled="disabled">
        </div>
      </div> -->
       <div class="form-row">
        <div class="label-col">Branch Name</div>
        <div class="input-col">
     <!--  <select id="name" name="name" class="form-select" disabled="disabled">
            <option value="-1">SELECT</option>
     
          </select> -->
          <input type="text" class="form-control" id="name" name="name" onkeypress='ValidateAlpha(event)' disabled="disabled">

        </div>
      </div>

      <div class="form-row">
        <div class="label-col">Region Name</div>
        <div class="input-col">
      <select id="regionid" name="regionid" class="form-select" disabled="disabled" onchange="loadBranch()">
          <?php
           include("dbconnection.php");
             $defaultoptions .= "<option>SELECT</option>";
            echo $defaultoptions;
               $qs1=mysql_query("SELECT nregionno, cregionname FROM db_mregionmaster");
      
              while ($sqsl=mysql_fetch_array($qs1)) 
              {
                  
                  $regionid=$sqsl['nregionno'];
                  $region_name=$sqsl['cregionname'];  

                  ?>

                  <option value='<?php echo $regionid;?>'><?php echo $region_name;?></option>
                  <?
              }
              ?>
          </select>
          <!-- <input type="text" class="form-control" id="regionid" name="regionid" onkeypress='ValidateAlpha(event)' disabled="disabled"> -->

        </div>
      </div>

       

      <!-- Opening Balance -->
      

      <input type="hidden" name="modifybit" id="modifybit" value="0">
<!-- <div class="actions-label">Actions</div> -->
      <!-- Actions and buttons -->
      <div class="actions-row">
       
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
  </div>

  <!-- Optional bootstrap JS (not required for layout) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- small demo JS to show buttons working -->
  <script src="js/branchmaster.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>
</html>