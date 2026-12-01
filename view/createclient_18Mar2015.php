<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function displaycustinfo()
{
var str = document.getElementById('txt_cust_code').value;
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
var myTable = document.getElementById('displaycustinfo');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","displaycustinfo.php?id="+str,true);
xmlhttp.send();
//document.getElementById('cmb_client_code1').value='';
}


function setintime()
{
  document.getElementById("txt_intime").value = document.getElementById("txt_intime1").value;
  
}

function token_type_check()
{

var type_token_value = document.getElementById('txt_type_ct').value;

/*if (type_token_value == 'By Incoming Phone' || type_token_value == 'By Incoming Email')
{
document.getElementById("visitor_name").innerHTML = 'Receiver Name';
}
else if(type_token_value == 'By Outgoing Phone')
{
document.getElementById("visitor_name").innerHTML = 'Caller Name';
}
else if(type_token_value == 'By Outgoing Email')
{
document.getElementById("visitor_name").innerHTML = 'Sender Name';
}
else
{
document.getElementById("visitor_name").innerHTML = 'Visitors Name';
}*/


if (type_token_value == 'By Incoming Phone')
{
document.getElementById("visitor_name").innerHTML = 'Receiver Name';
document.getElementById("visit_purpose").innerHTML = 'Phone Purpose';
setintime();
}

else if (type_token_value == 'By Incoming Email')
{
document.getElementById("visitor_name").innerHTML = 'Receiver Name';
document.getElementById("visit_purpose").innerHTML = 'Mail Purpose';
setintime();
}
else if(type_token_value == 'By Outgoing Phone')
{
document.getElementById("visitor_name").innerHTML = 'Caller Name';
document.getElementById("visit_purpose").innerHTML = 'Phone Purpose';
setintime();
}
else if(type_token_value == 'By Outgoing Email')
{
document.getElementById("visitor_name").innerHTML = 'Sender Name';
document.getElementById("visit_purpose").innerHTML = 'Mail Purpose';
setintime();
}
else
{
document.getElementById("visitor_name").innerHTML = 'Visitors Name';
document.getElementById("visit_purpose").innerHTML = 'Visit Purpose';
setintime();
}



if (type_token_value == 'Outside Visit')
{
var obj_in_time = document.getElementById('txt_intime');
var obj_out_time = document.getElementById('txt_outtime');
obj_in_time.disabled = false;
obj_out_time.disabled = false;
document.getElementById('txt_intime').value= '';
document.getElementById('visitor_name').innerHTML= 'Visitors To';
document.getElementById("visit_purpose").innerHTML = 'Visit Purpose';
//document.getElementById('visitor_to').style.display = 'block';
}
else
{
var obj_in_time = document.getElementById('txt_intime');
var obj_out_time = document.getElementById('txt_outtime');
obj_in_time.disabled = true;
obj_out_time.disabled = true;
//document.getElementById('visitor_name').style.display = 'block';
//document.getElementById('visitor_to').style.display = 'none';

}
}




		



function btn_printenable(form)
{
var objA1 = document.getElementById('btn_addclient');
var objA3 = document.getElementById('btn_next');
var objA2 = document.getElementById('btn_reset');


var a = document.getElementById('txt_token_no').value;
var b = document.getElementById('txt_date').value;
var c = document.getElementById('txt_visitors_name').value;
var d = document.getElementById('txt_client_name').value;
var e = document.getElementById('txt_type_ct').value;
var f = document.getElementById('txt_dept').value;
var g = document.getElementById('txt_intime').value;
var outtime = document.getElementById('txt_outtime').value;
var select_form = document.getElementById('cmb_select_form').value;
var financial_year = document.getElementById('txt_year');
re = /^\s*([01]?\d|2[0-3]):?([0-5]\d)\s*([ap]m)$/;
 
 
 if(!customer_info.txt_intime.value.match(re)) 
 { 
 		//alert("Invalid time format: " + customer_info.txt_intime.value); 
 		customer_info.txt_intime.focus(); 
 		return false; 
 }
 
 
  if(outtime != '')
  {
	  
	  if(!customer_info.txt_outtime.value.match(re)) 
		 { 
 		//alert("Invalid Out time format: " + customer_info.txt_outtime.value); 
 		customer_info.txt_outtime.focus(); 
 		return false; 
 		}
	    
  }

 if(a!='' && b!='' && c!='' && d!='' && e!='Select' && f!='Select' && g!='')
{
  if(select_form != 'select' && financial_year.value.length!=9)
  { return false;}
  	
		
  objA1.disabled = true;
  objA2.disabled = true;
  objA3.disabled = false;
}
}
	
	

