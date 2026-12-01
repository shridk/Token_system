<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function check_field() {
   
var table = document.getElementById('table_tax_payment');
var rowCount = table.rows.length;
			
for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];

var c = row.cells[5].childNodes[0];
var d = row.cells[6].childNodes[0];
var e = row.cells[7].childNodes[0];
var f = row.cells[8].childNodes[0];
var g = row.cells[9].childNodes[0];
       
 if (isNaN(c.value)) 
 {
    alert('Not a number');
	c.value='';
  }
  
  if (isNaN(d.value)) 
 {
    alert('Not a number');
	d.value='';
  }
  if (isNaN(e.value)) 
 {
    alert('Not a number');
	e.value='';
  }
  
   if (isNaN(f.value)) 
 {
    alert('Not a number');
	f.value='';
  }
  
   if (isNaN(g.value)) 
 {
    alert('Not a number');
	g.value='';
  }
   }
   
   
}
    </script>
	
	
<script type="text/javascript">
function check_field_amount() {
   
var table = document.getElementById('table_tax_payment_amount');
var rowCount = table.rows.length;
			
for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];

var p = row.cells[5].childNodes[0];
var q = row.cells[6].childNodes[0];

       
 if (isNaN(p.value)) 
 {
    alert('Not a number');
	p.value='';
  }
  
  if (isNaN(q.value)) 
 {
    alert('Not a number');
	q.value='';
  }
 
   }
   
   
}
    </script>
	
	
	
<script type="text/javascript">
function check_field1() {
 
var table = document.getElementById('table_tax_payment_amount');
var rowCount1 = table.rows.length;
			
for(var i=0; i<rowCount1; i++)
{

var row = table.rows[i];

var h = row.cells[5].childNodes[0];
var i = row.cells[6].childNodes[0];
      
 if (isNaN(h.value)) 
 {
    alert('Not a number');
	h.value='';
  }
  
  if (isNaN(i.value)) 
 {
    alert('Not a number');
	i.value='';
  }
 
  } 
   
}
    </script>
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

</script>

	<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

<script type="text/javascript" src="../../js/jquery.min.js"></script>
  <script type="text/javascript" src="../../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../../css/rainbow.css" />

  <script type="text/javascript" src="../../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../../css/jquery-ui.css" />

