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
               location.href='reissued.php';
       }
       if(fromFunction=='modifydata')
    {

               alert(str); 
               // location.reload();
               location.href='reissued.php';;

  }
  if (fromFunction=='deletedetails'){
            alert(str);
            location.refresh();
          }

       if(fromFunction=='getdata')
        {     
          var fields = str.split('<--->');
           document.getElementById('dateid').value=fields[1];
          document.getElementById('itemid').innerHTML=fields[16];
          document.getElementById('regionid').innerHTML=fields[17];
           document.getElementById('issuedid').value=fields[5];
          document.getElementById('srid').value=fields[4];
         document.getElementById('branchid').innerHTML=fields[18];
         document.getElementById('Manufacturerid').value=fields[7];
         document.getElementById('modelid').value=fields[8];
         document.getElementById('descriptionid').value=fields[9];
         document.getElementById('Serverid').value=fields[10];
        document.getElementById('qtyid').value=fields[11];
         
         document.getElementById('warrantyid').value=fields[12];
         document.getElementById('warrantydlid').value=fields[13];
         document.getElementById('issuedqtyid').value=fields[14];
         document.getElementById('closingid').value=fields[15];


}
}
function savedetails(){
        // alert("HIII");

         var modifybit=document.getElementById('modifybit').value;

        if (modifybit==0)
        {
      
        var id=document.getElementById('id').value;
        var date=document.getElementById('dateid').value;
        var item=document.getElementById('itemid').value;
        var region=document.getElementById('regionid').value;
        var issued=document.getElementById('issuedid').value;
        var sr=document.getElementById('srid').value;
        var branch=document.getElementById('branchid').value;
        var Manufacturer=document.getElementById('Manufacturerid').value;
        var model=document.getElementById('modelid').value;
        var server=document.getElementById('Serverid').value;
        var qty=document.getElementById('qtyid').value;
        var description=document.getElementById('descriptionid').value;
        var warranty=document.getElementById('warrantyid').value;
        var warrantyqty=document.getElementById('warrantydlid').value;
        var issuedqty=document.getElementById('issuedqtyid').value;
        var closing=document.getElementById('closingid').value;

        if(date=="")
         {
          alert("Please select date");
          return false;
         }

         if(warrantyqty=="")
         {
          alert("Please select warranty Due date");
          return false;
         }
        
        // supplier_name=document.getElementById('supplier_name').value;

        if (branch=="")
        {
          alert("please enter branch name");
          document.getElementById(itemid).focus();
          return false;
        }
        var url="reissued_ajax.php?sn=1&oper=savedetails&item="+item+"&date="+date+"&region="+region+"&issued="+issued+"&model="+model+"&sr="+sr+"&server="+server+"&Manufacturer="+Manufacturer+"&branch="+branch+"&qty="+qty+"&description="+description+"&warranty="+warranty+"&warrantyqty="+warrantyqty+"&issuedqty="+issuedqty+"&closing="+closing+"&modifybit="+modifybit;
       // alert(url);
        postRequest(url,"savedetails");
  }
else
      {   
        var id=document.getElementById('id').value;
        var date=document.getElementById('dateid').value;
        var item=document.getElementById('itemid').value;
        var region=document.getElementById('regionid').value;
        var issued=document.getElementById('issuedid').value;
        var sr=document.getElementById('srid').value;
        var branch=document.getElementById('branchid').value;
        var Manufacturer=document.getElementById('Manufacturerid').value;
        var model=document.getElementById('modelid').value;
        var server=document.getElementById('Serverid').value;
        var qty=document.getElementById('qtyid').value;
        var description=document.getElementById('descriptionid').value;
        var warranty=document.getElementById('warrantyid').value;
        var warrantyqty=document.getElementById('warrantydlid').value;
        var issuedqty=document.getElementById('issuedqtyid').value;
        var closing=document.getElementById('closingid').value;
         var url="reissued_ajax.php?sn=1&oper=modifydata&item="+item+"&date="+date+"&region="+region+"&issued="+issued+"&model="+model+"&sr="+sr+"&server="+server+"&Manufacturer="+Manufacturer+"&branch="+branch+"&qty="+qty+"&description="+description+"&warranty="+warranty+"&warrantyqty="+warrantyqty+"&issuedqty="+issuedqty+"&closing="+closing+"&modifybit="+modifybit+"&id="+id;
        alert(url);
        postRequest(url,"modifydata");
      }
              
    }
  function adddetails()
{

           document.getElementById('id').disabled=true;
           document.getElementById('dateid').disabled=false;
           document.getElementById('itemid').disabled=false;
           document.getElementById('regionid').disabled=false;
           document.getElementById('issuedid').disabled=false;
           document.getElementById('srid').disabled=false;
           document.getElementById('branchid').disabled=false;
           document.getElementById('Manufacturerid').disabled=false;
           document.getElementById('modelid').disabled=false;
          document.getElementById('Serverid').disabled=false;
          document.getElementById('qtyid').disabled=false;
          document.getElementById('descriptionid').disabled=false;
         document.getElementById('warrantyid').disabled=false;
         document.getElementById('warrantydlid').disabled=false;
         document.getElementById('issuedqtyid').disabled=false;
        document.getElementById('closingid').disabled=false;
        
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
          document.getElementById('regionid').disabled=true;
          document.getElementById('issuedid').disabled=true;
          document.getElementById('srid').disabled=true;
          document.getElementById('branchid').disabled=true;
         document.getElementById('Manufacturerid').disabled=true;
         document.getElementById('modelid').disabled=true;
          document.getElementById('Serverid').disabled=true;
         document.getElementById('qtyid').disabled=true;
         document.getElementById('descriptionid').disabled=true;
         document.getElementById('warrantyid').disabled=true;
         document.getElementById('warrantydlid').disabled=true;
         document.getElementById('issuedqtyid').disabled=true;
         document.getElementById('closingid').disabled=true;
        
   

    document.getElementById('search').disabled=true;
    document.getElementById('save').disabled=true;
    document.getElementById('new').disabled=true;
    document.getElementById('delete').disabled=false;
    document.getElementById('edit').disabled=false;
 
}