//for finding Client	
function find_client()
{       

//alert("Here");
document.getElementById("tr_btn").style.display='block';
		str1 = document.getElementById("txt_token_no").value;
		str2 = document.getElementById("cmb_select_form").value;
		str3 = document.getElementById("txt_cust_code").value;
		str4 = document.getElementById("txt_year").value;
		str5 = document.getElementById("txt_origin").value;
	if(str2 == 'select')
{
  return false ;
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
	var myTable = document.getElementById('table_form');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	
	}
	}
	 
		var select_form = document.getElementById('cmb_select_form').value;
		/*var btn_creat_task = document.getElementById('bt_create_task');
		
		if(select_form == 'select')
		{
		  btn_creat_task.style.display ='block' ;
		 
		
		}*/
		//else
		{
		var financial_year = document.getElementById('txt_year');
					if(financial_year.value.length==9)
					{}
					else
					{alert("Please Enter Currect Financial Year");
					 return false;
					}
		}
		
	xmlhttp.open("POST","find_client.php?id="+str1+"&id1="+str2+"&id2="+str3+"&id3="+str4+"&id4="+str5,true);
	xmlhttp.send();
}

//year validation
function validateyearbox(id)
{
	var str = document.getElementById(id).value;
	if (document.getElementById(id).value.length < 4 )
	{	}
	else if (document.getElementById(id).value.length > 4)
	{	document.getElementById(id).value ='';	}
	else
	{
		var start_year =document.getElementById(id).value;
		var end_year=start_year;
		end_year++;
		document.getElementById(id).value = start_year+"-"+end_year;
	}
}

</script>

<!--for task -->
<script type="text/javascript" src="../js/jquery.min.js"></script> 
<script type="text/javascript">  
          $(function(){
                $('#txt_dept').change(function(){
                 //   console.log($(this));
                    $.get( "dept_form_combo.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_select_form' ) . html ( data ) ;
						
						
						
                    } ) ;
                });
            });
		</script>

<script type="text/javascript">
function submitForm(action) {

    form = document.getElementById('customer_info');

    form.action = action;
    form.submit();
}
</script>


<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

<script type="text/javascript" src="../js/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../css/jquery.timepicker.css" />
  <meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/rainbow.css" />

  <script type="text/javascript" src="../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../css/jquery-ui.css" />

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
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Create Client Token</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../jquery.js"></script> -->
    <script type="text/javascript" src="../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
<!--<script type="text/javascript" src="../js/jquery_auto.js"></script>  -->
	<script type='text/javascript' src='../js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#cmb_client_code1").autocomplete("get_list.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#cmb_client_code1").result(function(event, data, formatted) {
		$("#txt_cust_code").val(data[1]);
		$("#txt_cust_code_1").val(data[1]);
		displaycustinfo();
	});
	
});
</script> 
<script type="text/javascript">
function btn_enable()
{
  
  if(document.getElementById("error").innerHTML == 'Out time can not be less than In time')
  {
     var objA1 = document.getElementById('btn_addclient');
	 objA1.disabled = false;
  }
}

