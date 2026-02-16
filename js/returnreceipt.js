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
               location.href='returnreceipt.php';
       }
       if(fromFunction=='modifydata')
    {

               alert(str); 
               // location.reload();
               location.href='returnreceipt.php';
  }
       if(fromFunction=='getdata')
        {     
          var fields = str.split('<--->');
            document.getElementById('date').value=fields[1];
            document.getElementById('itemid').innerHTML=fields[11];
            document.getElementById('regionid').innerHTML=fields[12];
           document.getElementById('modelid').value=fields[4];
           document.getElementById('issuedid').value=fields[5];
           document.getElementById('srid').value=fields[6];
           document.getElementById('branchid').innerHTML=fields[13];
           document.getElementById('description').value=fields[8];
           document.getElementById('warrantyid').value=fields[9];
           document.getElementById('qtyid').value=fields[10];
          // document.getElementById('modifybit').value=fields[11];
    
        
       }
           if (fromFunction=='deletedetails'){
            alert(str);
            // location.reload();
             location.href='returnreceipt.php';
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
        var date=document.getElementById('date').value;
        var item=document.getElementById('itemid').value;
        var region=document.getElementById('regionid').value;
        var model=document.getElementById('modelid').value;
        var issued=document.getElementById('issuedid').value;
        var sr=document.getElementById('srid').value;
        var branch=document.getElementById('branchid').value;
        var description=document.getElementById('description').value;
        var warranty=document.getElementById('warrantyid').value;
        var qty=document.getElementById('qtyid').value;
        var modifybit=document.getElementById('modifybit').value;
       
        // supplier_name=document.getElementById('supplier_name').value;

        if (item=="")
        {
          alert("please enter branch name");
          document.getElementById(itemid).focus();
          return false;
        }
         if(date=="")
         {
          alert("Please select date");
          return false;
         }

         if(warranty=="")
         {
          alert("Please select warranty Due date");
          return false;
         }
         var url="returnreceipt_ajax.php?sn=1&oper=savedetails&id="+id+"&date="+date+"&item="+item+"&region="+region+"&model="+model+"&issued="+issued+"&sr="+sr+"&branch="+branch+"&description="+description+"&warranty="+warranty+"&qty="+qty+"&modifybit="+modifybit;
      //  alert(url); 
        postRequest(url,"savedetails");
  }
else
      {   
        var id=document.getElementById('id').value;
        var date=document.getElementById('date').value;
        var item=document.getElementById('itemid').value;
        var region=document.getElementById('regionid').value;
        var model=document.getElementById('modelid').value;
        var issued=document.getElementById('issuedid').value;
        var sr=document.getElementById('srid').value;
        var branch=document.getElementById('branchid').value;
        var description=document.getElementById('description').value;
        var warranty=document.getElementById('warrantyid').value;
        var qty=document.getElementById('qtyid').value;
        var modifybit=document.getElementById('modifybit').value;

         var url="returnreceipt_ajax.php?sn=1&oper=savedetails&id="+id+"&date="+date+"&item="+item+"&region="+region+"&model="+model+"&issued="+issued+"&sr="+sr+"&branch="+branch+"&description="+description+"&warranty="+warranty+"&qty="+qty+"&modifybit="+modifybit;
        alert(url);
        postRequest(url,"modifydata");
      }
              
    }
  function editdetails()
{
  document.getElementById('modifybit').value=1;

          document.getElementById('id').disabled=true;
          document.getElementById('date').disabled=false;
          document.getElementById('itemid').disabled=false;
          document.getElementById('regionid').disabled=false;
          document.getElementById('modelid').disabled=false;
          document.getElementById('issuedid').disabled=false;
          document.getElementById('srid').disabled=false;
          document.getElementById('branchid').disabled=false;
          document.getElementById('description').disabled=false;
          document.getElementById('warrantyid').disabled=false;
          document.getElementById('qtyid').disabled=false;
          document.getElementById('modifybit').disabled=false;
  // document.getElementById('modifybit').value=1;

    document.getElementById('new').disabled=true;
   
    document.getElementById('save').disabled=false;
    
    document.getElementById('edit').disabled=true;
    
    document.getElementById('cancel').disabled=false;
 
    document.getElementById('close').disabled=true;

    document.getElementById('search').disabled=true;

    document.getElementById('delete').disabled=false;

}
function deletedetails()
  {
    var id=document.getElementById('id').value;

    if (id==""){
      alert("Please select ID to delete");
      return false;
    }
    if(!confirm("Are you sure you want to delete this supplier?")){
      return false;
    }
    var url="returnreceipt_ajax.php?sn=1&oper=deletedetails&id="+id;
    postRequest(url,"deletedetails");
  }
function adddetails()
{
       document.getElementById('id').disabled=true;
      document.getElementById('date').disabled=false;
      document.getElementById('itemid').disabled=false;
      document.getElementById('regionid').disabled=false;
      document.getElementById('modelid').disabled=false;
      document.getElementById('issuedid').disabled=false;
      document.getElementById('srid').disabled=false;
      document.getElementById('branchid').disabled=false;
      document.getElementById('description').disabled=false;
      document.getElementById('warrantyid').disabled=false;
      document.getElementById('qtyid').disabled=false;
      document.getElementById('modifybit').disabled=false;

     document.getElementById('itemid').focus();

    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;
    document.getElementById('save').disabled=false;
 
}

function searchdetails()
  {
      document.getElementById('id').disabled=false;
      document.getElementById('date').disabled=true;
      document.getElementById('itemid').disabled=true;
      document.getElementById('regionid').disabled=true;
      document.getElementById('modelid').disabled=true;
      document.getElementById('issuedid').disabled=true;
      document.getElementById('srid').disabled=true;
      document.getElementById('branchid').disabled=true;
      document.getElementById('description').disabled=true;
      document.getElementById('warrantyid').disabled=true;
      document.getElementById('qtyid').disabled=true;
      document.getElementById('modifybit').disabled=true;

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
      var url="returnreceipt_ajax.php?sn=1&oper=getdata&sid="+sid;
     postRequest(url,"getdata");
  }

  function canceldetails()
{ 
  // alert("hi");

 location.href='returnreceipt.php';
}
function closedetails() 
{
 location.href="dashboard.php";
}