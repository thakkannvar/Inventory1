<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #f3ebd9 0%, #f3ebd9 100%);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "Poppins", sans-serif;
    }

    .login-card {
      width: 420px;
      background: #ffffff;
      padding: 40px;
      border-radius: 18px;
      box-shadow: 0px 4px 25px rgba(0,0,0,0.12);
      animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-title {
      font-size: 26px;
      font-weight: 700;
      text-align: center;
      color: #6c541e;
      margin-bottom: 25px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-login {
      width: 100%;
      background: #6c541e;
      color: #fff;
      padding: 12px;
      border-radius: 10px;
      font-size: 17px;
      font-weight: 600;
      transition: 0.3s;
    }
   /* .btn-login:hover {
      background: #8a6f2f;
    }*/

    .icon-box {
      text-align: center;
      margin-bottom: 15px;
      color: #6c541e;
    }

    .icon-box i {
      font-size: 55px;
    }
  </style>

</head>

<body>

<div class="login-card">


  <div class="login-title">Login</div>


  <form action="index_ajax.php" method="post">

    <div class="mb-3">
      <label class="form-label"><strong>Select User</strong></label>

      <select id="username" name="username" class="form-control">
        <option value="-1">Select User</option>

        <?php
        include ("dbconnection.php");
        $q1 = mysql_query("select * from db_user order by username asc;");
        if($q1){
          if(mysql_num_rows($q1)>0){
            while($r1 = mysql_fetch_array($q1)){
              $username = strtoupper($r1["username"]);
              echo "<option value='$username'>$username</option>";
            }
          } else {
            echo "<option>No users found</option>";
          }
        } else {
          echo "<option>Query Error</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label"><strong>Password</strong></label>
      <input type="password" id="userpassw" name="userpassw" class="form-control" placeholder="Enter Password">
    </div>

    <button type="submit" name="submitLogin" id="submitLogin" class="btn btn-login">
       Login
    </button>

  </form>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