<style type="text/css">
	body { background: #fff; color: #333; font-family: helvetica, arial, sans-serif; margin: 30px; font-size: 15px;  }
	h1, h2, h3 { color: #000; }
	h2, h3 { margin: 30px 0 10px 0; }
	h2:first-child, h3:first-child { margin-top: 0; }
	p, .p { margin: 10px 0 20px 0; }
	input.time, input.date { font-size: 13px; }
	input.time { width: 80px; }
	input.date { width: 90px; }
	a { color: #00f; }
	h1 a { color: #000; }
	image { border: 0; }

	.example { border: 1px solid #ddd; background: #f4f4f4; padding: 10px; margin: 10px 0 30px 0; }
	.example h3 { margin: 0 0 10px 0; }
	.example p { margin: 20px 0 0 0; }

	.code { font-family: Consolas, Monaco, "Courier New", Courier; margin: 20px 0 0 0; background: #333; }

	#container { margin: 0 auto; width: 700px; }
	h1 { font-size: 3.8em; color: #000; margin: 0 0 35px 0; }
	h1 .small { font-size: 0.4em; }*/
	h1 a { text-decoration: none }*/
	h2 { font-size: 1.5em; color: #000; }
	.byline { font-size: 1.5em; font-weight: bold; margin: 20px 0 0 0; }
	.byline a { text-decoration: none; }
	.description { font-size: 1.2em; margin: 20px 0 40px 0; font-style: italic;}
	#download { float: right; padding-top: 35px; }
	pre { background: #000; color: #fff; padding: 15px;}
	hr { border: 0; width: 80%; border-bottom: 1px solid #aaa}
	.footer { text-align:center; padding-top:30px; font-style: italic; }

	div.ui-datepicker { font-size: 11px; }
  </style>
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>RECEIPT AND PAYMENT</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
   
    <script type="text/javascript" src="../../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>

</head>
<body>
<div id="art-page-background-middle-texture">
<div id="art-page-background-glare-wrapper">
    <div id="art-page-background-glare"></div>
</div>
<div id="art-main">
    <div class="cleared reset-box"></div>
    <div class="art-box art-sheet">
        <div class="art-box-body art-sheet-body">
            <div class="art-header">
                <div class="art-logo">
                                                <?php include('generic_logout.php'); ?>
                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
</div>
</div>
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
                <?php
				 include('read_xml_roles_forms.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?>
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        
                                                                            </div>
                                <div class="art-postcontent">


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script type="text/javascript">
function btnenable()
			{
			var a= document.getElementById("cmb_sar_no").value;
            
			if(a=='select')
			{
		alert("Select SAR No.");
			return false
			}
			}
</script>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title></title>
</head>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>RECEIPT AND PAYMENT</title>

<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />
<script type="text/javascript">
	
	
	function validatetxtbox(id)
	{
	  var str = document.getElementById(id).value;
	  var iChars = "!#$%^*[]\\\'/{}|\"<>`~";
	  for (var i = 0; i < document.getElementById(id).value.length; i++) {
	  
      if (iChars.indexOf(document.getElementById(id).value.charAt(i)) != -1) {
    		alert ("The box has special characters. \nThese are not allowed.\n");
			document.getElementById(id).value = '';
    		return false;
        }
    }
	  
	}
	
	
	function display_text(id)
{

if(id=='rd_payment_details')
{
for (var i=0; i < document.frm_add_tax_payment_register.rd_payment_details.length; i++)
{
 if(document.frm_add_tax_payment_register.rd_payment_details[i].checked)
 {
    str1 = document.frm_add_tax_payment_register.rd_payment_details[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_cin_no").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_cin_no").disabled = true;
	 document.getElementById("txt_cin_no").value = '';
	 }
 }
}
}
}
	
	
	function show_name(str)
{
 document.getElementById("tblhideresaddr").style.display = 'none';

if (str=="")
{
document.getElementById("txtHint").innerHTML="";
return;
}
if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
var myTable = document.getElementById('tblresaddr');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_name_tax_payment_registration.php?id="+str,true);
xmlhttp.send();
}


function show_generic_code()
{
var remarks = $("#txt_generic_remarks").val();
	var bt_update_remark = document.getElementById('btn_generic_remarks');

	if(remarks=='' || bt_update_remark.disabled == false)
	{
		return false ;
	}
	
var str1 = document.getElementById("txt_table_name").value;
var str2 = document.getElementById("txt_primary_field").value;
var str3 = document.getElementById("txt_form").value;
var str4 = document.getElementById("txt_client").value;
var str5 = document.getElementById("txt_f_year").value;
var str6 = document.getElementById("txt_form_name").value;
var str7 = document.getElementById("txt_update_file_name").value;
var str8 = document.getElementById("txt_cmb").value;

 var d= '';
        for (var i=0; i < document.frm_add_tax_payment_register.rd_payment_details.length; i++)
  		 {
   			if (document.frm_add_tax_payment_register.rd_payment_details[i].checked)
     		 {
       			 d = document.frm_add_tax_payment_register.rd_payment_details[i].value;
     		 }
   		}
	  var e = document.getElementById("txt_cin_no").value;
	  var f = document.getElementById("txt_name_client").value;
	  var g = document.getElementById("txt_company").value;
	  
	  var btn = document.getElementById("btn_tax_payment_register");
	 //2March 2018 no need to create task
  	 //var btn_creat_task = document.getElementById('bt_create_task');

	 var bt_save = document.getElementById('bt_save');
	
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='' && e!='select' && f!='' && g!='')
	  { 
	    var payment_details= '';
        for (var i=0; i < document.frm_add_tax_payment_register.rd_payment_details.length; i++)
  		 {
   			if (document.frm_add_tax_payment_register.rd_payment_details[i].checked)
     		 {
       			 payment_details = document.frm_add_tax_payment_register.rd_payment_details[i].value;
     		 }
   		}
	  
	   		//btn.disabled = true;
			//Commeted below line 3rd March 2018.. No need to create task...
			//btn_creat_task.style.display ='block' ;
	        bt_save.style.display ='none';
	  }
	  else
	  {
	   // btn.disabled = false;
	     return false;
	  }
	

		
if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
var myTable = document.getElementById('generic_code');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_generic_code.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8,true);
xmlhttp.send();
}



	
	</script>
	<script type = "text/javascript">
	function calculate_total()
	{
	
	var a= document.getElementById("txt_income_tax").value;
	var b= document.getElementById("txt_vat").value;
	var c= document.getElementById("txt_service_tax").value;
	var d= document.getElementById("txt_tds").value;
	var e= document.getElementById("txt_prof_tax").value;
	var f= document.getElementById("txt_interest").value;
	var g= document.getElementById("txt_e_payment_charges").value;
	var h= document.getElementById("txt_fees_other").value;
	var total = parseFloat(a) + parseFloat(b)+ parseFloat(c)+ parseFloat(d)+ parseFloat(e)+ parseFloat(f)+ parseFloat(g)+    parseFloat(h); 
	document.getElementById("txt_total").value = total ;
	}
	
	
	
	
	// TO upload File
function loadFile() {

	// Retrieve the FileList object from the referenced element ID
	var myFileList = document.getElementById('upload_file').files;
 
	// Grab the first File Object from the FileList
	var myFile = myFileList[0];
 
	// Set some variables containing the three attributes of the file
	var myFileName = myFile.name;
	var myFileSize = myFile.size;
	var myFileType = myFile.type;
 
	// Alert the information we just gathered
	alert("FileName: " + myFileName + "- FileSize: " + myFileSize + " - FileType: " + myFileType);
 
	// Let's upload the complete file object
	uploadFile(myFile);
}

function uploadFile(myFileObject) {

	// Open Our formData Object
	var formData = new FormData();
 
	// Append our file to the formData object
	// Notice the first argument "file" and keep it in mind
	formData.append('my_uploaded_file', myFileObject);

	// Create our XMLHttpRequest Object
	var xhr = new XMLHttpRequest();
 
	// Open our connection using the POST method
	xhr.open("POST", '../controller/upload_rectification_doc.php');

	// Send the file
	xhr.send(formData);
}
		
	</script>
<script type="text/javascript">
	function foo() {
    if( typeof foo.counter == 'undefined' ) {
        foo.counter = 1;
    }
    foo.counter++;
	var table = document.getElementById('table_tax_payment');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo.counter;
}
        function addRow(tableID) {
		
 
            var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo();
        }
 
        function deleteRow(tableID) {
            try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
	</script>
    
   <script type="text/javascript">
	function foo1() {
    if( typeof foo1.counter == 'undefined' ) {
        foo1.counter = 1;
    }
    foo1.counter++;
	var table = document.getElementById('table_tax_payment_amount');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo1.counter;
}
        function addRow1(tableID) {
		
 
            var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo1();
        }
 
        function deleteRow1(tableID) {
            try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
	</script>
<script type="text/javascript">
var prevRow = null;
var prevColor = null;
function toggle(it) {
  if (prevRow != null)
    {prevRow.style.backgroundColor = prevColor;}
  prevRow = it;
  prevColor = it.style.backgroundColor;
  if ((it.style.backgroundColor == "none") || (it.style.backgroundColor == ""))
    {it.style.backgroundColor = "#fecccc";}
  else
    {it.style.backgroundColor = "";}
}
</script>
<script type="text/javascript">
function caltot()
		{
	        var table = document.getElementById('table_tax_payment');
		    var addition = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox1 = row.cells[5].childNodes[0].value;
				var txtBox2 = row.cells[6].childNodes[0].value;
				var txtBox3 = row.cells[7].childNodes[0].value;
				var txtBox4 = row.cells[8].childNodes[0].value;
				var txtBox5 = row.cells[9].childNodes[0].value;
				
				if(txtBox1=='')
				{
				txtBox1=0;
				}
				
				if(txtBox2=='')
				{
				txtBox2=0;
				}
				
				if(txtBox3=='')
				{
				txtBox3=0;
				}
				
				if(txtBox4=='')
				{
				txtBox4=0;
				}
				
				if(txtBox5=='')
				{
				txtBox5=0;
				}
				
					
				var addition = parseFloat(txtBox1) + parseFloat(txtBox2)+ parseFloat(txtBox3)+ parseFloat(txtBox4)+ parseFloat(txtBox5);	
		      
				row.cells[10].childNodes[0].value = parseFloat(addition);
							
            }	 
			
			var table = document.getElementById('table_tax_payment');
		    var tot = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[10].childNodes[0].value;

				var tot = parseFloat(tot) + parseFloat(txtBox);					
		        
            }
			tot1 = tot.toFixed(2);
			
			document.getElementById('txt_grand_total').value = tot1;
			
			
			
		 var grand_total = document.getElementById('txt_grand_total').value
		 var payment = document.getElementById('txt_payment_total').value
		 if(payment=='')
		 {
		 payment=0;
		 }
		 var net_amount = parseFloat(grand_total) - parseFloat(payment);
		 net_amount = net_amount.toFixed(2);	
		 document.getElementById('txt_net_amount').value = net_amount;
			check_field() ;
				
		}
		
		
		function calctotal_tax_payment()
			{
			
			
			var table = document.getElementById('table_tax_payment_amount');
		    var tot = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[5].childNodes[0].value;
				var txtBox1 = row.cells[6].childNodes[0].value;
                  
				  if(txtBox=='')
				  {
				  txtBox=0;
				  }
				  
				  if(txtBox1=='')
				  {
				  txtBox1=0;
				  }
				var tot = parseFloat(txtBox) + parseFloat(txtBox1);					
		        
				row.cells[7].childNodes[0].value = parseFloat(tot);
            }
			check_field_amount() ;
			
		
			var table = document.getElementById('table_tax_payment_amount');
		    var tot = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[7].childNodes[0].value;

				var tot = parseFloat(tot) + parseFloat(txtBox);					
		        
            }
			tot1 = tot.toFixed(2);
			
			document.getElementById('txt_payment_total').value = tot1;
			
		
		var grand_total = document.getElementById('txt_grand_total').value
		 var payment = document.getElementById('txt_payment_total').value
		 if(payment=='')
		 {
		 payment=0;
		 }
		 var net_amount = parseFloat(grand_total) - parseFloat(payment);
		 net_amount = net_amount.toFixed(2);	
		 document.getElementById('txt_net_amount').value = net_amount;
		}
		
		
		
		
		
</script>
</head>

<?php
$count = 0;
$sql1=mysql_query("SELECT tpr_no from tax_payment_register order by tpr_no");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}
$var = $count + 1;
$code = 'TPR'.$var;
$date =date('d-m-Y');
?>  


<form name="frm_add_tax_payment_register" action="#" method="post" id="frm_add_tax_payment_register">
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>RECEIPT AND PAYMENT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>T.P.R No.<font color="#FF0000">*</font></b></label>
<input type="text" name="txt_tpr_no" id="txt_tpr_no" size="10" disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font> </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date;?>" disabled="disabled" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_name(this.value)" disabled="disabled">
    <option value="select">Select</option>
	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	
	?>
	
	
	<?php
    if(isset($_POST['token_no']))
	{
	    echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";
	}
	else
	{
	    echo " <option value='select' selected='selected'>Select</option>";
		$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
		while($r4 = mysql_fetch_assoc($sql4))
		{
	  		echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
		}
	}
	
	?>
	</select>
	
</td>
</tr>


<!--<table id="tblhideresaddr" border="1"  align="center" width="750"><tbody> 
-->
<?php 
if(isset($_POST['token_no']))
{
$sql = mysql_query("select * from client_info where token_no='$_POST[token_no]'");

$row = mysql_fetch_assoc($sql);

	$sq_code = mysql_query("select * from customer_master where cust_name='$row[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];
    $financial_year = $row['year'];
}

?>



<tr><td width="350"><label><b>Name Of Client<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_client" id="txt_name_client" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>" maxlength ="50" disabled="disabled"></td></tr>



<tr><td><label><b>Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_company" id="txt_company" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>

<tr><td width="350"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled" /></td></tr>
<input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/>
<table align="center" border="1" width="750">


<tr><td width="350"><label><b>Payment Details<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_payment_details" id ="rd_payment_details" value="yes" />Yes&nbsp;&nbsp;<input type="radio" name="rd_payment_details" id ="rd_payment_details" value="no" />No</td></tr>


<tr><td><label><b>Type<font color="#FF0000">*</font></b></label></td><td><select name="txt_cin_no" id = "txt_cin_no">
<option selected="selected" value="select">Select</option>
<option>Task Amount</option><option>Interest 
Amount</option><option>E- Payment</option><option>Fees</option><option>Misc</option></select></td></tr>

<tr style="display:none;"><td><label><b>Period </b></label></td><td><input type="text" name="txt_period" id="txt_period" size="10" disabled="disabled" /><button id="f_btn2">...</button><label><b>&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;</b></label><input type="text" name="txt_period_to" id="txt_period_to" size="10" disabled="disabled" /><button id="f_btn3">...</button></td></tr>
</table>
<table width="750" border="1">
<tr><td colspan="10"><b><center>Receipt</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('table_tax_payment')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('table_tax_payment')" onmouseout="caltot();" /></td></tr>
<tr><td width="70"><b><center>Sr.No</center></b></td><td width="80"><b><center>Task</center></b></td><td width="200" colspan="2"><b><center>Period<br />(e.g - dd/mm/yyyy)</center></b></td></b></td><td width="80"><b><center>Task Amount</center></b></td><td width="80"><b><center>Interest <br />Amount</b></center></td><td width="80"><b><center>E- Payment</center></b></td><td width="80"><b><center>Fees</center></b></td><td width="80"><b><center>Misc.</center></b></b></td><td width="60"><b><center>Total</center></b></b></td></tr>
<tr><td></td><td></td><td width="100"><b><center>From</center></b></td><td width="100"><b><center>To</center></b></td><td colspan="6"></td></tr>
</table>

<table width="750" id="table_tax_payment" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="20"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="100"><select name="txt_task_name" id="txt_task_name" style="width:60px;"><option value="">Select</option>
<?php $sql_task_name = mysql_query("select task_name from tasks order by task_name");
		while($r_task_name = mysql_fetch_assoc($sql_task_name))
		{
	  		echo "<option value='$r_task_name[task_name]'> $r_task_name[task_name] </option>";
		}
?>
<!--<option value="">Select</option><option>INCOME TAX</option><option>VAT</option><option>CST</option><option>SERVICE TAX</option><option>TDS</option><option>PROF. TAX</option><option>LBT</option><option>OTHER</option>--></select>
</td>
<td width="40"><input type="text" name="txt_from_period" id="txt_from_period" size="10" /></td>
<td width="40"><input type="text" name="txt_to_period" id="txt_to_period" size="10" /></td>
<td width="40"><input type="text" name="txt_task_amount" id="txt_task_amount" size="6" onkeyup="caltot();"  /></td>
<td width="80"><input type="text" name="txt_interest_amount" id="txt_interest_amount" size="6" onkeyup="caltot();"/></td>
<td width="100"><input type="text" name="txt_e_payment" id="txt_e_payment" size="6" onkeyup="caltot();calctotal()" onfocus="calctotal();" onblur="calctotal()"  /></td>
<td width="100"><input type="text" name="txt_fees" id="txt_fees" size="6" onkeyup="caltot();" /></td>
<td width="100"><input type="text" name="txt_misc" id="txt_misc" size="6" onkeyup="caltot();"  /></td>
<td width="100"><input type="text" name="txt_total" id="txt_total" size="6" onfocus="caltot()" disabled="disabled" /></td>
</tr>
</table> 
<table width="750">
<tr><td width="700"><b>Grand Total</b></td><td><input type="text" name="txt_grand_total" id="txt_grand_total" size="8" onfocus="calctotal()" disabled="disabled" /></td></tr>
</table>



<table width="750" border="1">
<tr><td colspan="10"><b><center>Payment</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('table_tax_payment_amount')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('table_tax_payment_amount')" onmouseout="calctotal_tax_payment();" /></td></tr>
<tr><td width="30"><b><center>Sr.No</center></b></td><td width="120"><b><center>Task</center></b></td><td colspan="2" width="200"><b><center>Period<br />(e.g - dd/mm/yyyy)</center></b></td><td width="80"><b><center>Payment Amount</center></b></td><td width="80"><b><center>Interest Amount</center></b></td><td width="80"><b><center>Total Payment Amount</center></b></td><td width="70"><b><center>Payment Date</center></b></td><td width="65"><b>CIN Number</b></td></tr>
<tr><td></td><td></td><td width="100"><b><center>From</center></b></td><td width="100"><b><center>To</center></b></td><td colspan="6"></td></tr>

</table>

<table  width="750" id="table_tax_payment_amount" border="1"><tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD><td width="5"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="60"><select name="txt_task_name" id="txt_task_name" style="width:70px;">
<option value="">Select</option><!--<option>INCOME TAX</option>-->

 <?php $sql_task_name = mysql_query("select task_name from tasks order by task_name");
		while($r_task_name = mysql_fetch_assoc($sql_task_name))
		{
	  		echo "<option value='$r_task_name[task_name]'> $r_task_name[task_name] </option>";
		}
?>
<!--<option>INCOME TAX</option><option>VAT</option><option>CST</option><option>SERVICE TAX</option><option>TDS</option><option>PROF. TAX</option><option>LBT</option><option>OTHER</option>--></select>
</td>
<td width="40"><input type="text" name="txt_from_period_payment" id="txt_from_period_payment" size="10" /></td>
<td width="40"><input type="text" name="txt_to_period_payment" id="txt_to_period_payment" size="10" /></td>
<td width="40"><input type="text" name="txt_payment_amount" id="txt_payment_amount" size="6" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment();"  /></td>
<td width="40"><input type="text" name="txt_payment_interest_amount" id="txt_payment_interest_amount" size="8" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment()" /></td>
<td width="40"><input type="text" name="txt_total_payment_amount" id="txt_total_payment_amount" size="6" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment()"  disabled="disabled" /></td>
<td width="40"><input type="text" name="txt_payment_date" id="txt_payment_date" size="6" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment()"  /></td>
<td width="40"><input type="text" name="txt_cin_number" id="txt_cin_number" size="6" onkeyup="calctotal_tax_payment()"  /></td>
</tr>
</table> 
<table width="750">
<tr><td width="485"><b>Payment</b></td><td><input type="text" name="txt_payment_total" id="txt_payment_total" size="6" onfocus="calctotal_tax_payment()" disabled="disabled"  /></td></tr>
<tr><td width="485"><b>Net Amount</b></td><td><input type="text" name="txt_net_amount" id="txt_net_amount" size="6" onfocus="calctotal_tax_payment()" disabled="disabled"  /></td></tr>

</table>


<table width="750" style="display:none;">
<tr><td colspan="2" align="center"><b>Taxes</b></td></td>

<tr><td><label><b>1.Income Tax </b></label></td><td><input type="text" name="txt_income_tax" id="txt_income_tax" size="50" onkeyup="calculate_total();" value="0"></td></tr>

<tr><td><label><b>2.VAT </b></label></td><td><input type="text" name="txt_vat" id="txt_vat" size="50" onblur="validatetxtbox(this.id);"  value="0" onkeyup="calculate_total();"></td></tr>

<tr><td><label><b>3.Service Tax</b></label></td><td><input type="text" name="txt_service_tax" id="txt_service_tax" size="50" onkeyup="calculate_total();" value="0"></td></tr>

<tr><td><label><b>4.TDS</b></label></td><td><input type="text" name="txt_tds" id="txt_tds" size="50" onkeyup="calculate_total();" value="0"></td></tr>

<tr><td><label><b>5.Prof. Tax</b></label></td><td><input type="text" name="txt_prof_tax" id="txt_prof_tax" size="50" onkeyup="calculate_total();" value="0"></td></tr>

<tr><td><label><b>Interest</b></label></td><td><input type="text" name="txt_interest" id="txt_interest" size="50" onkeyup="calculate_total();" value="0"></td></tr>

<tr><td><label><b>E Payment Charges</b></label></td><td><input type="text" name="txt_e_payment_charges" id="txt_e_payment_charges" size="50" onkeyup="calculate_total();" value="0"></td></tr>

<tr><td><label><b>Fees And Other</b></label></td><td><input type="text" name="txt_fees_other" id="txt_fees_other" size="50" onkeyup="calculate_total();" value="0"></td></tr>

<tr><td><label><b>Total</b></label></td><td><input type="text" name="txt_total" id="txt_total" size="50" onkeyup="calculate_total();" value="0" disabled="disabled"></td></tr>
</table>
<table width="750" border="1">
<tr><td width="350"><label><b>Cheque Number </b></label><input type="text" name="txt_cheque_number" id="txt_cheque_number" size="25" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td><td><b>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" name="txt_cheque_date" id="txt_cheque_date" size="25" disabled="disabled"/><button id="f_btn4">...</button></td></tr>

<tr><td><label><b>Bank</b></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txt_bank" id="txt_bank" size="25"></td><td><label><b>Branch</b></label>&nbsp;&nbsp;<input type="text" name="txt_branch" id="txt_branch" size="25"></td></tr>

<tr style="display:none"><td><label><b>Receiver</b></label></td>
<td><select name="txt_receiver" id="txt_receiver">
<option value=''>Select</option>
<?php
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
?>
</select></td></tr>


<tr style="display:none"><td><label><b>Attended By</b></label></td>
<td><select name="txt_attended_by" id="txt_attended_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_attended = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_attended[emp_no]'>$row_for_attended[emp_name]</option>";
}

?>
</select></td></tr>

<tr style="display:none"><td><label><b>Authorized By</b></label></td>
<td><select name="txt_authorised_by" id="txt_authorised_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_authorized = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_authorized[emp_no]'>$row_for_authorized[emp_name]</option>";
}

?>
</select></td></tr>

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_tax_payment_register" id="btn_tax_payment_register" value="Save" onclick="add_tax_payment_register(); show_generic_code();"   /></center>
</td></tr>
<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="tax_payment_register" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="tpr_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="Tax Payment" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="tax_payment_update.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_tpr_no" />
</td>
</tr>
</table>
</form>

<table width="750">
<!-- 2March 2018 no nned to create task -->
<!--tr>
<td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
</center>
</td>
</tr-->

</table>
<table width="750" id="generic_code">
<tbody>


</tbody>
</table>
<center><div id="error"></div></center>
<?php	
include("generic_remarks.php"); 
generic_remarks('tax_payment_register','tpr_no',$code,'Add','TPR');
?>
</tr></table>










<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->


<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  <script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_period",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_period_to",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  <script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_cheque_date",
        trigger    : "f_btn4",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 50%;">
        
    </div>
    </div>
</div>

                </div>
                <div class="cleared"></div>
                </div>

		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cleared"></div>
            <div class="art-footer">
                <div class="art-footer-body">
                    <a href="#" class="art-rss-tag-icon" title="RSS"></a>
                            <div class="art-footer-text">
                               

<p>Copyright © 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
     <p class="art-page-footer">Copyright © 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>

