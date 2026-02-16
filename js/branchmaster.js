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
                location.href='branchmaster.php';
                // location.reload();
       }
       if(fromFunction=='modifydata')
    {

               alert(str); 
               location.href='branchmaster.php';
  }
       if(fromFunction=='getdata')
        {     
          var fields = str.split('<--->');
    
             document.getElementById('name').value=fields[1];
             document.getElementById('regionid').value=fields[2];
             // document.getElementById('region_name').value=fields[3];

        
       }
           if (fromFunction=='deletedetails'){
            alert(str);
            location.reload();
          }
         if (fromFunction=='search'){
            alert(str);
            location.reload();
          }
       
       }
function savedetails(){
      
        
        var modifybit=document.getElementById('modifybit').value;

      if(modifybit==0)
      {
        var name=document.getElementById('name').value;
        var regionid=document.getElementById('regionid').value;
        if (name=="")
        {
          alert("please enter branch name");
          document.getElementById(name).focus();
          return false;
        }
        var url="branchmaster_ajax.php?sn=1&oper=savedetails&name="+name+"&regionid="+regionid+"&modifybit="+modifybit;
      //  alert(url)
        postRequest(url,"savedetails");

      }
 else
      {
         var name=document.getElementById('name').value;
         var id=document.getElementById('id').value;
         var regionid=document.getElementById('regionid').value;
         var url="branchmaster_ajax.php?sn=1&oper=modifydata&name="+name+"&modifybit="+modifybit+"&id="+id+"&regionid="+regionid;
      //  alert(url);
        postRequest(url,"modifydata");
      }
              
  }
    function searchdetails()
  {
    document.getElementById('id').disabled=false;
    document.getElementById('name').disabled=true;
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
      var url="branchmaster_ajax.php?sn=1&oper=getdata&sid="+sid;
     postRequest(url,"getdata");
  }

function adddetails()
{

     document.getElementById('id').disabled=true;
     document.getElementById('name').disabled=false;
     document.getElementById('regionid').disabled=false;

     document.getElementById('name').focus();

    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=true;
    document.getElementById('save').disabled=false;
 
}

function editdetails()
{
  document.getElementById('modifybit').value=1;

  document.getElementById('id').disabled=true;
  document.getElementById('name').disabled=false;
  document.getElementById('regionid').disabled=false;

  // document.getElementById('modifybit').value=1;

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
    if(!confirm("Are you sure you want to delete this branchmaster?")){
      return false;
    }
    var url="branchmaster_ajax.php?sn=1&oper=deletedetails&id="+id;
    postRequest(url,"deletedetails");
  }

  function canceldetails()
{ 
  // alert("hi");

 location.href='branchmaster.php';
}
function closedetails() 
{
 location.href='dashboard.php';
}


function loadBranch() {
  // var region = $('#regionid').val();
  var region=document.getElementById('regionid').value;  
  // emptyDiv();
  // alert(region);
 $.ajax({
    type : "post",
    url  : "branchmaster_ajax.php?oper=loadbranch&region="+region,
    success : function(result) {            
      document.getElementById('name').innerHTML=result;
      if(region=='ALL') {
       document.getElementById('name').disabled=true;
      }
      else {
        document.getElementById('name').disabled=false;
      }        
            // showData();
    }
  });
}
