<?php
 
 include("dbconnection.php");

 $oper=$_REQUEST['oper'];
 // echo $oper.'----------';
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
     $qty=$_REQUEST['qty'];
     $model=$_REQUEST['model'];
     $sr=$_REQUEST['sr'];
     $rate=$_REQUEST['rate'];
     $amount=$_REQUEST['amount'];
     $supplier1=$_REQUEST['Supplier'];
     $supplier2=explode('--', $supplier1);
     $supplierid=$supplier2[0];
     $supplier=$supplier2[1];
     $Manufacturer=$_REQUEST['Manufacturer'];
     $warranty=$_REQUEST['warranty'];
     $due=$_REQUEST['due'];
     $due=date('Y-m-d',strtotime($due));
     $modifybit=$_REQUEST['modifybit'];
     $file=$_REQUEST['file'];

        if ($modifybit==0)
     {
  if (isset($_FILES['file'])) {

    $tmpName   = $_FILES['file']['tmp_name'];
    $fileName  = $_FILES['file']['name'];
    $target_dir = "../srnoupload/"; 

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($fileName);

       if (move_uploaded_file($tmpName, $target_file)) {
       // echo "File uploaded successfully!<br>";
    } else {
       // echo "Failed to upload file.<br>";
        //print_r($_FILES);
        exit;
    }

    $sql = mysql_query("SELECT MAX(tr_no) AS id FROM db_receivedtransaction");
    $row = mysql_fetch_array($sql);
    $id = $row['id'] + 1;

    if (($handle = fopen($target_file, "r")) !== FALSE) 
    {

        $header = fgetcsv($handle);
  

        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            if (count($data) < 2) continue;

            $model_no  = mysql_real_escape_string($data[0]);
            $serial_no = mysql_real_escape_string($data[1]);


            $insert_sql = "
                INSERT INTO db_serial(tr_no, model_no, serial_no)
                VALUES ('$id', '$model_no', '$serial_no')
            ";
          

            $res = mysql_query($insert_sql);
            if (!$res) {
                echo "Error inserting row: " . mysql_error() . "<br>";
            }
        }

        fclose($handle);
        //echo "CSV imported successfully!<br>";
    } else {
        die("Failed to open CSV file.");
    }

} else {
    die("No file uploaded.");
}


  
     
 
    
     $sql3 = mysql_query("insert into db_receivedtransaction(tr_no,date,item_name,no_quantity,model_no,rate,sr_no,total_amt,supplier,manufacturer,warranty_month,due_date,item_id,sup_id)values('$id','$date','$item','$qty','$model','$rate','$sr','$amount','$supplier','$Manufacturer','$warranty','$due','$itemid','$supplierid')");

     if($sql3)
     {
     
?>
        <script>
    alert("Record saved successfully.");
    window.location.href="receivedtransaction.php?";

    </script>
    <?
     }
     else
     {
        ?>
        <script>
    alert("Could not save record.");
    window.location.href="receivedtransaction.php?";

    </script>
    <?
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
     $qty=$_REQUEST['qty'];
     $model=$_REQUEST['model'];
     $sr=$_REQUEST['sr'];
     $rate=$_REQUEST['rate'];
     $amount=$_REQUEST['amount'];
     $supplier1=$_REQUEST['Supplier'];
     $supplier2=explode('--', $supplier1);
     $supplierid=$supplier2[0];
     $supplier=$supplier2[1];
     $Manufacturer=$_REQUEST['Manufacturer'];
     $warranty=$_REQUEST['warranty'];
     $due=$_REQUEST['due'];
     $due=date('Y-m-d',strtotime($due));
     $modifybit=$_REQUEST['modifybit'];
          $file=$_REQUEST['file'];

if (isset($_FILES['file'])) {

    $tmpName   = $_FILES['file']['tmp_name'];
    $fileName  = $_FILES['file']['name'];
    $target_dir = "../srnoupload/"; 

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($fileName);

       if (move_uploaded_file($tmpName, $target_file)) {
     //   echo "File uploaded successfully!<br>";
    } else {
        //echo "Failed to upload file.<br>";
      //  print_r($_FILES);

     ?>
     <script>
    alert("Record updated successfully.");
    window.location.href="receivedtransaction.php?";

    </script>
     <?
    }

  

    if (($handle = fopen($target_file, "r")) !== FALSE) 
    {

        $header = fgetcsv($handle);
  

        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            if (count($data) < 2) continue;

            $model_no  = mysql_real_escape_string($data[0]);
            $serial_no = mysql_real_escape_string($data[1]);

 $query=mysql_query("select * from db_serial where tr_no='$id' ");
        while($row=mysql_fetch_array($query))
        {
         $tr_no=$row['tr_no'];
        }
        if($tr_no=='$id')
        {
               $sql3=mysql_query("delete from db_serial where tr_no='$id'");
 
        }
            $insert_sql = "
                INSERT INTO db_serial(tr_no, model_no, serial_no)
                VALUES ('$id', '$model_no', '$serial_no')
            ";
          

            $res = mysql_query($insert_sql);
            if (!$res) {
               // echo "Error inserting row: " . mysql_error() . "<br>";
            }
        }

        fclose($handle);
        //echo "CSV imported successfully!<br>";
    } 
    else 
    {
        die("Failed to open CSV file.");
    }

} else {
    die("No file uploaded.");
}



     $sql31 = mysql_query("update  db_receivedtransaction set date='$date',item_name='$item',no_quantity='$qty',model_no='$model',rate='$rate',sr_no='$sr',total_amt='$amount',supplier='$supplier',manufacturer='$Manufacturer',warranty_month='$warranty',due_date='$due',item_id='$itemid',sup_id='$supplierid' where tr_no='$id'");

   


      if($sql31)
     {
     
?>
        <script>
    alert("Record updated successfully.");
    window.location.href="receivedtransaction.php?";

    </script>
    <?
     }
     else
     {
        ?>
        <script>
    alert("Could not update record.");
    window.location.href="receivedtransaction.php?";

    </script>
    <?
     }

}

