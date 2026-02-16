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

function load(inputid, ajaxpage)
{
    $('#' + inputid).autocomplete(ajaxpage, {
        width: 260,
        matchContains: true,
        mustMatch: false,
        selectFirst: false
    });
}

function updatepage(str,fromFunction)
{
   
          if(fromFunction=='savedetails')
            {
               alert(str);
               location.href='issuedtransaction.php';
       }
       if(fromFunction=='modifydata')
    {

               alert(str); 
                location.href='issuedtransaction.php';
  }
       /*if(fromFunction=='getdata')
        {     
          var fields = str.split('<--->');
    
           document.getElementById('dateid').value=fields[1];
           document.getElementById('itemid').innerHTML=fields[14];
           document.getElementById('qtyid').value=fields[3];
            document.getElementById('modelid').value=fields[4];
           document.getElementById('issuedid').value=fields[5];
           document.getElementById('srid').value=fields[6];
           document.getElementById('descriptionid').value=fields[7];
           document.getElementById('manufacturerid').value=fields[8];
           document.getElementById('balanceid').value=fields[9];
           document.getElementById('warratyid').value=fields[10];
           document.getElementById('issuedqty').value=fields[11];
           document.getElementById('serverid').value=fields[12];
          document.getElementById('closingid').value=fields[13];
    
        
       }*/

  if(fromFunction=='getdata')
        {     
          console.log(str);
          var fields = str.split('<--->');
    
           document.getElementById('dateid').value=fields[1];
           document.getElementById('itemid').innerHTML=fields[11];
           document.getElementById('qtyid').value=fields[3];
            document.getElementById('modelid').value=fields[4];
           document.getElementById('manufacturerid').value=fields[8];
           document.getElementById('warratyid').value=fields[10];
          
    
        
       }

         if(fromFunction=='getdata1')
        {     
          console.log(str);
          var fields = str.split('<--->');
    
           document.getElementById('dateid').value=fields[1];
           document.getElementById('itemid').innerHTML=fields[14];
            document.getElementById('qtyid').value=fields[3];
           document.getElementById('modelid').value=fields[4];
           document.getElementById('issuedid').value=fields[5];
           document.getElementById('srid').value=fields[6];
           document.getElementById('descriptionid').value=fields[7];
           document.getElementById('manufacturerid').value=fields[8];
           document.getElementById('issuedqty').value=fields[9];
           document.getElementById('warratyid').value=fields[10];
           document.getElementById('balanceid').value=fields[11];
           document.getElementById('serverid').value=fields[12];
           document.getElementById('closingid').value=fields[13];
          
    
        
       }
           if (fromFunction=='deletedetails'){
            alert(str);
             location.href='issuedtransaction.php';
          }
         if (fromFunction=='search'){
            alert(str);
            // location.reload();
          }
          if(fromFunction=='setqty')
          {
            //alert(str);
            document.getElementById('qtyid').value=str;
          }
       }

 function savedetails(){
        //alert("HIII");

      var modifybit=document.getElementById('modifybit').value;

        if (modifybit==0)
        {
        var id=document.getElementById('id').value;
        var date=document.getElementById('dateid').value;
        var item=document.getElementById('itemid').value;
        var issued=document.getElementById('issuedid').value;
        var sr=document.getElementById('srid').value;
        var manufacturer=document.getElementById('manufacturerid').value;
        var balance=document.getElementById('balanceid').value;
        var model=document.getElementById('modelid').value;
        var server=document.getElementById('serverid').value;
        var qty=document.getElementById('qtyid').value;
        var description=document.getElementById('descriptionid').value;
        var warranty=document.getElementById('warratyid').value;
        var issuedqty=document.getElementById('issuedqty').value;
        var closing=document.getElementById('closingid').value;

         if(date=="")
         {
          alert("Please select date");
          return false;
         }
        
        // supplier_name=document.getElementById('supplier_name').value;

        // if (item=="")
        // {
        //   alert("please enter branch name");
        //   document.getElementById(itemid).focus();
        //   return false;
        // }
        var url="issuedtransaction_ajax.php?sn=1&oper=savedetails&item="+item+"&date="+date+"&balance="+balance+"&issued="+issued+"&model="+model+"&sr="+sr+"&server="+server+"&manufacturer="+manufacturer+"&qty="+qty+"&description="+description+"&warranty="+warranty+"&issuedqty="+issuedqty+"&closing="+closing+"&modifybit="+modifybit;
       // alert(url);
        postRequest(url,"savedetails");
 }
      else
      {   
        var id=document.getElementById('id').value;
        var date=document.getElementById('dateid').value;
        var item=document.getElementById('itemid').value;
        var issued=document.getElementById('issuedid').value;
        var sr=document.getElementById('srid').value;
        var manufacturer=document.getElementById('manufacturerid').value;
        var balance=document.getElementById('balanceid').value;
        var model=document.getElementById('modelid').value;
        var server=document.getElementById('serverid').value;
        var qty=document.getElementById('qtyid').value;
        var description=document.getElementById('descriptionid').value;
        var warranty=document.getElementById('warratyid').value;
        var issuedqty=document.getElementById('issuedqty').value;
        var closing=document.getElementById('closingid').value;
        
         var url="issuedtransaction_ajax.php?sn=1&oper=modifydata&item="+item+"&date="+date+"&balance="+balance+"&issued="+issued+"&model="+model+"&sr="+sr+"&server="+server+"&manufacturer="+manufacturer+"&qty="+qty+"&description="+description+"&warranty="+warranty+"&issuedqty="+issuedqty+"&closing="+closing+"&modifybit="+modifybit+"&id="+id;
       // alert(url);
        postRequest(url,"modifydata");
      }
              
    }

