<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
 
    if($oper == "savedetails")
    {
      $name=$_REQUEST['name'];
      $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
        $sql=mysql_query("select max(id) as sid from db_supplier");
        if(mysql_num_rows($sql)>0)
      {
        $roww=mysql_fetch_array($sql);
        $sid=$roww['sid']+1;
     }
     $sql3 = mysql_query("insert into db_supplier(id,supplier_name)values('$sid','$name')");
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
   // echo "update db_supplier set supplier_name='$name' where id='$id'";
     $sql31 = mysql_query("update db_supplier set supplier_name='$name' where id='$id'");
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
    $query=mysql_query("select id,supplier_name from db_supplier where id='$sid'");
    if($query)
    {
        while($row=mysql_fetch_array($query))
        {
            $gsid=$row['id'];
            $gsname=$row['supplier_name'];
        }
        echo $gsid."<--->".$gsname;
    }

}
if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_supplier where id='$id'");

    if($sql3)
    {
        echo "Record delete successfully.";
    }
    else
    {
        echo "Could not delete record.";
    }

}
if ($oper=="search")
{
    $search=$_REQUEST['search'];

    $sql3 = mysql_query("select * from db_supplier where supplier_name='$search' ");
    if(mysql_num_rows($sql3))
    {
        $row2=mysql_fetch_array($sql3);
        $supplier_name=$row2['supplier_name'];
    }
    echo $supplier_name;  

}
?>

