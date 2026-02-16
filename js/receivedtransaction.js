function postRequest(strURL, fromFunction) {
  //alert("fromFunction: "+fromFunction);
  var xmlHttp;
  //stopCount();
  if (window.XMLHttpRequest) {
    // Mozilla, Safari, ...
    var xmlHttp = new XMLHttpRequest();
  } else if (window.ActiveXObject) {// IE
    var xmlHttp = new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlHttp.open('POST', strURL, true);
  xmlHttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xmlHttp.onreadystatechange = function() {
    if (xmlHttp.readyState == 4) {
      updatepage(xmlHttp.responseText, fromFunction);
    }
  }
  xmlHttp.send(strURL);
}
function updatepage(str,fromFunction)
{
   
          if(fromFunction=='savedetails')
            {
               alert(str);
              location.href='receivedtransaction.php';
       }
       if(fromFunction=='modifydata')
    {

               alert(str); 
               // location.reload();
                location.href='receivedtransaction.php';
  }
       if(fromFunction=='getdata')
        {     
          var fields = str.split('<--->');
    //console.log(str);
    //alert(fields[7]);
           document.getElementById('dateid').value=fields[1];
           document.getElementById('itemid').innerHTML=fields[12];
           document.getElementById('qtyid').value=fields[3];
           document.getElementById('modelid').value=fields[4];
           document.getElementById('rateid').value=fields[5];
          //document.getElementById('file').value=fields[6];
          document.getElementById('amountid').value=fields[7];
         document.getElementById('Supplierid').innerHTML=fields[13];
         document.getElementById('Manufacturerid').value=fields[9];
        document.getElementById('warrantyid').value=fields[10];
  

        document.getElementById('dueid').value=fields[11];
    
        
       }
           if (fromFunction=='deletedetails'){
            alert(str);
            location.reload();
          }
         if (fromFunction=='search'){
            alert(str);
            // location.reload();
          }
       }


function savedetails(){

        var modifybit=document.getElementById('modifybit').value;

        if (modifybit==0)
        {
        var id=document.getElementById('id').value;
        var date=document.getElementById('dateid').value;
        var item=document.getElementById('itemid').value;
        var qty=document.getElementById('qtyid').value;
        var rate=document.getElementById('rateid').value;
        var model=document.getElementById('modelid').value;
        var sr=document.getElementById('file').value;
        var amount=document.getElementById('amountid').value;
        var Supplier=document.getElementById('Supplierid').value;
        var Manufacturer=document.getElementById('Manufacturerid').value;
        var warranty=document.getElementById('warrantyid').value;
        var due=document.getElementById('dueid').value;
        var file=document.getElementById('file').value;
         //alert(due);

          if(date=="")
         {
          alert("Please select date");
          return false;
         }

         if(due=="")
         {
          alert("Please select due date");
          return false;
         }
        
        // supplier_name=document.getElementById('supplier_name').value;

        if (item=="")
        {
          alert("please enter branch name");
          document.getElementById(itemid).focus();
          return false;
        }

        document.getElementById("senddata").action="receivedtransaction_ajax.php?sn=1&oper=savedetails&item="+item+"&date="+date+"&qty="+qty+"&rate="+rate+"&model="+model+"&sr="+sr+"&amount="+amount+"&Supplier="+Supplier+"&Manufacturer="+Manufacturer+"&warranty="+warranty+"&due="+due+"&modifybit="+modifybit+"&file="+file; 
  document.getElementById("senddata").submit(); 
/*        var url="receivedtransaction_ajax.php?sn=1&oper=savedetails&item="+item+"&date="+date+"&qty="+qty+"&rate="+rate+"&model="+model+"&sr="+sr+"&amount="+amount+"&Supplier="+Supplier+"&Manufacturer="+Manufacturer+"&warranty="+warranty+"&due="+due+"&modifybit="+modifybit;
*/        // alert(url); 
       // postRequest(url,"savedetails");
  }
       else
      {   
        var id=document.getElementById('id').value;
        var date=document.getElementById('dateid').value;
        var item=document.getElementById('itemid').value;
        var qty=document.getElementById('qtyid').value;
        var rate=document.getElementById('rateid').value;
        var model=document.getElementById('modelid').value;
        var sr=document.getElementById('file').value;
        var amount=document.getElementById('amountid').value;
        var Supplier=document.getElementById('Supplierid').value;
        var Manufacturer=document.getElementById('Manufacturerid').value;
        var warranty=document.getElementById('warrantyid').value;
        var due=document.getElementById('dueid').value;
        
       /* 
         var url="receivedtransaction_ajax.php?sn=1&oper=modifydata&item="+item+"&date="+date+"&qty="+qty+"&rate="+rate+"&model="+model+"&sr="+sr+"&amount="+amount+"&Supplier="+Supplier+"&Manufacturer="+Manufacturer+"&warranty="+warranty+"&due ="+due+"&modifybit="+modifybit+"&id="+id;
      //  alert(url);
        postRequest(url,"modifydata");*/


  document.getElementById("senddata").action="receivedtransaction_ajax.php?sn=1&oper=modifydata&item="+item+"&date="+date+"&qty="+qty+"&rate="+rate+"&model="+model+"&sr="+sr+"&amount="+amount+"&Supplier="+Supplier+"&Manufacturer="+Manufacturer+"&warranty="+warranty+"&due ="+due+"&modifybit="+modifybit+"&id="+id;
  document.getElementById("senddata").submit(); 
      }
              
    }

function adddetails()
{

       document.getElementById('id').disabled=true;
      document.getElementById('dateid').disabled=false;
      document.getElementById('itemid').disabled=false;
      document.getElementById('qtyid').disabled=false;
      document.getElementById('rateid').disabled=false;
     document.getElementById('modelid').disabled=false;
     document.getElementById('file').disabled=false;
     document.getElementById('amountid').disabled=false;
     document.getElementById('amountid').readOnly=true;
      document.getElementById('Supplierid').disabled=false;
        document.getElementById('Manufacturerid').disabled=false;
     document.getElementById('warrantyid').disabled=false;
      document.getElementById('dueid').disabled=false;

     document.getElementById('itemid').focus();

    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;
    document.getElementById('save').disabled=false;
 
}

function searchdetails()
  {
     document.getElementById('id').disabled=false;
      document.getElementById('dateid').disabled=true;
      document.getElementById('itemid').disabled=true;
      document.getElementById('qtyid').disabled=true;
      document.getElementById('rateid').disabled=true;
     document.getElementById('modelid').disabled=true;
     document.getElementById('file').disabled=true;
     document.getElementById('amountid').disabled=true;
      document.getElementById('Supplierid').disabled=true;
        document.getElementById('Manufacturerid').disabled=true;
     document.getElementById('warrantyid').disabled=true;
      document.getElementById('dueid').disabled=true;

    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=false;
    document.getElementById('save').disabled=true;
    document.getElementById('edit').disabled=false;
 
  }
  function getdata()
  {
     var sid = document.getElementById("id").value;
     if (sid==""){
      alert('Please select an TrNo to search');
      return;
    }
      var url="receivedtransaction_ajax.php?sn=1&oper=getdata&sid="+sid;
     postRequest(url,"getdata");
  }


function editdetails()
  {

         document.getElementById('modifybit').value=1;
          document.getElementById('id').disabled=true;
      document.getElementById('dateid').disabled=false;
      document.getElementById('itemid').disabled=false;
      document.getElementById('qtyid').disabled=false;
      document.getElementById('rateid').disabled=false;
     document.getElementById('modelid').disabled=false;
     document.getElementById('file').disabled=false;
     document.getElementById('amountid').disabled=false;
      document.getElementById('Supplierid').disabled=false;
        document.getElementById('Manufacturerid').disabled=false;
     document.getElementById('warrantyid').disabled=false;
      document.getElementById('dueid').disabled=false;

    document.getElementById('new').disabled=true;
    document.getElementById('save').disabled=false;
    document.getElementById('edit').disabled=true;
    document.getElementById('cancel').disabled=false;
    document.getElementById('close').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;

}

function deletedetails()
  {
    var id=document.getElementById('id').value;

    if (id==""){
      alert("Please select ID to delete");
      return false;
    }
    if(!confirm("Are you sure you want to delete this receivedtransaction?")){
      return false;
    }
    var url="receivedtransaction_ajax.php?sn=1&oper=deletedetails&id="+id;
   // alert(url);
    postRequest(url,"deletedetails");
  }

function canceldetails()
{ 
  // alert("hi");

 location.href='receivedtransaction.php';
}
function closedetails() 
{
 location.href="dashboard.php";
}
function calamt()
{
  var noqty=document.getElementById('qtyid').value;
  var rate=document.getElementById('rateid').value;
   if(noqty=="")
   {
    noqty=0;
   }
   if(rate=="")
   {
    rate=0;
   }
  var total= parseInt(noqty) * parseInt(rate);
  if(total>0)
  {
    document.getElementById('amountid').value=total;
  }

}
function caldue() {

  var dateid = document.getElementById('dateid').value; // "2026-02-01"
   var warmonth = parseInt(document.getElementById('warrantyid').value, 10);

  var parts = dateid.split('-');
  var d = new Date(parts[0], parts[1] - 1, parts[2]);

  d.setMonth(d.getMonth() + warmonth);

  var day = String(d.getDate()).padStart(2, '0');
  var month = String(d.getMonth() + 1).padStart(2, '0');
  var year = d.getFullYear();

  var duedate = year + '-' + month + '-' + day;
document.getElementById('dueid').value = duedate;


}


