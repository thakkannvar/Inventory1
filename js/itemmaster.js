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
function editdetails()
{
  document.getElementById('modifybit').value=1;

  document.getElementById('id').disabled=true;
  document.getElementById('itemid').disabled=false;
  document.getElementById('balanceid').disabled=false;

  // document.getElementById('modifybit').value=1;

    document.getElementById('new').disabled=true;
   
    document.getElementById('save').disabled=false;
    
    document.getElementById('edit').disabled=true;
    
    document.getElementById('cancel').disabled=false;
 
    document.getElementById('close').disabled=true;

    document.getElementById('search').disabled=true;

    document.getElementById('delete').disabled=true;

}
function updatepage(str,fromFunction)
{
   
          if(fromFunction=='savedetails')
            {

               alert(str); 
              
               location.href='itemmaster.php';
               // location.reload();
       }
       if(fromFunction=='modifydata')
    {

               alert(str); 
               // location.reload();
                location.href='itemmaster.php';
  }
       if(fromFunction=='getdata')
        {     
          var fields = str.split('<--->');
    
             document.getElementById('itemid').value=fields[1]; 
             document.getElementById('balanceid').value=fields[2]; 
        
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
function adddetails()
{

     document.getElementById('id').disabled=true;
     document.getElementById('itemid').disabled=false;
     document.getElementById('balanceid').disabled=false;

     document.getElementById('itemid').focus();

    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;
    document.getElementById('save').disabled=false;
 
}
 function savedetails(){
      
        
        var modifybit=document.getElementById('modifybit').value;

      if(modifybit==0)
      {
        var name=document.getElementById('itemid').value;
        var balance=document.getElementById('balanceid').value;
        
        if (name=="")
        {
          alert("please enter item name");
          document.getElementById(name).focus();
          return false;
        }
        var url="itemmaster_ajax.php?sn=1&oper=savedetails&name="+name+"&balance="+balance+"&modifybit="+modifybit;
       // alert(url)
        postRequest(url,"savedetails");
      }
       else
      {
         var name=document.getElementById('itemid').value;
         var id=document.getElementById('id').value;
         var balance=document.getElementById('balanceid').value;
         var url="itemmaster_ajax.php?sn=1&oper=modifydata&name="+name+"&modifybit="+modifybit+"&id="+id+"&balance="+balance;
       // alert(url);
        postRequest(url,"modifydata");
      }
              
  }

  function deletedetails()
  {
    var id=document.getElementById('id').value;

    if (id==""){
      alert("Please select ID to delete");
      return false;
    }
    if(!confirm("Are you sure you want to delete this itemmaster?")){
      return false;
    }
    var url="itemmaster_ajax.php?sn=1&oper=deletedetails&id="+id;
    postRequest(url,"deletedetails");
  }

function searchdetails()
  {
    document.getElementById('id').disabled=false;
    document.getElementById('itemid').disabled=true;
    document.getElementById('balanceid').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('save').disabled=true;
    document.getElementById('new').disabled=true;
    document.getElementById('edit').disabled=false;
    document.getElementById('delete').disabled=false;
  }
  function getdata()
  {
     var sid = document.getElementById("id").value;
     if (sid==""){
      alert('Please select an ID to search');
      return;
    }
      var url="itemmaster_ajax.php?sn=1&oper=getdata&sid="+sid;
     postRequest(url,"getdata");
  }

  function canceldetails()
{ 
  // alert("hi");

 location.href='itemmaster.php';
}
function closedetails() 
{
 location.href="dashboard.php";
}