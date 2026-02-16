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
     
        $sql=mysql_query("select max(tr_no) as id from db_issuedtransaction");
      
        $roww=mysql_fetch_array($sql);
        $id=$roww['id']+1;

     $item1=$_REQUEST['item'];
     $item2=explode('--', $item1);
     $itemid=$item2[0];

       $sql1=mysql_query("select name from db_itemmaster");
      
        $roww1=mysql_fetch_array($sql1);
        $item=$roww1['name'];
    
     $date=$_REQUEST['date'];
     $date=date('Y-m-d',strtotime($date));
     $model=$_REQUEST['model'];
     $issued=$_REQUEST['issued'];
     $sr=$_REQUEST['sr'];
    // echo $sr;
     $balance=$_REQUEST['balance'];
     $description=$_REQUEST['description'];
     $warranty=$_REQUEST['warranty'];
     $warranty=date('Y-m-d',strtotime($warranty));
     $qty=$_REQUEST['qty'];
     $server=$_REQUEST['server'];
     $manufacturer=$_REQUEST['manufacturer'];
     $issuedqty=$_REQUEST['issuedqty'];
     $closing=$_REQUEST['closing'];
     $modifybit=$_REQUEST['modifybit'];


     $sql3 = mysql_query("insert into db_issuedtransaction(tr_no,date,item_name,no_qty,model_no,issued_to,sr_no,description,manufacturer,balance_stock,warranty_dl,issued_qty,server,closing_stock,item_id)values('$id','$date','$item','$balance','$model','$issued','$sr','$description','$manufacturer','$balance','$warranty','$issuedqty','$server','$closing','$itemid')");
     

    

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
     $model=$_REQUEST['model'];
     $issued=$_REQUEST['issued'];
     $sr=$_REQUEST['sr'];
     $balance=$_REQUEST['balance'];
     $description=$_REQUEST['description'];
     $warranty=$_REQUEST['warranty'];
     $warranty=date('Y-m-d',strtotime($warranty));
     $qty=$_REQUEST['qty'];
     $server=$_REQUEST['server'];
     $manufacturer=$_REQUEST['manufacturer'];
     $issuedqty=$_REQUEST['issuedqty'];
     $closing=$_REQUEST['closing'];
     $modifybit=$_REQUEST['modifybit'];



    

     $sql31 = mysql_query("update  db_issuedtransaction set date='$date',item_name='$item',no_qty='$qty',model_no='$model',issued_to='$issued',sr_no='$sr',description='$description',manufacturer='$manufacturer',balance_stock='$balance',warranty_dl='$warranty',issued_qty='$issuedqty',server='$server',closing_stock='$closing',item_id='$itemid' where tr_no='$id'");
     if($sql31)
     {
       echo "Record updated successfully.";
     }
     else
     {
       echo "Could not update record.";
     }

}

if ($oper == 'getdata')
{
    $sid = $_REQUEST['sid'];
    $str = "";

    $query = mysql_query("SELECT * FROM db_receivedtransaction WHERE tr_no='$sid'");

    if (mysql_num_rows($query) > 0)
    {
        $row = mysql_fetch_array($query);

        $tr_no = $row['tr_no'];  
        $date = $row['date'];
        $item_name = $row['item_name'];
        $no_quantity = $row['no_quantity'];
        $model_no = $row['model_no'];
        $rate = $row['rate'];
        $total_amt = $row['total_amt'];
        $supplier = $row['supplier'];
        $manufacturer = $row['manufacturer'];
        $warranty_month = $row['warranty_month'];
        $due_date = $row['due_date'];
        $item_id = $row['item_id'];

        // Selected item
        $str .= "<option selected value='".$item_id."'>".$item_name."</option>";

        // Item list
        $selquery = mysql_query("SELECT id,name FROM db_itemmaster");
        while ($row33 = mysql_fetch_array($selquery))
        {
            $str .= "<option value='".$row33['id']."'>".$row33['name']."</option>";
        }

        // Get total issued quantity
        $issued_qty = 0;
        $selquery = mysql_query("SELECT issued_qty FROM db_issuedtransaction WHERE item_id='$item_id'");

        if (mysql_num_rows($selquery) > 0)
        {
            while ($row33 = mysql_fetch_array($selquery))
            {
                $issued_qty += $row33['issued_qty']; // SUM
            }
        }

        // Final quantity
        $totqty = $no_quantity - $issued_qty;

        echo $tr_no."<--->".$date."<--->".$item_name."<--->".$totqty."<--->".$model_no."<--->".$rate."<--->".$total_amt."<--->".$supplier."<--->".$manufacturer."<--->".$warranty_month."<--->".$due_date."<--->".$str;
    }
}

   
if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];
    $sql3=mysql_query("delete from db_issuedtransaction where tr_no='$id'");

    if($sql3)
    {
        echo "Record delete successfully.";
    }
    else
    {
        echo "Could not delete record.";
    }

}

