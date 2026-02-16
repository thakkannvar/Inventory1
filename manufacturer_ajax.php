<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
 
    if($oper == "savedetails")
    {
  
     
     $name=$_REQUEST['name'];
     $modifybit=$_REQUEST['modifybit'];

     if ($modifybit==0)
     {
        $sql=mysql_query("select max(id) as sid from db_manufacturer");
       if(mysql_num_rows($sql)>0)
      {
        $roww=mysql_fetch_array($sql);
        $sid=$roww['sid']+1;
     }


     $sql3 = mysql_query("insert into db_manufacturer(id,name)values('$sid','$name')");
    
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
    $id=$_REQUEST['id'];
  //  echo "update db_supplier set name='$name' where id='$id'";
     $sql31 = mysql_query("update db_manufacturer set name='$name' where id='$id'");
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
    $query=mysql_query("select id,name from db_manufacturer where id='$sid'");
    if($query)
    {
        while($row=mysql_fetch_array($query))
        {
            $gsid=$row['id'];
            $gsname=$row['name'];
        }
        echo $gsid."<--->".$gsname;
    }

}
if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_manufacturer where id='$id'");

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