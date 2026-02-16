<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
    if($oper == "savedetails")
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
     $issued=date('Y-m-d',strtotime($issued));
     $sr=$_REQUEST['sr'];
     $branch=$_REQUEST['branch'];
     $description=$_REQUEST['description'];
     $warranty=$_REQUEST['warranty'];
     $warranty=date('Y-m-d',strtotime($warranty));
     $qty=$_REQUEST['qty'];
     $modifybit=$_REQUEST['modifybit'];


     if ($modifybit==0)
     {
     
        $sql=mysql_query("select max(tr_no) as id from db_return");
      
        $roww=mysql_fetch_array($sql);
        $id=$roww['id']+1;
    
   //   echo $sid.'---------------------';

   // return;
     // echo $id.'--'.$name;
     $sql3 = mysql_query("insert into db_return(tr_no,date,item_name,region,model_no,issued_date,sr_no,branch,description,warranty_dl,no_qty,item_id)values('$id','$date','$item','$region','$model','$issued','$sr','$branch','$description','$warranty','$qty','$itemid')");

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
     $issued=date('Y-m-d',strtotime($issued));
     $sr=$_REQUEST['sr'];
     $branch=$_REQUEST['branch'];
     $description=$_REQUEST['description'];
     $warranty=$_REQUEST['warranty'];
     $warranty=date('Y-m-d',strtotime($warranty));
     $qty=$_REQUEST['qty'];
     $modifybit=$_REQUEST['modifybit'];

   
     $sql31 = mysql_query("update db_return set date='$date',item_name='$item',region='$region',model_no='$model',issued_date='$issued',sr_no='$sr',branch='$branch',description='$description',warranty_dl='$warranty',no_qty='$qty',item_id='$itemid' where tr_no='$id'");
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
    $query=mysql_query("select * from db_return where tr_no='$sid' ");
   
    if($query)
    {
        while($row=mysql_fetch_array($query))
        {
                  $gsid=$row['tr_no'];
                  $gsdate=$row['date'];
                  $gsitem=$row['item_name'];
                  $gsregion=$row['region'];
                  $gsmodel=$row['model_no'];
                  $gsissued=$row['issued_date'];
                  $gssr=$row['sr_no'];
                  $gsbranch=$row['branch'];
                  $gsdescription=$row['description'];
                  $gswarranty=$row['warranty_dl'];
                  $gsno=$row['no_qty'];
                  $item_id=$row['item_id'];

                   $str.="<option selected value='".$item_id."--".$gsitem."'>".$gsitem."</option>";
                  $selquery=mysql_query("select id,name from db_itemmaster");
                   while($row33=mysql_fetch_array($selquery))
                   {
                   $id=$row33['id'];
                   $name=$row33['name'];
                   $str.="<option value='".$id."--".$name."'>".$name."</option>";
                   }

                    $str1.="<option selected value='".$gsregion."'>".$gsregion."</option>";
                  $selquery33=mysql_query("select region_name from db_branchmaster");
                   while($row66=mysql_fetch_array($selquery33))
                   {
                   $region_name=$row66['region_name'];
                   $str1.="<option value='".$region_name."'>".$region_name."</option>";
                   }

                    $str2.="<option selected value='".$gsbranch."'>".$gsbranch."</option>";
                  $selquery66=mysql_query("select id,branch_name from db_branchmaster");
                   while($row99=mysql_fetch_array($selquery66))
                   {
                   $sid=$row99['id'];
                   $branch_name=$row99['branch_name'];
                   $str2.="<option value='".$branch_name."'>".$branch_name."</option>";
                   }
          
            
        }
        echo $gsid."<--->".$gsdate."<--->".$gsitem."<--->".$gsregion."<--->".$gsmodel."<--->".$gsissued."<--->".$gssr."<--->".$gsbranch."<--->".$gsdescription."<--->".$gswarranty."<--->".$gsno."<--->".$str."<--->".$str1."<--->".$str2;

}
}   

if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_return where tr_no='$id'");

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








