<?php
if(!isset($_SESSION))
{
    session_start();
}
  


  include ("dbconnection.php");

		$username = $_POST["username"];
		$password = $_POST["userpassw"];
		$q1 = mysql_query("select * from db_user where username = '$username' and passw = '$password'");
		if($q1)
		{
			$c1 = mysql_num_rows($q1);
			if($c1==1)
			{
			     $row=mysql_fetch_array($q1);
                 $uname=$row['username'];
				 echo"<script language='javascript'>
						window.location.href = 'dashboard.php';
					</script>";

			}
			else
			{
                $_SESSION["fullusername"]="";
				?>
					<script language="javascript">
					  	alert("Please Enter Valid username and password!!")
					  	window.location.href = "index.php?invid=1";
					</script>
				<?php
			}
		}
		else
		{
			?>
				<script language="javascript">
					window.location.href = "index.php?invid=1";

				</script>
			<?php
		}
	


	
?>