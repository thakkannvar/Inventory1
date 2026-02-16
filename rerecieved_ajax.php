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
   

     // $id=$_REQUEST['id'];
     $item1=$_REQUEST['item'];
     $item2=explode('--', $item1);
     $itemid=$item2[0];
     $item=$item2[1];
     $date=$_REQUEST['date'];
     $date=date('Y-m-d',strtotime($date));
     $region=$_REQUEST['region'];
     $model=$_REQUEST['model'];
     $issued=$_REQUEST['issued'];
     $sr=$_REQUEST['sr'];
     $branch=$_REQUEST['branch'];
     $server=$_REQUEST['server'];
     $description=$_REQUEST['description'];
     $qty=$_REQUEST['qty'];
      $warranty=$_REQUEST['warranty'];
     $warrantyqty=$_REQUEST['warrantyqty'];
     $warrantyqty=date('Y-m-d',strtotime($warrantyqty));
     


     if ($modifybit==0)
     {
     
        $sql=mysql_query("select max(tr_no) as id from db_rereceived");
      
        $roww=mysql_fetch_array($sql);
        $id=$roww['id']+1;
     
     
     $sql3 = mysql_query("insert into db_rereceived(tr_no,date,name,region,model_no,issued_to,sr_no,branch,description,server,no_qty,warranty_month,warranty_dl,item_id)values('$id','$date','$item','$region','$model','$issued','$sr','$branch','$description','$server','$qty','$warranty','$warrantyqty','$itemid')");

    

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
    $id=$_REQUEST['id'];
      $item1=$_REQUEST['item'];
     $item2=explode('--', $item1);
     $itemid=$item2[0];
     $item=$item2[1];
     $date=$_REQUEST['date'];
     $date=date('Y-m-d',strtotime($date));
     $region=$_REQUEST['region'];
     $model=$_REQUEST['model'];
     $issued=$_REQUEST['issued'];
     $sr=$_REQUEST['sr'];
     $branch=$_REQUEST['branch'];
     $server=$_REQUEST['server'];
     $description=$_REQUEST['description'];
     $warranty=$_REQUEST['warranty'];
    
     $warrantyqty=$_REQUEST['warrantyqty'];
     $warrantyqty=date('Y-m-d',strtotime($warrantyqty));
     $qty=$_REQUEST['qty'];



    

     $sql31 = mysql_query("update  db_rereceived set date='$date',name='$item',region='$region',model_no='$model',issued_to='$issued',sr_no='$sr',branch='$branch',description='$description',server='$server',no_qty='$qty',warranty_month='$warranty',warranty_dl='$warrantyqty',item_id='$itemid' where tr_no='$id'");
     // echo("update  db_rereceived set date='$date',name='$item',region='$region',model_no='$model',issued_to='$issued',sr_no='$sr',branch='$branch',description='$description',server='$server',no_qty='$qty',warranty_month='$warranty',warranty_dl='$warrantyqty',item_id='$itemid' where tr_no='$id'");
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
    $str1="";
    $str2="";
    $query=mysql_query("select * from db_rereceived where tr_no='$sid' ");
    if($query)
    {
        while($row=mysql_fetch_array($query))
    {
       
                  $sid=$row['tr_no'];
                  $date=$row['date'];
                  $name=$row['name'];
                  $item_id=$row['item_id'];
                  $region=$row['region'];
                  $model=$row['model_no'];
                  $issued=$row['issued_to'];
                  $sr=$row['sr_no'];
                  $branch=$row['branch'];
                  $description=$row['description'];
                  $server=$row['server'];
                  $no_qty=$row['no_qty'];
                  $warranty_month=$row['warranty_month'];
                  $warranty_dl=$row['warranty_dl'];

                   $str.="<option selected value='".$item_id."--".$name."'>".$name."</option>";
                  $selquery=mysql_query("select id,name from db_itemmaster");
                   while($row33=mysql_fetch_array($selquery))
                   {
                   $id=$row33['id'];
                   $name=$row33['name'];
                   $str.="<option value='".$id."--".$name."'>".$name."</option>";
                   }

                    $str1.="<option selected value='".$region."'>".$region."</option>";
                  $selquery33=mysql_query("select region_name from db_branchmaster");
                   while($row66=mysql_fetch_array($selquery33))
                   {
                   $region_name=$row66['region_name'];
                   $str1.="<option value='".$region_name."'>".$region_name."</option>";
                   }

                    $str2.="<option selected value='".$branch."'>".$branch."</option>";
                  $selquery66=mysql_query("select id,branch_name from db_branchmaster");
                   while($row99=mysql_fetch_array($selquery66))
                   {
                   $sid=$row99['id'];
                   $branch_name=$row99['branch_name'];
                   $str2.="<option value='".$branch_name."'>".$branch_name."</option>";
                   }
            
        }
        echo $sid."<--->".$date."<--->".$name."<--->".$region."<--->".$model."<--->".$issued."<--->".$sr."<--->".$branch."<--->".$description."<--->".$server."<--->".$no_qty."<--->".$warranty_month."<--->".$warranty_dl."<--->".$str."<--->".$str1."<--->".$str2;

}
   }


if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from  db_rereceived  where tr_no='$id'");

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