</script>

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
<!--	<ul class="art-hmenu">
		<li>
			<a href="dashboard.php" class="active">Client Token</a>
			<ul>
				<li>
                    <a href="createclient.php">Create Client Token</a>

                </li>
				<li>
                    <a href="updateclient_no.php">Update Client Token</a>

                </li>
				
			</ul>
		</li>	
		<li>
			<a href="#">Client</a>
			<ul>
			<li>
			<a href="search_for_update.php">Search Client</a>
			</li>
			<li>
			<a href="addcustomer.php">Add Client</a>
			</li>
			<li>
			<a href="updatecustomer.php">Update Client</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Group</a>
			<ul>
			<li>
			<a href="add_group.php">Add Group</a>
			</li>
			<li>
			<a href="update_group_select.php">Update Group</a>
			</li>
			</ul>
		</li>
		
		<li>
			<a href="#">Complete Work Register</a>
			<ul>
			<li>
			<a href="complete_work_reg.php">Create Complete Work Register</a>
			</li>
			<li>
			<a href="update_complete_work_reg.php">Update Complete Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Department</a>
			<ul>
			<li>
			<a href="add_dept.php">Add Department</a>
			</li>
			<li>
			<a href="update_dept_no.php">Update Department</a>
			</li>
			<li>
			<a href="tasks_add.php">Add Department Tasks</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Employee</a>
			<ul>
			<li>
			<a href="add_emp.php">Add Employee</a>
			</li>
			<li>
			<a href="update_emp_no.php">Update Employee</a>
			</li>
			</ul>
		</li> 
		<li>
			<a href="#">Register</a>
			<ul>
			<li>
			<a href="service_tax_reg.php">Service Tax Registration</a>
			</li>
			<li>
			<a href="update_service_tax_reg_select.php">Update Service Tax Registration</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="report.php">Report</a>
		</li> 
	</ul> -->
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
				 include('read_xml_roles.php');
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
                                        <h2 class="art-postheader"><center>Create Client Token</center>
                                        </h2>
                            </div>
                                <div class="art-postcontent">
<form action="../report/client_info.php" name="customer_info" id="customer_info"  method="post" onmousemove="btn_enable()">
<table class="table" width="750" align="center" border="1">
<?php
if($_POST)
{
    $table_name = $_POST['txt_table_name'];
	$key_courier_code = $_POST['txt_key_courier_code'];
	$type_client_token = $_POST['txt_type_client_token'];
	$courier_code = $_POST['txt_courier_code'];
	$sq_custmer_code = mysql_query("select cust_code from $table_name where $key_courier_code='$courier_code'");
	$row_custmer_code = mysql_fetch_assoc($sq_custmer_code);
    $custmer_code = $row_custmer_code['cust_code'];
	
	$sq_customer_master = mysql_query("select * from customer_master where cust_code='$custmer_code'");
    $row_customer_master = mysql_fetch_assoc($sq_customer_master);	
    $customer_name = $row_customer_master['cust_name'];
	$customer_company = $row_customer_master['company'];
	$customer_phone_no = $row_customer_master['phone_no'];
	$customer_email = $row_customer_master['email'];
	//print_r($row_custmer_code);
}
$count = 0;
$sql=mysql_query("SELECT token_no from client_info order by token_no");
  while($row = mysql_fetch_assoc($sql))
   {
   $count = $count + 1;
   }
  $var = $count + 1;
  $code = 'T'.$var;
  $date =date('d-m-Y'); 
?>
<input type="text" name="txt_origin" id="txt_origin" value="client_token" style="display:none"/>
<tr><td width="125"><label><b>Token NO<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_token_no" id="txt_token_no" size="30"  value="<?php echo $code; ?>" disabled="disabled" />
<input type="text" name="txt_token_no_1" id="txt_token_no_1" size="30"  value="<?php echo $code; ?>" style="display:none" />

</td><td><label><b>Date<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_date" id="txt_date" size="30" value="<?php echo $date; ?>"  disabled="disabled" /><button id="f_btn1" disabled="disabled">...</button></td></tr>


