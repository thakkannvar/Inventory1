<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
  if($oper=="adddetails")
    {
        $sql2=mysql_query("select MAX(Sno) as Sno from db_supplier ");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['Sno']+1;
            echo $Sno;
         }
    }

    if($oper == "savedetails")
    {
  
     $id=$_REQUEST['id'];
     $item=$_REQUEST['item'];
     $date=$_REQUEST['date'];
     $region=$_REQUEST['region'];
      $model=$_REQUEST['model'];
     $issued=$_REQUEST['issued'];
     $sr=$_REQUEST['sr'];
     $branch=$_REQUEST['branch'];
     $description=$_REQUEST['description'];
     $warranty=$_REQUEST['warranty'];
     $qty=$_REQUEST['qty'];
     $modifybit=$_REQUEST['modifybit'];

     if ($modifybit==0)
    {
     // echo $id.'--'.$name;
     $sql3 = mysql_query("insert into db_returnreceipt(tr_no,date,name,region,model_no,issued_to,branch,description,warranty_dl,no_qty,sr_no)values('$id','$date','$item','$region','$model','$issued','$branch','$description','$warranty','$qty','$sr')");


     echo "insert into db_returnreceipt(tr_no,date,name,region,model_no,issued_to,branch,description,warranty_dl,no_qty,sr_no)values('$id','$date','$item','$region','$model','$issued','$branch','$description','$warranty','$qty','$sr')";

     if($sql3)
     {
       echo "Record saved successfully.";
     }
     else
     {
       echo "Could not save record.";
     }
}
 if ($modifybit==1)
  {
  $sql3 = mysql_query("update db_supplier SET supplier_name='$name' where id='$id'");
     echo "update db_supplier SET supplier_name='$name' where id='$id'";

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

if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_supplier where tr_no='$id'");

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








