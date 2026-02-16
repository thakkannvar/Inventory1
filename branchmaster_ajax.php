<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
 
    if($oper == "savedetails")
    {

     
     $name=$_REQUEST['name'];
     $region=$_REQUEST['regionid'];
     $modifybit=$_REQUEST['modifybit'];

     if ($modifybit==0)
     {
        $sql=mysql_query("select max(id) as sid from db_branchmaster");
       if(mysql_num_rows($sql)>0)
      {
        $roww=mysql_fetch_array($sql);
        $sid=$roww['sid']+1;
     }


     $sql3 = mysql_query("insert into db_branchmaster(id,branch_name,region_name)values('$sid','$name','$region')");

     // echo "insert into db_branchmaster(id,branch_name,region_name)values('$sid','$name','$region')";
    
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
    $regionid=$_REQUEST['regionid'];
   // echo "update db_supplier set branch_name='$name',region_name='$regionid' where id='$id'";
     $sql31 = mysql_query("update db_branchmaster set branch_name='$name',region_name='$regionid' where id='$id'");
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

    // $query=mysql_query("select id,branch_name,region_name from db_branchmaster where id= '$sid' ");
    $query=mysql_query("SELECT b.id, b.branch_name, b.region_name, r.cregionname FROM
    db_branchmaster AS b LEFT JOIN db_mregionmaster AS r ON b.region_name = r.nregionno WHERE b.id = '$sid'");
    if($query)
    {
        while($row=mysql_fetch_array($query))
        {
            $gsid=$row['id'];
            $gsname=$row['branch_name'];
            $gsregion=$row['region_name'];
            $cregionname=$row['cregionname'];
          
            
        }
        echo $gsid."<--->".$gsname."<--->".$gsregion."<--->".$cregionname;
    }

}

if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_branchmaster where id='$id'");

    if($sql3)
    {
        echo "Record delete successfully.";
    }
    else
    {
        echo "Could not delete record.";
    }

}

 if($oper =='loadbranch') 
    {
        $region = $_REQUEST['region'];
       
      $branchq = mysql_query("select distinct brno,cname from db_mhomaster where nregion='$region'");
      ?> 
        <option value="ALL">ALL</option> 
      <?
        while($res = mysql_fetch_array($branchq)) 
      {
                        $brid  = $res['brno'];
                        $brname= $res['cname'];
                ?>
                <select>
                    <option value="<? echo $brid?>"><? echo $brname?></option>
                </select>
                <?
        }
    }
?>

