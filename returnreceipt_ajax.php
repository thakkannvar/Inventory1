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
         if ($modifybit==0)
     {
        $sql=mysql_query("select max(tr_no) as id from db_returnreceipt");
      
        $roww=mysql_fetch_array($sql);
        $id=$roww['id']+1;
    
  
     // $id=$_REQUEST['id'];
     $item1=$_REQUEST['item'];
     $item2=explode('--', $item1);
     $itemid=$item2[0];
     $item=$item2[1];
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
     $sql3 = mysql_query("insert into db_returnreceipt( tr_no,date,name,region,model_no,issued_to,branch,description,warranty_dl,no_qty,sr_no,item_id)values('$id','$date','$item','$region','$model','$issued','$branch','$description','$warranty','$qty','$sr','$itemid')");


    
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
 if ($modifybit==1)
  {
    $id=$_REQUEST['id'];
    $item1=$_REQUEST['item'];
     $item2=explode('--', $item1);
     $itemid=$item2[0];
     $item=$item2[1];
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

  $sql3 = mysql_query("update db_returnreceipt SET date='$date',name='$item',region='$region',model_no='$model',issued_to='$issued',branch='$branch',description='$description',warranty_dl='$warranty',no_qty='$qty',sr_no='$sr',item_id='$itemid' where tr_no='$id'");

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

    $sql3=mysql_query("delete from db_returnreceipt where tr_no='$id'");

    if($sql3){
        echo "Record delete successfully.";
    }else{
        echo "Could not delete record.";
    }

}
if($oper=='getdata')
{
    $sid=$_REQUEST['sid'];
    $str="";
    $str1="";
    $str2="";
    $query=mysql_query("select * from db_returnreceipt where tr_no= '$sid' ");
   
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
                  $gssr_no=$row['sr_no']; 
                  $gsbranch=$row['branch'];
                  $gsdescription=$row['description'];
                  $gswarranty=$row['warranty_dl'];
                  $gsno_qty=$row['no_qty'];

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
        echo $gssid."<--->".$gsdate."<--->".$gsname."<--->".$gsregion."<--->".$gsmodel."<--->".$gsissued."<--->".$gssr_no."<--->".$gsbranch."<--->".$gsdescription."<--->".$gswarranty."<--->".$gsno_qty."<--->".$str."<--->".$str1."<--->".$str2;

}
}   
?>








