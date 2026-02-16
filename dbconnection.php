 <?

 $link = mysql_connect('localhost','root','',false,196608);
  if(!$link)
  {
    die('Failed to connect to server: ' . mysql_error());
  }
   $db = mysql_select_db('stores');
    if(!$db)
  {

    die("Unable to select database1");
  }
   // else{
   //  echo "connected";
   // }
 ?>