function getdata()
  {
     var sid = document.getElementById("id").value;
     if (sid==""){
      alert('Please select an TrNo to search');
      return;
    }
      var url="reissued_ajax.php?sn=1&oper=getdata&sid="+sid;
     postRequest(url,"getdata");
  }
  function deletedetails()
  {
    var id=document.getElementById('id').value;

    if (id==""){
      alert("Please select ID to delete");
      return false;
    }
    if(!confirm("Are you sure you want to delete this reissued?")){
      return false;
    }
    var url="reissued_ajax.php?sn=1&oper=deletedetails&id="+id;
    postRequest(url,"deletedetails");

  }

function editdetails()
  {

           document.getElementById('modifybit').value=1;
           document.getElementById('id').disabled=false;
           document.getElementById('dateid').disabled=false;
           document.getElementById('itemid').disabled=false;
           document.getElementById('regionid').disabled=false;
           document.getElementById('issuedid').disabled=false;
           document.getElementById('srid').disabled=false;
           document.getElementById('branchid').disabled=false;
           document.getElementById('Manufacturerid').disabled=false;
           document.getElementById('modelid').disabled=false;
          document.getElementById('Serverid').disabled=false;
          document.getElementById('qtyid').disabled=false;
          document.getElementById('descriptionid').disabled=false;
         document.getElementById('warrantyid').disabled=false;
         document.getElementById('warrantydlid').disabled=false;
         document.getElementById('issuedqtyid').disabled=false;
        document.getElementById('closingid').disabled=false;
        

    document.getElementById('new').disabled=true;
    document.getElementById('save').disabled=false;
    document.getElementById('edit').disabled=true;
    document.getElementById('cancel').disabled=false;
    document.getElementById('close').disabled=false;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;

}

function canceldetails()
{ 
  // alert("hi");

 location.href='reisssued.php';
}
function closedetails() 
{
 location.href="dashboard.php";
}