if($oper=='getdata')
{
    $sid=$_REQUEST['sid'];
    $str="";
    $str1="";
    $query=mysql_query("select * from db_receivedtransaction where tr_no='$sid' ");

   
    if($query)
    {
        while($row=mysql_fetch_array($query))
        {
                  $sid=$row['tr_no'];
                  $date=$row['date'];
                  $date=date('Y-m-d',strtotime($date));
                  $item_name=$row['item_name'];
                  $item_id=$row['item_id'];
                  $supplier=$row['supplier'];
                  $sup_id=$row['sup_id'];
                  $qty=$row['no_quantity'];
                  $model_no=$row['model_no'];
                  $rate=$row['rate'];
                  $sr_no=$row['sr_no'];
                  $amount=$row['total_amt'];
                  $manufacturer=$row['manufacturer'];
                  $warranty=$row['warranty_month'];
                  $due=$row['due_date'];
                  $due=date('Y-m-d',strtotime($due));

                   $str.="<option selected value='".$item_id."'>".$item_name."</option>";

                  $selquery=mysql_query("select id,name from db_itemmaster");
                   while($row33=mysql_fetch_array($selquery))
                   {
                   $id=$row33['id'];
                   $name=$row33['name'];
                   $str.="<option value='".$id."--".$name."'>".$name."</option>";
                   }


                 $str1.="<option selected value='".$sup_id."'>".$supplier."</option>";

                  $selquery33=mysql_query("select id,supplier_name from db_supplier");
                   while($row66=mysql_fetch_array($selquery33))
                   {
                   $sid=$row66['id'];
                   $supplier_name=$row66['supplier_name'];
                   $str1.="<option value='".$sid."'>".$supplier_name."</option>";
                   }
            
        }
        echo $sid."<--->".$date."<--->".$name."<--->".$qty."<--->".$model_no."<--->".$rate."<--->".$sr_no."<--->".$amount."<--->".$supplier."<--->".$manufacturer."<--->".$warranty."<--->".$due."<--->".$str."<--->".$str1;

} 
}

if ($oper=="deletedetails")
{
    $id=$_REQUEST['id'];

    $sql3=mysql_query("delete from db_receivedtransaction where tr_no='$id'");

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