function adddetails()  {

         document.getElementById('id').disabled=true;
         document.getElementById('dateid').disabled=false;
         document.getElementById('itemid').disabled=false;
         document.getElementById('issuedid').disabled=false;
         document.getElementById('srid').disabled=false;disabled=false
         document.getElementById('manufacturerid').disabled=false;
         document.getElementById('balanceid').disabled=false;
         document.getElementById('balanceid').readOnly=true;
         document.getElementById('modelid').disabled=false;
         document.getElementById('serverid').disabled=false;
         document.getElementById('qtyid').disabled=false;
         document.getElementById('descriptionid').disabled=false;
         document.getElementById('warratyid').disabled=false;
         document.getElementById('issuedqty').disabled=false;
         document.getElementById('closingid').disabled=false;
         document.getElementById('closingid').readOnly=true;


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
         document.getElementById('itemid').disabled=true;true
         document.getElementById('issuedid').disabled=true;
         document.getElementById('srid').disabled=false;disabled=true
         document.getElementById('manufacturerid').disabled=true;
         document.getElementById('balanceid').disabled=true;
         document.getElementById('modelid').disabled=true;
         document.getElementById('serverid').disabled=true;
         document.getElementById('qtyid').disabled=true;
         document.getElementById('descriptionid').disabled=true;
         document.getElementById('warratyid').disabled=true;
         document.getElementById('issuedqty').disabled=true;
         document.getElementById('closingid').disabled=true;


         document.getElementById('itemid').focus();

    document.getElementById('new').disabled=true;
    document.getElementById('search').disabled=true;
    document.getElementById('delete').disabled=false;
    document.getElementById('save').disabled=true;
    document.getElementById('edit').disabled=false;
}

 function getdata()
  {
     var sid = document.getElementById("itemid").value;
     
      var url="issuedtransaction_ajax.php?sn=1&oper=getdata&sid="+sid;
     // alert(url)
     postRequest(url,"getdata");
  }

 function getdata1()
  {
     var sid = document.getElementById("id").value;
     
      var url="issuedtransaction_ajax.php?sn=1&oper=getdata1&sid="+sid;
     // alert(url)
     postRequest(url,"getdata1");
  }

  function editdetails()
  {

         document.getElementById('modifybit').value=1;
         document.getElementById('id').disabled=true;
         document.getElementById('dateid').disabled=false;
         document.getElementById('itemid').disabled=false;
         document.getElementById('issuedid').disabled=false;
         document.getElementById('srid').disabled=false;disabled=false
         document.getElementById('manufacturerid').disabled=false;
         document.getElementById('balanceid').disabled=false;
         document.getElementById('modelid').disabled=false;
         document.getElementById('serverid').disabled=false;
         document.getElementById('qtyid').disabled=false;
         document.getElementById('descriptionid').disabled=false;
         document.getElementById('warratyid').disabled=false;
         document.getElementById('issuedqty').disabled=false;
         document.getElementById('closingid').disabled=false;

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
    if(!confirm("Are you sure you want to delete this issuedtransaction?")){
      return false;
    }
    var url="issuedtransaction_ajax.php?sn=1&oper=deletedetails&id="+id;
    postRequest(url,"deletedetails");
  }

function canceldetails()
{ 
  // alert("hi");

 location.href='issuedtransaction.php';
}
function closedetails() 
{
 location.href="dashboard.php";
}
function setqty()
{
    var item=document.getElementById('itemid').value;
    var item1=item.split('--');
    var itemid=item1[0];
    var url="issuedtransaction_ajax.php?&oper=setqty&itemid="+itemid;
    postRequest(url,"setqty");
}
function calstock()
{
  var issueqty=document.getElementById('issuedqty').value;
  if(issueqty=="")
  {
    issueqty=0;
  }
  var noqty=document.getElementById('qtyid').value;
   if(noqty=="")
  {
    noqty=0;
  }
      var balqty=parseInt(noqty)- parseInt(issueqty);

  if(balqty>0)
    {
       document.getElementById('balanceid').value=balqty;
       document.getElementById('closingid').value=balqty;
    }
    else
    {
      alert("Please enter issue qty less than no of qty.");
      document.getElementById('issuedqty').value="";
      document.getElementById('issuedqty').focus();
      return false;
    }

}