if ($oper == 'searchc') {

    $q = isset($_GET['q']) ? trim($_GET['q']) : '';

   
    // Prevent SQL injection (basic)
    $q = mysql_real_escape_string($q);

    $select = mysql_query("
        SELECT serial_no
        FROM db_serial
        WHERE LOWER(serial_no) LIKE '%$q%'
        ORDER BY serial_no
        LIMIT 20
    ");

    

    while ($rs = mysql_fetch_array($select)) 
    {
        echo $rs['serial_no'] . "\n";
    }

    exit;
}

if($oper=="setqty")
{
    $itemid=$_REQUEST['itemid'];
    $sql43=mysql_query("select opening_balance from db_itemmaster where id='$itemid'");
    $row43=mysql_fetch_array($sql43);
    $opening_balance=$row43['opening_balance'];

    $sql53=mysql_query("select sum(no_quantity) as purqty from db_receivedtransaction where item_id='$itemid'");
    $row53=mysql_fetch_array($sql53);
    $purqty=$row53['purqty'];

    $sql63=mysql_query("select sum(issued_qty) as issqty from db_issuedtransaction where item_id='$itemid'");
    $row63=mysql_fetch_array($sql63);
    $issqty=$row63['issqty'];
    
    $remainqty=($opening_balance + $purqty) - $issqty;

 //   echo $opening_balance."--".$purqty."--".$issqty."--".$remainqty;
    echo $remainqty;

}

if($oper=='getdata1')
{
    $sid=$_REQUEST['sid'];
    $str="";
    $query=mysql_query("select * from db_issuedtransaction where tr_no='$sid' ");

    if($query)
    {
        $row=mysql_fetch_array($query);
                  $tr_no=$row['tr_no'];  
                  $date=$row['date'];
                  $item_name=$row['item_name'];
                  $no_qty=$row['no_qty'];
                  $model_no=$row['model_no'];
                  $issued_to=$row['issued_to'];
                  $sr_no=$row['sr_no'];
                  $description=$row['description'];
                  $manufacturer=$row['manufacturer'];
                  $balance_stock=$row['balance_stock'];
                  $warranty_dl=$row['warranty_dl'];
                  $issued_qty=$row['issued_qty'];
                  $server=$row['server'];
                  $closing_stock=$row['closing_stock'];
                  $item_id=$row['item_id'];
                 
                 $str.="<option selected value='".$item_id."'>".$item_name."</option>";


                  $selquery=mysql_query("select id,name from db_itemmaster");
                   while($row33=mysql_fetch_array($selquery))
                   {
                   $id=$row33['id'];
                   $name=$row33['name'];
                   $str.="<option value='".$id."'>".$name."</option>";
                   }
          
          $selquery1=mysql_query("select no_quantity from db_receivedtransaction where item_id='$item_id'");
      
                   while($row33=mysql_fetch_array($selquery1))
                   {
                   $no_quantity=$row33['no_quantity'];

                   $totqty=$no_quantity-$issued_qty;
                   
                   
            
        echo $tr_no."<--->".$date."<--->".$item_name."<--->".$totqty."<--->".$model_no."<--->".$issued_to."<--->".$sr_no."<--->".$description."<--->".$manufacturer."<--->".$issued_qty."<--->".$warranty_dl."<--->".$balance_stock."<--->".$server."<--->".$closing_stock."<--->".$str;
}
}
   }
?>





