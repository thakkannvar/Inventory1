<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
 
    if($oper == "savedetails")
    {
  
     
     $name=$_REQUEST['name'];
     $balance=$_REQUEST['balance'];
     $modifybit=$_REQUEST['modifybit'];

     if ($modifybit==0)
     {
        $sql=mysql_query("select max(id) as sid from db_itemmaster");
       if(mysql_num_rows($sql)>0)
      {
        $roww=mysql_fetch_array($sql);
        $sid=$roww['sid']+1;
     }


     $sql3 = mysql_query("insert into db_itemmaster(id,name,opening_balance)values('$sid','$name','$balance')");
    
     if($sql3)
     {
       echo "Record saved successfully.";
     }
     else
     {
       echo "Could not save record.";
     }
}

}

if($oper=='modifydata')
{
    $name=$_REQUEST['name'];
     $balance=$_REQUEST['balance'];
     $id=$_REQUEST['id'];
     $modifybit=$_REQUEST['modifybit'];
  //  echo "update db_itemmaster set name='$name',opening_balance='$balance' where id='$id'";
     $sql31 = mysql_query("update db_itemmaster set name='$name',opening_balance='$balance' where id='$id'");
     if($sql31)
     {
       echo "Record updated successfully.";
     }
     else
     {
       echo "Could not update record.";
     }

}

if($oper=='getdata')
{
    $sid=$_REQUEST['sid'];
    $str="";
    $query=mysql_query("select id,name,opening_balance from db_itemmaster where id='$sid'");
    if($query)
    {
        while($row=mysql_fetch_array($query))
        {
            $gsid=$row['id'];
            $gsname=$row['name'];
            $gsbalance=$row['opening_balance'];
        }
        echo $gsid."<--->".$gsname."<--->".$gsbalance;
    }

}

if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_itemmaster where id='$id'");

    if($sql3)
    {
        echo "Record delete successfully.";
    }
    else
    {
        echo "Could not delete record.";
    }

}
?>