<tr><td><b>Type of Client Tokens<font color="#FF0000">*</font></b></td><td colspan="3"><select name="txt_type_ct" id="txt_type_ct" onchange="token_type_check()">
<option selected="selected">Select</option>
<option>By Incoming Email</option>
<option>By Outgoing Email</option>
<option>By Incoming Phone</option>
<option>By Outgoing Phone</option>
<option>Outside Visit</option>
<option>Client Visit</option>
<?php
if($_POST){
 echo "<option value='$type_client_token' selected='selected'>$type_client_token</option>";
 }
?>
</select></td></tr>


<tr><td><label><b>Client Name<font color="#FF0000">*</font> </b></td><td colspan="3"><input type="text"  name="cmb_client_code1" id="cmb_client_code1" size="50" value="<?php if($_POST){echo $customer_name;}?>"/><b> Client Code</b>&nbsp;&nbsp;<input type="text" name="txt_cust_code" id="txt_cust_code" size="10"  onkeyup="displaycustinfo()" disabled="disabled" value="<?php if($_POST){echo $custmer_code;}?>"/><input type="text" name="txt_cust_code_1" id="txt_cust_code_1" size="10"  onkeyup="displaycustinfo()" style="display:none" />
</td></tr>
</table>

<table id="displaycustinfo" class="table" width="750" align="center" border="1">

<tr><td width="125"><label><b>Client Name</b></label></td><td><input type="text" name="txt_client_name" id="txt_client_name" size="30" disabled="disabled" value="<?php if($_POST){echo $customer_name;}?>"/></td></tr>

<tr><td><label><b>Company</b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="30" disabled="disabled" value="<?php if($_POST){echo $customer_company;}?>" /></td></tr>

<tr><td><label><b>Contact NO</b></label></td><td colspan="3"><input type="text" name="txt_contact_no" id="txt_contact_no" disabled="disabled" size="30" value="<?php if($_POST){echo $customer_phone_no;}?>"/></td>
</tr>

<tr><td><label><b>Email</b></label></td><td colspan="3"><input type="text" name="txt_email" id="txt_email" size="30" disabled="disabled" value="<?php if($_POST){echo $customer_email;}?>"/></td></tr>
</table>

<table class="table" width="750" align="center" border="1">
<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>In time<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $time ?>" disabled="disabled"  /><input type="text" name="txt_intime1" id="txt_intime1" size="30" value="<?php echo $time ?>" style="display:none"  />
        <script>
		  $(function() {
			$('#txt_intime').timepicker();
		  });
		</script></td>
</tr>
<tr><td><label><b>Out time</b></label></td><td colspan="3"><input type="text" name="txt_outtime" id="txt_outtime" size="30"  disabled="disabled"  /><script>
		  $(function() {
			$('#txt_outtime').timepicker();
		  });
		</script></td>
</tr>
<tr><td width="125">
<b><label id="visitor_name">Visitors Name</label></b><font color="#FF0000">*</font>
<b><!--<label id="visitor_to" style="display:none">Visitors To</label> --></b>
</td><td colspan="3"><input type="text" name="txt_visitors_name" id="txt_visitors_name" size="30" /></td></tr>

<tr><td><b><label id="visit_purpose">Visit Purpose</label></b></td><td><input type="text" name="txt_client_reply" id="txt_client_reply" size="30" /></td><td><label><b>Mobile No.</b></label></td><td><input type="text" name="txt_mob_no" id="txt_mob_no" size="20" /></td></tr>
<tr><td style="display:none"><label><b>Category</b></label></td><td colspan="3" style="display:none">
<a href="tan_registration.php"><b>TAN Registration</b></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="chk_tan_reg" id="chk_tan_reg" value="TAN Registration" />&nbsp;&nbsp;&nbsp;

<a href="pan_registration.php"><b>PAN Registration</b></a>&nbsp;&nbsp;<input type="checkbox" name="chk_pan_reg" id="chk_pan_reg" value="PAN Registration" />&nbsp;&nbsp;&nbsp;

