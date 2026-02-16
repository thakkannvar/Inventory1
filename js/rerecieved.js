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
               location.href='rerecieved.php';
       }
       if(fromFunction=='modifydata')
    {

               alert(str); 
               // location.reload();
               location.href='rerecieved.php';
  }
       if(fromFunction=='getdata')
        {     
          var fields = str.split('<--->');
           document.getElementById('date').value=fields[1];
           document.getElementById('item').innerHTML=fields[13];
          document.getElementById('region').innerHTML=fields[14];
          document.getElementById('model').value=fields[4];
          document.getElementById('issued').value=fields[5];
         document.getElementById('sr').value=fields[6];
         document.getElementById('branch').innerHTML=fields[15];
         document.getElementById('description').value=fields[8];  
         document.getElementById('server').value=fields[9];
         document.getElementById('qtyid').value=fields[10];
         document.getElementById('warrantyid').value=fields[11];
         // alert(fields[12])
      
          var dddta = document.getElementById('warrantydl').value=fields[12];
         // alert(dddta)
       
         
        
       }
           if (fromFunction=='deletedetails'){
            alert(str);
            location.href='rerecieved.php';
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
        var item=document.getElementById('item').value;
        var region=document.getElementById('region').value;
        var model=document.getElementById('model').value;
        var issued=document.getElementById('issued').value;
        var sr=document.getElementById('sr').value;
        var branch=document.getElementById('branch').value;
        var description=document.getElementById('description').value;
        var server=document.getElementById('server').value;
        var qty=document.getElementById('qtyid').value;
        var description=document.getElementById('description').value;
        var warranty=document.getElementById('warrantyid').value;
        var warrantyqty=document.getElementById('warrantydl').value;
        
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

         if(warrantyqty=="")
         {
          alert("Please select warranty Due date");
          return false;
         }
        var url="rerecieved_ajax.php?sn=1&oper=savedetails&item="+item+"&date="+date+"&region="+region+"&issued="+issued+"&model="+model+"&sr="+sr+"&server="+server+"&branch="+branch+"&qty="+qty+"&description="+description+"&warranty="+warranty+"&warrantyqty="+warrantyqty+"&modifybit="+modifybit;
     //   alert(url);
        postRequest(url,"savedetails");
  }
      else
      {   
        var id=document.getElementById('id').value;
        var date=document.getElementById('date').value;
        var item=document.getElementById('item').value;
        var region=document.getElementById('region').value;
        var model=document.getElementById('model').value;
        var issued=document.getElementById('issued').value;
        var sr=document.getElementById('sr').value;
        var branch=document.getElementById('branch').value;
        var description=document.getElementById('description').value;
        var server=document.getElementById('server').value;
        var qty=document.getElementById('qtyid').value;
        var description=document.getElementById('description').value;
        var warranty=document.getElementById('warrantyid').value;
        var warrantyqty=document.getElementById('warrantydl').value;
        
         var url="rerecieved_ajax.php?sn=1&oper=modifydata&item="+item+"&date="+date+"&region="+region+"&issued="+issued+"&model="+model+"&sr="+sr+"&server="+server+"&branch="+branch+"&qty="+qty+"&description="+description+"&warranty="+warranty+"&warrantyqty="+warrantyqty+"&modifybit="+modifybit+"&id="+id;
        //alert(url);
        postRequest(url,"modifydata");
      }
              
    }
  function adddetails()
{
     document.getElementById('id').disabled=true;
     document.getElementById('date').disabled=false;
     document.getElementById('item').disabled=false;
     document.getElementById('region').disabled=false;
     document.getElementById('model').disabled=false;
     document.getElementById('issued').disabled=false;
     document.getElementById('sr').disabled=false;
     document.getElementById('server').disabled=false;
     document.getElementById('branch').disabled=false;
     document.getElementById('description').disabled=false;
     document.getElementById('qtyid').disabled=false;
     document.getElementById('model').disabled=false;
     document.getElementById('warrantyid').disabled=false;
     document.getElementById('warrantydl').disabled=false;

     document.getElementById('item').focus();

    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;
    document.getElementById('save').disabled=false;
 
}

function searchdetails()
  {
   document.getElementById('id').disabled=false;
     document.getElementById('date').disabled=true;
     document.getElementById('item').disabled=true;
     document.getElementById('region').disabled=true;
     document.getElementById('model').disabled=true;
     document.getElementById('issued').disabled=true;
     document.getElementById('sr').disabled=true;
     document.getElementById('branch').disabled=true;
     document.getElementById('description').disabled=true;
     
     document.getElementById('qtyid').disabled=true;
     document.getElementById('model').disabled=true;
     document.getElementById('warrantyid').disabled=true;
     document.getElementById('warrantydl').disabled=true;



    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=false;
    document.getElementById('save').disabled=true;
    document.getElementById('edit').disabled=false;
   }

   function editdetails()
  {
        
      document.getElementById('modifybit').value=1;
       document.getElementById('id').disabled=true;
     document.getElementById('date').disabled=false;
     document.getElementById('item').disabled=false;
     document.getElementById('region').disabled=false;
     document.getElementById('model').disabled=false;
     document.getElementById('issued').disabled=false;
     document.getElementById('sr').disabled=false;
     document.getElementById('server').disabled=false;
     document.getElementById('branch').disabled=false;
     document.getElementById('description').disabled=false;
     document.getElementById('qtyid').disabled=false;
     document.getElementById('model').disabled=false;
     document.getElementById('warrantyid').disabled=false;
     document.getElementById('warrantydl').disabled=false;

    document.getElementById('new').disabled=true;
    document.getElementById('save').disabled=false;
    document.getElementById('edit').disabled=true;
    document.getElementById('cancel').disabled=false;
    document.getElementById('close').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;

}
  function getdata()
  {
     var sid = document.getElementById("id").value;
     if (sid==""){
      alert('Please select an TrNo to search');
      return;
    }
      var url="rerecieved_ajax.php?sn=1&oper=getdata&sid="+sid;
     postRequest(url,"getdata");
  }

  function deletedetails()
  {
    var id=document.getElementById('id').value;

    if (id==""){
      alert("Please select ID to delete");
      return false;
    }
    if(!confirm("Are you sure you want to delete this rerecieved?")){
      return false;
    }
    var url="rerecieved_ajax.php?sn=1&oper=deletedetails&id="+id;
    postRequest(url,"deletedetails");
  }

  function canceldetails()
{ 
  // alert("hi");

 location.href='rerecieved.php';
}
function closedetails() 
{
 location.href="dashboard.php";
}