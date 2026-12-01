<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head><script type="text/javascript">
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
    <title>UPDATE RECEIPT AND PAYMENT</title>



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
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>TAX PAYMENT REGISTER</title>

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
for (var i=0; i < document.frm_update_tax_payment_register.rd_payment_details.length; i++)
{
 if(document.frm_update_tax_payment_register.rd_payment_details[i].checked)
 {
    str1 = document.frm_update_tax_payment_register.rd_payment_details[i].value;
	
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
		
		

	</script>
<script type="text/javascript">
	function foo() {
   
    
	var table = document.getElementById('table_tax_payment');
 
    var rowCount = table.rows.length;
	
	rowCount1 = rowCount - 1;
	foo.counter = rowCount1 + 1;
			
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
	function foo1() {
    
	var table = document.getElementById('table_tax_payment_amount');
 
    var rowCount = table.rows.length;
	
	rowCount2 = rowCount - 1;
	foo1.counter = rowCount2 + 1;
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

</head>

<form name="frm_update_tax_payment_register" action="../reports/tax_payment_update.php" target="_blank" method="post" id="frm_update_tax_payment_register">
<input type="text" name="cmb_tpr_no" id="cmb_tpr_no" value="<?php echo $_POST['cmb_tpr_no']; ?>" style="display:none" />
<?php

$sql = mysql_query("select * from tax_payment_register where tpr_no='$_POST[cmb_tpr_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['tpr_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>
<?php
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}
?>
<table align="center" border="1" width="750">
<tr><td colspan="2"><center><h2>RECEIPT AND PAYMENT</h2></center></td></tr>
<tr><td colspan="2" align="center"><label><b>T.P.R No.<font color="#FF0000">*</font></b></label>
<input type="text" name="txt_tpr_no" id="txt_tpr_no" size="10" onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['tpr_no']; ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font> </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
<!--   <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php /* echo $row['token_no'];*/ ?></option>
-->	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	
	?>
	<?php
	
	if ($_POST['txt_origin'] == 'client_token')
    { echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";}
	else if ($_POST['txt_origin'] == 'direct_update_forms')
	{
	echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");	
	}
	else
	{echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";}
	?>
	</select>
	
   <input type="text" name="txt_origin" id="txt_origin" value="<?php if ($_POST['txt_origin'] == 'client_token')
    { echo $_POST['token_no'];}
	else if ($_POST['txt_origin'] == 'direct_update_forms')
	{
	echo $row['token_no'];
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");	
	}
	else
	{echo $row['token_no'];} ?>" style="display:none" >
</td>
</tr>

<tr><td> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[tpr_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".dateconvert($r_form_token_date['date']);
	  echo "</td></tr>";
	  }
	}
?>
</table>
</td></tr>
<tr><td><label><b>Name Of Client<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_client" id="txt_name_client" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_client']; ?>"></td></tr>

<tr><td><label><b>Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_company" id="txt_company" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['company']; ?>"></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>" disabled="disabled"/></td></tr>

<tr><td width="350"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" disabled="disabled" value = "<?php echo $row['year'];?>" /> </td></tr>

<tr><td width="350"><label><b>Payment Details<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_payment_details" id ="rd_payment_details" value="yes" <?php if($row['payment_details']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes&nbsp;&nbsp;<input type="radio" name="rd_payment_details" id ="rd_payment_details" value="no"  <?php if($row['payment_details']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Type<font color="#FF0000">*</font></b></label></td><td><select name="txt_cin_no" id = "txt_cin_no">
<?php echo "<option value = '$row[cin_no]' selected = 'selected'>$row[cin_no]</option>";?>
<option>Task Amount</option><option>Interest 
Amount</option><option>E- Payment</option><option>Fees</option><option>Misc</option></select></td></tr>

<tr style="display:none"><td><label><b>Period </b></label></td><td><input type="text" name="txt_period" id="txt_period" size="10" disabled="disabled" value="<?php echo dateconvert($row['period']); ?>"/><button id="f_btn2">...</button><label><b>&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;</b></label><input type="text" name="txt_period_to" id="txt_period_to" size="10" disabled="disabled" value="<?php echo dateconvert($row['period_to']); ?>"/><button id="f_btn3">...</button></td></tr>

</table>

<table width="750" border="1">
<tr><td colspan="10"><b><center>Receipt</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('table_tax_payment')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('table_tax_payment')" onmouseout="caltot();" /></td></tr>
<tr><td width="80"><b><center>Sr.No</center></b></td><td width="120"><b><center>Task</center></b></td><td width="220" colspan="2"><b><center>Period<br />(e.g - dd/mm/yyyy)</center></b></td></b></td><td width="80"><b><center>Task Amount</center></b></td><td width="80"><b><center>Interest <br />Amount</b></center></td><td width="80"><b><center>E- Payment</center></b></td><td width="80"><b><center>Fees</center></b></td><td width="80"><b><center>Misc.</center></b></b></td><td width="60"><b><center>Total</center></b></b></td></tr>
<tr><td></td><td></td><td width="110"><b><center>From</center></b></td><td width="110"><b><center>To</center></b></td><td colspan="6"></td></tr>
</table>

<table width="750" id="table_tax_payment" border="1">
<?php 
$i=1;
$sql5 = mysql_query("select * from tax_payment_details where reciept_no='$_POST[cmb_tpr_no]' order by sir_no");
while($row_h = mysql_fetch_assoc($sql5))
{
?>
<tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="100"><select name="txt_task_name" id="txt_task_name" style="width:80px;">
<?php echo "<option value = '$row_h[task_name]' selected = 'selected'>$row_h[task_name]</option>";?>

 <?php $sql_task_name = mysql_query("select task_name from tasks order by task_name");
		while($r_task_name = mysql_fetch_assoc($sql_task_name))
		{
	  		echo "<option value='$r_task_name[task_name]'> $r_task_name[task_name] </option>";
		}
?>
<!--<option>INCOME TAX</option><option>VAT</option><option>CST</option><option>SERVICE TAX</option><option>TDS</option><option>PROF. TAX</option><option>LBT</option><option>OTHER</option>--></select>
</td>
<td width="40"><input type="text" name="txt_from_period" id="txt_from_period" size="10" value="<?php echo $row_h['period_from']; ?>" /></td>
<td width="40"><input type="text" name="txt_to_period" id="txt_to_period" size="10" value="<?php echo $row_h['period_to']; ?>" /></td>
<?php if($row_h['task_amount']==0) { 
$row_h['task_amount']=''; 
} ?>
<td width="40"><input type="text" name="txt_task_amount" id="txt_task_amount" size="6" value="<?php echo $row_h['task_amount']; ?>" onkeyup="caltot();" onfocus="caltot()" onblur="caltot()"  /></td>
<?php if($row_h['interst_amount']==0) 
{ 
$row_h['interst_amount']=''; 
} ?>
<td width="80"><input type="text" name="txt_interest_amount" id="txt_interest_amount" size="6" value="<?php echo $row_h['interst_amount']; ?>" onkeyup="caltot();" onfocus="caltot()" onblur="caltot()" /></td>
<?php if($row_h['e_payment']==0) { $row_h['e_payment']=''; } ?>
<td width="100"><input type="text" name="txt_e_payment" id="txt_e_payment" size="6"  value="<?php echo $row_h['e_payment']; ?>" onkeyup="caltot();" onfocus="caltot()" onblur="caltot()"  /></td>
<?php if($row_h['fees']==0) { $row_h['fees']='';} ?>
<td width="100"><input type="text" name="txt_fees" id="txt_fees" size="6" value="<?php echo $row_h['fees']; ?>" onkeyup="caltot();" onfocus="caltot()" onblur="caltot()"  /></td>
<?php if($row_h['misc']==0) { $row_h['misc']=''; } ?>
<td width="100"><input type="text" name="txt_misc" id="txt_misc" size="6" value="<?php echo $row_h['misc']; ?>" onkeyup="caltot()" onfocus="caltot();" onblur="caltot()" /></td>
<td width="100"><input type="text" name="txt_total" id="txt_total" size="5" value="<?php echo $row_h['total']; ?>" onkeyup="caltot();" onfocus="caltot();" onblur="caltot();"  disabled="disabled"  /></td>
</tr>
<?php
$i=$i+1 ;
 }

?>
</table> 
<table width="750">
<tr><td width="700"><b>Grand Total</b></td><td><input type="text" name="txt_grand_total" id="txt_grand_total" size="5" disabled="disabled" value="<?PHP echo $row['grand_total']; ?>" onfocus="calctotal()" /></td></tr>
</table>


<table width="750" border="1">
<tr><td colspan="10"><b><center>Payment</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('table_tax_payment_amount')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('table_tax_payment_amount')" onmouseout="calctotal_tax_payment();" /></td></tr>
<tr><td width="80"><b><center>Sr.No</center></b></td><td width="100"><b><center>Task</center></b></td><td colspan="2" width="200"><b><center>Period<br />(e.g - dd/mm/yyyy)</center></b></td><td width="80"><b><center>Payment Amount</center></b></td><td width="80"><b><center>Interest Amount</center></b></td><td width="90"><b><center>Total Payment Amount</center></b></td><td width="80"><b><center>Payment Date</center></b></td><td><b>CIN Number</b></td></tr>
<tr><td></td><td></td><td width="100"><b><center>From</center></b></td><td width="100"><b><center>To</center></b></td><td colspan="6"></td></tr>

</table></table>

<table  width="750" id="table_tax_payment_amount" border="1">
<?php 
$s=1;
$sql_amount = mysql_query("select * from tax_payment_amount_details where tpr_no='$_POST[cmb_tpr_no]' order by sr_no");
while($row_a = mysql_fetch_assoc($sql_amount))
{
?>
<tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $s; ?>" disabled="disabled" /></td><td width="60"><select name="txt_task_name" id="txt_task_name" style="width:80px;">
<?php echo "<option value = '$row_a[task_name]' selected = 'selected'>$row_a[task_name]</option>";?>
 <?php $sql_task_name = mysql_query("select task_name from tasks order by task_name");
		while($r_task_name = mysql_fetch_assoc($sql_task_name))
		{
	  		echo "<option value='$r_task_name[task_name]'> $r_task_name[task_name] </option>";
		}
?>
<!--<option>INCOME TAX</option><option>VAT</option><option>CST</option><option>SERVICE TAX</option><option>TDS</option><option>PROF. TAX</option><option>LBT</option><option>OTHER</option>--></select>
</td>
<td width="40"><input type="text" name="txt_from_period_payment" id="txt_from_period_payment" size="10" value="<?php echo $row_a['from_period_payment'] ?>"  /></td>
<td width="40"><input type="text" name="txt_to_period_payment" id="txt_to_period_payment" size="10" value="<?php echo $row_a['to_period_payment'] ?>"  /></td>
<?php if($row_a['payment_amount']==0) { $row_a['payment_amount']=''; } ?>
<td width="40"><input type="text" name="txt_payment_amount" id="txt_payment_amount" size="6" onkeyup="calctotal_tax_payment(); calctotal_tax_payment();" onblur="calctotal_tax_payment()" value="<?php echo $row_a['payment_amount'] ?>" /></td>
<?php if($row_a['payment_interest_amount']==0) { $row_a['payment_interest_amount']=''; } ?>
<td width="40"><input type="text" name="txt_payment_interest_amount" id="txt_payment_interest_amount" size="6" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment()" onblur="calctotal_tax_payment()" value="<?php echo $row_a['payment_interest_amount'] ?>"  /></td>
<?php if($row_a['total_payment_amount']==0) { $row_a['total_payment_amount']=''; } ?>
<td width="40"><input type="text" name="txt_total_payment_amount" id="txt_total_payment_amount" size="6" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment()" onblur="calctotal_tax_payment()" value="<?php echo $row_a['total_payment_amount'] ?>" disabled="disabled"  /></td>
<td width="40"><input type="text" name="txt_payment_date" id="txt_payment_date" size="6" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment()" onblur="calctotal_tax_payment()" value="<?php echo $row_a['payment_date'] ?>"  /></td>
<td width="40"><input type="text" name="txt_cin_number" id="txt_cin_number" size="6" onkeyup="calctotal_tax_payment();" onfocus="calctotal_tax_payment()" onblur="calctotal_tax_payment()"  value="<?php echo $row_a['cin_number'] ?>"  /></td>

</tr>
<?php
$s=$s+1 ;
 }

?>
</table>
<?php
if($row['payment_total'] == 0 && $row['net_amount'] == 0)
{
   $row['payment_total'] = '';
   $row['net_amount'] = '';
}
?>
<table width="750">
<tr><td width="480"><b>Payment</b></td><td><input type="text" name="txt_payment_total" id="txt_payment_total" size="8" onfocus="calctotal_tax_payment()"  value="<?PHP echo $row['payment_total']; ?>"  disabled="disabled"  /></td></tr>
<tr><td width="480"><b>Net Amount</b></td><td><input type="text" name="txt_net_amount" id="txt_net_amount" size="8" onfocus="calctotal_tax_payment()"  value="<?PHP echo $row['net_amount']; ?>"  disabled="disabled"  /></td></tr>

</table>

<table width="750" style="display:none;">
<tr><td colspan="2" align="center"><b>Taxes</b></td></td>

<tr><td><label><b>1.Income Tax </b></label></td><td><input type="text" name="txt_income_tax" id="txt_income_tax" size="50"  onkeyup="calculate_total();"  value="<?php echo $row['income_tax']; ?>"></td></tr>

<tr><td><label><b>2.VAT </b></label></td><td><input type="text" name="txt_vat" id="txt_vat" size="50" onkeyup="validatetxtbox(this.id);"  onkeyup="calculate_total();" value="<?php echo $row['vat']; ?>"></td></tr>

<tr><td><label><b>3.Service Tax</b></label></td><td><input type="text" name="txt_service_tax" id="txt_service_tax" size="50" onkeyup="calculate_total();" value="<?php echo $row['service_tax']; ?>"></td></tr>

<tr><td><label><b>4.TDS</b></label></td><td><input type="text" name="txt_tds" id="txt_tds" size="50" onkeyup="calculate_total();" value="<?php echo $row['tds']; ?>"></td></tr>

<tr><td><label><b>5.Prof. Tax</b></label></td><td><input type="text" name="txt_prof_tax" id="txt_prof_tax" size="50" onkeyup="calculate_total();" value="<?php echo $row['prof_tax']; ?>"></td></tr>

<tr><td><label><b>Interest</b></label></td><td><input type="text" name="txt_interest" id="txt_interest" size="50" onkeyup="calculate_total();" value="<?php echo $row['interest']; ?>"></td></tr>

<tr><td><label><b>E Payment Charges</b></label></td><td><input type="text" name="txt_e_payment_charges" id="txt_e_payment_charges" size="50" onkeyup="calculate_total();" value="<?php echo $row['e_payment_charges']; ?>"></td></tr>

<tr><td><label><b>Fees And Other</b></label></td><td><input type="text" name="txt_fees_other" id="txt_fees_other" size="50" onkeyup="calculate_total();" value="<?php echo $row['fees_other']; ?>"></td></tr>

<tr><td><label><b>Total</b></label></td><td><input type="text" name="txt_total" id="txt_total" size="50" onkeyup="calculate_total();" value="<?php echo $row['total']; ?>" disabled="disabled"></td></tr>
</table>
<table width="750">
<tr><td width="350"><label><b>Cheque Number </b></label><input type="text" name="txt_cheque_number" id="txt_cheque_number" size="25" onkeyup="validatetxtbox(this.id);"  maxlength ="11" value="<?php echo $row['cheque_number']; ?>"></td>
<?php dateconvert($row['cheque_date']); ?>
<td><b>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" name="txt_cheque_date" id="txt_cheque_date" size="25" value="<?php echo dateconvert($row['cheque_date']); ?>" disabled="disabled"/><button id="f_btn4">...</button></td></tr>

<tr><td><label><b>Bank</b></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txt_bank" id="txt_bank" size="25" value="<?php echo $row['bank']; ?>"></td><td><label><b>Branch</b></label>&nbsp;&nbsp;<input type="text" name="txt_branch" id="txt_branch" size="25" value="<?php echo $row['branch']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Receiver</b></label></td>
<td><select name="txt_receiver" id="txt_receiver">

<?php
$sq42 ="select emp_name from emp where emp_no='$row[receiver]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[receiver]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_receiver = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_receiver[emp_no]'>$row_for_receiver[emp_name]</option>";
}

?>
</select></td></tr>


<tr style="display:none"><td><label><b>Attended By</b></label></td>
<td><select name="txt_attended_by" id="txt_attended_by">
<?php
$sq42 ="select emp_name from emp where emp_no='$row[attended_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[attended_by]' selected = 'selected'>$row42[emp_name]</option>";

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

<?php
$sq42 ="select emp_name from emp where emp_no='$row[authorised_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[authorised_by]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_authorised = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_authorised[emp_no]'>$row_for_authorised[emp_name]</option>";
}

?>
</select></td></tr>

<tr><td id="bt_save" colspan="2">
<center>

<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_tax_payment_register" id="btn_tax_payment_register" value="Update" onclick="update_tax_payment_register()"   />
<?php
complete_forms('tax_payment_register','tpr_no',$_POST['cmb_tpr_no'], 'Update');
}
else
//if($row['form_status']=='Complete')
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>
<table width="750" >
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
</form>
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('tax_payment_register','tpr_no',$_POST['cmb_tpr_no'], 'Update');
?>
</center></td></tr>
<tr><td>
<center><div id="error"></div></center>
</td></tr>
<tr><td><center><input type="submit" name="btn_tax_payment_register_print" id="btn_tax_payment_register_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('tax_payment_register','tpr_no','Form',$_POST['cmb_tpr_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_manager.php");
generic_approve_authorize('tax_payment_register','tpr_no',$_POST['cmb_tpr_no']);
//echo '</td></tr></table>';
}
?>

</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('tax_payment_register','tpr_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'Tax Payment','tax_payment_update.php',$_POST,'cmb_tpr_no',$code, 'Update');
?>
</center></td></tr>

</table>
<?php
}   //end of fetch data
?>

<!--<div id="error"></div>-->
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