<a href="shopact_registration.php"><b>Shopact Registration</b></a><input type="checkbox" name="chk_shopact_reg" id="chk_shopact_reg" value="Shopact Registration"/>&nbsp;&nbsp;&nbsp;

<a href="shopact_renewal.php"><b>Shopact Renewal</b></a><input type="checkbox" name="chk_shopact_renewal" id="chk_shopact_renewal" value="Shopact Renewal"/><br />

<a href="shopact_cancellation.php"><b>Shopact Cancellation</b></a><input type="checkbox" name="chk_shopact_cancel" id="chk_shopact_cancel" value="Shopact Cancellation"/>&nbsp; &nbsp;

<a href="income_tax_return.php"><b>Income Tax return</b></a><input type="checkbox" name="chk_income_tax_return" id="chk_income_tax_return" value="Income Tax return"/>&nbsp;&nbsp;&nbsp;

<a href="vat_registration.php"><b>VAT Registration</b></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="chk_vat_reg" id="chk_vat_reg" value="VAT Registration"/></td></tr>

<tr>
<td><label><b>Department</b><font color="#FF0000">*</font></label></td><td><select name="txt_dept" id="txt_dept" >
<option value='Select'>Select</option>
<?php

$sql= "select * from dept";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[dept_no]'>$row[dept_name]</option>";
}

?>

</select>
</td>
<td><label><b>Status</b></label></td><td><select name="txt_status" id="txt_status"><option selected="selected">Pending</option><option>Workin Progress</option></select></td>
</tr>

<tr><td><label><b>Select Form/Task</b></label></td><td><select name="cmb_select_form" id="cmb_select_form" >
<option value='Select'>Select</option>
</select>
</td>

<!--onblur="find_client()" -->
<td><b>Financial Year</b></td><td><input type="text" name="txt_year" id="txt_year" onkeyup="validateyearbox(this.id)" /> e.g 2012-2013</td>

</tr>

<tr><td><label><b>Visitor Remark</b></label></td><td colspan="3"><input type="text" name="txt_visitor_remark" id="txt_visitor_remark" size="30" /></td>

</tr>
<tr><td><label><b>Office Remark</b></label></td><td colspan="3"><input type="text" name="txt_office_remark" id="txt_office_remark" size="30" /></td></tr>


<tr><td><label><b>Attended By</b></label></td><td colspan="3"><select name="txt_attended_by" id="txt_attended_by"><option></option>
<?php
$s1 = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]' and  status<>'disabled'");
while($rr1 = mysql_fetch_assoc($s1))
{
  echo "<option value='$rr1[emp_no]' selected='selected'>$rr1[emp_name]</option>";
}
?>
<?php

$sq4= "select * from emp where  status<>'disabled'";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
if($row['emp_no'] != $_SESSION['emp_number'])
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
}

?>

</select></td></tr>
<tr><td colspan="4"><center><input type="button" name="btn_addclient" id="btn_addclient" value="Save" onclick="addclient();btn_printenable(this.form);" onmousemove="btn_enable()" /><input type="reset" name="btn_reset" id="btn_reset" value="Cancel" /><input type="button" name="btn_next" id="btn_next" disabled="disabled" onclick="find_client();" value="Next" /></center></td></tr>
</table>

<table width="750"> 
<tr style="display:none" id="tr_btn"><td width="750"><center>
<a href="createclient.php"><input type="button" name="btn_add_next" id="btn_add_next" value="Add New" /></a><input type="submit" name="btn_print" id="btn_print" value="Print" /><input type="button" name="btn_inward" id="btn_inward" value="Inward" onclick="submitForm('inward_record.php')" /><input type="button" name="btn_outward" id="btn_outward" value="Outward" onclick="submitForm('outward_record_select.php')" />  </center></td></tr>
</table>
</form>



<table width="750" id="table_form">
<tbody>
</tbody>
</table>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script> 

<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 100%;">
       
       
    </div>
    </div>
</div>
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
                                

<p>Copyright ? 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
   <p class="art-page-footer">Copyright ? 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
