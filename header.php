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
      /* Top Header Bar */
.app-header {
    position: fixed;
    top: 0;
    left:250px; /* width of sidebar */
    right: 0;
    height: 55px;
    background: #f3ebd9;
    border-bottom: 1px solid #b8a98e;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    z-index: 10;
}

.header-title {
    font-size: 18px;
    font-weight: bold;
    color: #4a3f2d;
}

.header-user {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
}

.username {
    font-size: 15px;
    font-weight: bold;
    color: #333;
}

  </style>
<div class="app-header">
    <div class="header-title"></div>

    <div class="header-user">
      <!--   <img src="user.png" class="user-icon" alt="User"> -->
        <span class="username">Hello, Admin</span>
         <button class="btn btn-primary btn-block btn-flat" id="logout" onclick='window.location.href = "index.php?"'>Logout</button>
    </div>
</div>
</head>
<body>
  </body>
</html>
