<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
 // echo $oper.'----------';
  if($oper=="adddetails")
    {
        $sql2=mysql_query("select MAX(tr_no) as id from    ");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['Sno']+1;
            echo $Sno;
         }
    }

    if($oper == "savedetails")
    { 
        // echo "uuuuuuuuuuuuuuuuuuuuuuuuuuuuu"; \


       if ($modifybit==0)
     {
        $sql=mysql_query("select max(tr_no) as id from db_reisssued");
      
        $roww=mysql_fetch_array($sql);
        $id=$roww['id']+1;


     // $id=$_REQUEST['id'];
     $item1=$_REQUEST['item'];
     $item2=explode('--', $item1);
     $itemid=$item2[0];
     $item=$item2[1];
     $date=$_REQUEST['date'];
     $date=date('Y-m-d',strtotime($date));
     $region=$_REQUEST['region'];
     $issued=$_REQUEST['issued'];
     $sr=$_REQUEST['sr'];
     $branch=$_REQUEST['branch'];
     $Manufacturer=$_REQUEST['Manufacturer'];
     $model=$_REQUEST['model'];
     $server=$_REQUEST['server'];
     $description=$_REQUEST['description'];
     $qty=$_REQUEST['qty'];
     $warranty=$_REQUEST['warranty'];
     $warrantyqty=$_REQUEST['warrantyqty'];
     $warrantyqty=date('Y-m-d',strtotime($warrantyqty));
     $issuedqty=$_REQUEST['issuedqty'];
     $closing=$_REQUEST['closing']; 
     
     // echo $id.'--'.$name;
     $sql3 = mysql_query("insert into db_reisssued(tr_no,date,name,region,sr_no,issued_to,Manufacturer,branch,model_no,description,server,no_qty,warranty_month,warranty_dl,issued_qty,closing_stock,item_id)values('$id','$date','$item','$region','$sr','$issued','$Manufacturer','$branch','$model','$description','$server','$qty','$warranty','$warrantyqty','$issuedqty','$closing','$itemid')");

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
     $issued=$_REQUEST['issued'];
     $sr=$_REQUEST['sr'];
     $branch=$_REQUEST['branch'];
     $Manufacturer=$_REQUEST['Manufacturer'];
     $model=$_REQUEST['model'];
     $server=$_REQUEST['server'];
     $description=$_REQUEST['description'];
     $qty=$_REQUEST['qty'];
     $warranty=$_REQUEST['warranty'];
     $warrantyqty=$_REQUEST['warrantyqty'];
     $warrantyqty=date('Y-m-d',strtotime($warrantyqty));
     $issuedqty=$_REQUEST['issuedqty'];
     $closing=$_REQUEST['closing']; 
     
     $modifybit=$_REQUEST['modifybit'];

     $sql31 = mysql_query("update db_reisssued set date='$date',name='$item',region='$region',sr_no='$sr',issued_to='$issued',Manufacturer='$Manufacturer',branch='$branch',model_no='$model',description='$description',server='$server',no_qty='$qty',warranty_month='$warranty',warranty_dl=' $warrantyqty',issued_qty='$issuedqty',closing_stock='$closing',item_id='$itemid' where tr_no='$id'");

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
    $query=mysql_query("select * from db_reisssued where tr_no= '$sid' ");

    if($query)
    {
        while($row=mysql_fetch_array($query))
        {
                   $gssid=$row['tr_no'];
                  $gsdate=$row['date'];
                  $gsname=$row['name'];
                  $item_id=$row['item_id'];
                  $gsregion=$row['region'];
                  $gsmodel=$row['model_no'];
                  $gsissued=$row['issued_to'];
                  $gssr=$row['sr_no'];
                  $gsManufacturer=$row['Manufacturer'];
                  $gsbranch=$row['branch'];
                  $gsdescription=$row['description'];
                  $gsserver=$row['server'];
                  $gsno=$row['no_qty'];
                  $gswarranty=$row['warranty_month'];
                  $gswarranty_dl=$row['warranty_dl'];
                  $gsissuedqty=$row['issued_qty'];
                  $gsclosing=$row['closing_stock'];

                   $str.="<option selected value='".$item_id."--".$gsname."'>".$gsname."</option>";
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
        echo $gssid."<--->".$gsdate."<--->".$gsname."<--->".$gsregion."<--->".$gssr."<--->".$gsissued."<--->".$gsManufacturer."<--->".$gsbranch."<--->".$gsmodel."<--->".$gsdescription."<--->".$gsserver."<--->".$gsno."<--->".$gswarranty."<--->".$gswarranty_dl."<--->".$gsissuedqty."<--->".$gsclosing."<--->".$str."<--->".$str1."<--->".$str2;

}
} 
if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_reisssued where tr_no='$id'");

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