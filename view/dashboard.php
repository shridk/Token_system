<?php include("../model/Model.php"); 



//ignore_user_abort(1);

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

if(isset($_POST['txt_login_name']))
{
	$_SESSION['txt_login_name'] = $_POST['txt_login_name'];
	$_SESSION['password'] = $_POST['txt_password'];
	
	
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]' and password='$_SESSION[password]'");
//$sq1 = mysql_query("select * from login, emp where login.username='$_SESSION[txt_login_name]' and login.password='$_SESSION[password]' and emp.status!='disabled' and login.emp_no=emp.emp_no");
if($r1 = mysql_fetch_assoc($sq1))
{

if($r1['login_status'] == 'Active')

{
  echo "You are already logged in, Can not login again";
  exit(0);

}
else

{
$sql3 = mysql_query("update login set login_status='Active' where username='$_SESSION[txt_login_name]' and password='$_SESSION[password]'");



}
date_default_timezone_set('Asia/Calcutta');
$today_date = date('Y-m-d');

$login_time = time();
if($r1['date'] != $today_date)
{
  $sql3 = mysql_query("update login set date='$today_date', first_login_time='$login_time' where username='$_SESSION[txt_login_name]' and password='$_SESSION[password]'");

}


	$_SESSION['user_role']=$r1['role'];
	$_SESSION['emp_number']=$r1['emp_no'];
}
}


if($_SESSION['user_role'] == 'Customer')
{
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]' and password='$_SESSION[password]'");

}
else
{

$sq1 = mysql_query("select * from login, emp where login.username='$_SESSION[txt_login_name]' and login.password='$_SESSION[password]' and emp.status!='disabled' and login.emp_no=emp.emp_no ");
}
if($r1 = mysql_fetch_assoc($sq1))
{

if($_SESSION['user_role'] == 'Customer')
{
?>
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
}
else if (type_token_value == 'By Incoming Email')
{
document.getElementById("visitor_name").innerHTML = 'Receiver Name';
document.getElementById("visit_purpose").innerHTML = 'Mail Purpose';
}
else if(type_token_value == 'By Outgoing Phone')
{
document.getElementById("visitor_name").innerHTML = 'Caller Name';
document.getElementById("visit_purpose").innerHTML = 'Phone Purpose';
}
else if(type_token_value == 'By Outgoing Email')
{
document.getElementById("visitor_name").innerHTML = 'Sender Name';
document.getElementById("visit_purpose").innerHTML = 'Mail Purpose';
}
else
{
document.getElementById("visitor_name").innerHTML = 'Visitors Name';
document.getElementById("visit_purpose").innerHTML = 'Visit Purpose';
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
var objA2 = document.getElementById('btn_add_next');
var objA2 = document.getElementById('btn_add_next');
var objA3 = document.getElementById('btn_print');
var objA4 = document.getElementById('btn_inward');
var objA5 = document.getElementById('btn_outward');
var a = document.getElementById('txt_token_no').value;
var b = document.getElementById('txt_date').value;
var c = document.getElementById('txt_visitors_name').value;
var d = document.getElementById('txt_client_name').value;
var e = document.getElementById('txt_type_ct').value;
var f = document.getElementById('txt_dept').value;
var year = document.getElementById('txt_year').value;

if(year=='')
{
	alert("Please enter Financial Year");
	objA1.disabled = false;
}
else
{
objA1.disabled = true;
}
 if(a!='' && b!='' && c!='' && d!='' && e!='Select' && f!='Select')
{
  //objA1.disabled = true;
  objA2.disabled = false;
  objA3.disabled = false;
  objA4.disabled = false;
  objA5.disabled = false;
}
}	
	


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
		displaycustinfo();
	});
	
});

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
            <!-- <div class="art-bar art-vmenublockheader">
                  <h3 class="t">MENU</h3>
                </div>  -->
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
				<img src="../images/Welcome images.jpg" width="198" height="120">
<script type="text/javascript">

var xmlfile="tickercontent.txt" //path to ticker txt file on your server.

//ajax_ticker(xmlfile, divId, divClass, delay, optionalfadeornot)
new ajax_ticker(xmlfile, "ajaxticker1", "someclass", [3500], "fade")
</script>
            
                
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
<tr><td width="125"><label><b>Token NO<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_token_no" id="txt_token_no" size="30"  value="<?php echo $code; ?>" disabled="disabled" />
<input type="text" name="txt_token_no_1" id="txt_token_no_1" size="30"  value="<?php echo $code; ?>" style="display:none" />

</td><td><label><b>Date<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_date" id="txt_date" size="30" value="<?php echo $date; ?>" /><button id="f_btn1">...</button></td></tr>


<tr><td><b>Type of Client Tokens<font color="#FF0000">*</font></b></td><td colspan="3"><select name="txt_type_ct" id="txt_type_ct" onchange="token_type_check()">
<!--<option selected="selected">Select</option> -->
<option>By Incoming Email</option>
<option>By Outgoing Email</option>
<option>By Incoming Phone</option>
<option>By Outgoing Phone</option>
<option>Outside Visit</option>
<option selected="selected">Client Visit</option>
</select></td></tr>


<tr><td colspan="4"></b><input type="text"  name="cmb_client_code1" id="cmb_client_code1" size="50" style="display:none" /><b> Client Code<font color="#FF0000">*</font></b>&nbsp;&nbsp;<input type="text" name="txt_cust_code" id="txt_cust_code" size="10"  onkeyup="displaycustinfo()" /><input type="text" name="txt_cust_code_1" id="txt_cust_code_1" size="10"  onkeyup="displaycustinfo()" style="display:none" />
</td></tr>
</table>

<table id="displaycustinfo" class="table" width="750" align="center" border="1">

<tr><td width="125"><label><b>Client Name</b></label></td><td><input type="text" name="txt_client_name" id="txt_client_name" size="30" disabled="disabled"/></td></tr>

<tr><td><label><b>Company</b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="30" disabled="disabled" /></td></tr>

<tr><td><label><b>Contact NO</b></label></td><td colspan="3"><input type="text" name="txt_contact_no" id="txt_contact_no" disabled="disabled" size="30"/></td>
</tr>

<tr><td><label><b>Email</b></label></td><td colspan="3"><input type="text" name="txt_email" id="txt_email" size="30" disabled="disabled" /></td></tr>
</table>

<table class="table" width="750" align="center" border="1">
<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>In time<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $time ?>" disabled="disabled"  />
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
</td><td ><input type="text" name="txt_visitors_name" id="txt_visitors_name" size="30" /></td></tr>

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
<td><label><b>Department</b><font color="#FF0000">*</font></label></td><td><select name="txt_dept" id="txt_dept">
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
<td style="display:none"><label><b>Select Form/Task</b></label></td><td style="display:none"><select name="cmb_select_form" id="cmb_select_form" >
<option value='Select'>Select</option>
</select>
</td>
</tr>
<tr><td><label><b>Visitor Remark</b></label></td><td><input type="text" name="txt_visitor_remark" id="txt_visitor_remark" size="30" /></td>
<td><b>Financial Year<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_year" id="txt_year" onkeyup="validateyearbox(this.id)" /> e.g 2012-2013</td>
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
<tr><td colspan="4"><center><input type="button" name="btn_addclient" id="btn_addclient" value="Save" onclick="btn_printenable(this.form);addclient();" onmousemove="btn_enable()" /><a href="dashboard.php"><input type="button" name="btn_add_next" id="btn_add_next" value="Add New" disabled="disabled" /></a><input type="submit" name="btn_print" id="btn_print" value="Print" disabled="disabled" style="display:none" /><input type="reset" name="btn_reset" value="Cancel" style="display:none" /><input type="button" name="btn_inward" id="btn_inward" value="Inward" onclick="submitForm('inward_record.php')" style="display:none" disabled="disabled" /><input type="button" name="btn_outward" id="btn_outward" value="Outward" onclick="submitForm('outward_record_select.php')" disabled="disabled" style="display:none" /></center></td></tr>
</table>
</form>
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


<?php
}
else
{
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">


var seconds = 5;
var divid = "timediv";
var url = "statusdashboard.php";
 
function refreshdiv(){

// The XMLHttpRequest object
var xmlHttp;
try{
xmlHttp=new XMLHttpRequest(); // Firefox, Opera 8.0+, Safari
}
catch (e){
try{
xmlHttp=new ActiveXObject("Msxml2.XMLHTTP"); // Internet Explorer
}
catch (e){
try{

xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
}
catch (e){

alert("Your browser does not support AJAX.");
return false;
}
}
}

 

// Timestamp for preventing IE caching the GET request

fetch_unix_timestamp = function()
{
return parseInt(new Date().getTime().toString().substring(0, 10))
}
var timestamp = fetch_unix_timestamp();
var nocacheurl = url+"?t="+timestamp;
// The code...
xmlHttp.onreadystatechange=function(){
if(xmlHttp.readyState==4){
document.getElementById(divid).innerHTML=xmlHttp.responseText;
setTimeout('refreshdiv()',seconds*1000);
}
}
xmlHttp.open("GET",nocacheurl,true);
xmlHttp.send(null);
}
// Start the refreshing process
var seconds;
window.onload = function startrefresh(){

setTimeout('refreshdiv()',seconds*1000);
}


</script>
<script type="text/javascript" src="../js/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/rainbow.css" />

  <script type="text/javascript" src="../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../css/jquery-ui.css" />
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:940px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>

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
    <title>DashBoard</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

   <!-- <script type="text/javascript" src="../jquery.js"></script> -->
    <script type="text/javascript" src="../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:940px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>

  
  
  <script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Dashboard</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

    <!--<script type="text/javascript" src="../jquery.js"></script> -->
    <script type="text/javascript" src="../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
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


function deptdatestatusdashboard(id)
{
str1 = document.getElementById("cmb_status").value
str2 = document.getElementById("cmb_dept").value
str3 = document.getElementById("cmb_client").value
str4 = document.getElementById("txt_type_ct").value
str5 = document.getElementById("cmb_attended_by").value
var FromDt = document.getElementById("cmb_from_date").value;
var ToDt = document.getElementById("cmb_to_date").value;
var FromTime = document.getElementById("txt_fromtime").value;
var ToTime = document.getElementById("txt_totime").value;

if (Date.parse(FromDt.trim()) > Date.parse(ToDt.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
}
	
if (str1=="")
{
document.getElementById("txtHint").innerHTML="";
return;
}
var myTable = document.getElementById("tblDisplay");
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML="";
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
var myTable = document.getElementById('tblDisplay');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
//xmlhttp.open("GET","statusdashboard.php?id1="+str1+"&id="+str+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5,true);

xmlhttp.open("GET","status_dashboard.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+FromDt+"&id6="+ToDt+"&id7="+str5+"&id8="+FromTime+"&id9="+ToTime,true);

xmlhttp.send();


}


function show_pending_tokens()
{
$.get('show_pending_tokens.php', function(data) { 
     //alert();
	 if(data == 0)
	 {
	   window.open('../index.php', '_self', false);
	 }
	 else
	 {
	   alert("Number of Pending Tokens: "+data+"\nPlease Complete Pending Tokens");
	 }
	 
});
}

</script>

<link rel="stylesheet" href="../css_slide/style.css" type="text/css" media="screen" />
  	<link rel="stylesheet" href="../css_slide/slide.css" type="text/css" media="screen" />


<!--<script src="../js_slide/jquery-1.3.2.min.js" type="text/javascript"></script> -->
	<!-- Sliding effect -->
	<script src="../js_slide/slide.js" type="text/javascript"></script>


</head>
<body>
<div id="toppanel">
	<div id="panel">
		<div class="content clearfix">
			<div class="left" wi>
				<center>
<table width="100%">
<tr>
<?php
$q1=mysql_query("select * from dept order by dept_no");
while ($r1=mysql_fetch_assoc($q1))
{
echo '<td valign="top"><table align="center">';
echo '<tr><th colspan="2">'.$r1['dept_name'].'</th></tr>';
//$q2=mysql_query("select * from login,emp where login.emp_no = emp.emp_no and dept_no='$r1[dept_no]' ORDER BY login.status");
$q2=mysql_query("SELECT * FROM login, emp WHERE login.emp_no = emp.emp_no AND emp.status!='disabled' AND dept_no =  '$r1[dept_no]' ORDER BY login_status");
while ($r2=mysql_fetch_assoc($q2))
{
echo '<tr><td>';
if ($r2['login_status']=='Active')
	echo '<img src="../images/greendot.jpg" width="8" height="8" />';
else
	echo '<img src="../images/reddot.jpg" width="8" height="8" />';	
echo "</td><td>".$r2['emp_name']."</td></tr>";
}
echo '</table></td>';
}
?>
</tr></table>

			</center>	
			</div>
			

							<div id="error_17" align="right"></div>
		</div>
</div> <!-- /login -->	

	<!-- The tab on top -->	
	<?php
if ($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager')
{
?>
	<div class="tab">
		<ul class="login">
			<li class="left">&nbsp;</li>
			<li>Welcome <?php $sqemp = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
			                   $rowemp = mysql_fetch_assoc($sqemp);
							   echo $rowemp['emp_name'];
			  ?></li>
			<li class="sep">|</li>
			<li id="toggle">
				<a id="open" class="open" href="#">List of Users</a>
				<a id="close" style="display: none;" class="close" href="#">Close Panel</a>			</li>
			<li class="right">&nbsp;</li>
		</ul> 
	</div> <!-- top -->
<?php
}
?>
</div>
<br /><br /><br />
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
                                 <form name="frm_logout" id="frm_logout" method="post" action="../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="button" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966" onClick="show_pending_tokens()" /><br /><?php if($_SESSION['user_role']!='Employee'){?><a href="change_password.php">Change Password</a><?php } ?>
						 </td></tr></table>
						 </form>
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
                        <!--div class="art-layout-cell art-sidebar1">
<!--div class="art-box art-vmenublock">
    <!--div class="art-box-body art-vmenublock-body">
                <!--div class="art-bar art-vmenublockheader">
                    <!--h3 class="t">MENU</h3-->
                <!--/div-->
               <!--div class="art-box art-vmenublockcontent">
                    <!--<div class="art-box-body art-vmenublockcontent-body">
               
	 <!--?php
				 include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?-->
                
                                		<div class="cleared"></div>
                    <!--/div--> 
                <!--/div-->
		<div class="cleared"></div>
    <!--/div-->
<!--/div-->

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">

 <div class="art-postmetadataheader">
                                        
                                                                            </div>
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader">
										
										<table border="0" width="940">
										<tr>
										<td colspan="8"><h2 class="art-postheader">
							<center>Client Token Dashboard </center>											
                                        </h2></td></tr>
										<?php
										
										if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'General Manager')
										{
										?>
										<tr>
										<td colspan="8" height="8"><a href="dashboard_to_approve_authorize.php"><b><font size="-1">Click to Approve/ Authorize</font></b></a></td>
									</tr>
									<?php
									}
									?>
										<tr>
										<td height="8" width="15" bgcolor="#66FF99"></td><td><b>0 - 9 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FFFF77"></td><td><b>10 - 29 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FF9900" ></td><td><b>30 - 39 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FF8888" ></td><td><b>Above 40 Minutes</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="createclient.php"><input type="button" name="btn_back" id="btn_back" value="Home" /></a></td>
										</tr>
									
										</table>	
										
									

											
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								
							<br /><br /><br />
<table border="1" width="940"><tr>
<td>
<b><font color="#000000">Status: </font></b></td><td>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="deptdatestatusdashboard(this.id)">
<option value='All' selected="selected">--All--</option>
<option value='Complete'>Complete</option>
<option value='Pending'>Pending</option>
<option value='Workin Progress'>Workin Progress</option>
<option>Approved By HOD</option><option>Approved By Manager</option><option>Approved By GM</option><option>Authorized By Admin</option></select>

</td>


<td>
<b><font color="#000000">From Date</font> </b></td><td>
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="deptdatestatusdashboard(this.id)">
<!--<option value='all' selected="selected">--All--</option> -->
<?php
$today_date = date('Y-m-d');
echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";

$sq= "select distinct date from client_info order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[date]'>".dateconvert($r['date'])."</option>";
//echo "<option value='$r[date]'>".$r[date]."</option>";
}

?>

</select>
</td>

<td><b><font color="#000000">To Date</font></b></td>
<td><select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="deptdatestatusdashboard(this.id)">
<?php $today_date = date('Y-m-d');

echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";
$sq= "select distinct date from client_info order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
if($r['date'] != $today_date)
{
echo "<option value='$r[date]'>".dateconvert($r['date'])."</option>";
}
}

?>

</select>
</td>

</font>
</tr>

<font color="#000000"><tr>
<td><b><font color="#000000">
Department </font></b></td>
<td><select style="width:120px" name="cmb_dept" id="cmb_dept" onchange="deptdatestatusdashboard(this.id)">
<option value='All' selected="selected">--All--</option> 
<?php
$sq= "select * from dept";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[dept_no]'>$r[dept_name]</option>";
}

?>
</select>
</td>

<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<td><b><font color="#000000">From Time</font></b></td>
<td><input type="text" name="txt_fromtime" id="txt_fromtime" size="30" onchange="deptdatestatusdashboard(this.id)"/>
        <script>
		  $(function() {
			$('#txt_fromtime').timepicker();
		  });
		</script></td>
		<td><b><font color="#000000">To Time</font></b></td>
<td><input type="text" name="txt_totime" id="txt_totime" size="30" onchange="deptdatestatusdashboard(this.id)"/>
        <script>
		  $(function() {
			$('#txt_totime').timepicker();
		  });
		</script></td>
		</tr>
<tr>

<td><b><font color="#000000">Client</font></b></td>
<td><select name="cmb_client" id="cmb_client" style="width:200px" onchange="deptdatestatusdashboard(this.id)">
<option value="All" selected="selected">All</option>
<?php
$sq1 = mysql_query("select * from customer_master order by cust_name");
while($ro1 = mysql_fetch_assoc($sq1))
{
  echo "<option value='$ro1[cust_name]'>$ro1[cust_name] - $ro1[cust_code]</option>";
}
?>
</select>
</td>

<td><b><font color="#000000">Type of Client </font></b></td><td>
<?php
$tokentype_array = array("By Incoming Email","By Outgoing Email","By Incoming Phone","By Outgoing Phone","Outside Visit","Client Visit");

$len = sizeof($tokentype_array);
?>
<select name="txt_type_ct" id="txt_type_ct" onchange="deptdatestatusdashboard(this.id)">
<option value="All" selected="selected">All</option>
<?php

for($i=0;$i<$len;$i++)
{
    //if($tokentype_array[$i] != $row['client_type'])
	{
	  echo "<option value='$tokentype_array[$i]'>$tokentype_array[$i]</option>";
    }
}
?>

</select></td>


<td><b><font color="#000000">Attended By</font></b></td>
<td>
<select name="cmb_attended_by" id="cmb_attended_by" onchange="deptdatestatusdashboard(this.id)">
<option selected="selected">All</option>
<?php
$sq4= "select distinct attended_by,emp_no,emp_name from emp, client_info where client_info.attended_by=emp.emp_no and emp.status!='disabled' order by emp_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[emp_no]'>$rw3[emp_name]</option>";
}

?>

</select></td>

</tr>

</font>
</table>
</table>

<br />
<font color="#000000"><table width="940"><!--<tr><td colspan="12"><b><center>Dashboard</center></b></td></tr> -->
										<?php
									echo '<tr>'.'<th width="40">'."Token No".'<th width="134">'."Client Name".'</th>'.'<th width="65">'."Visitors Name".'</th>'.'<th width="75">'."Date".'</th>'.'<th width="40">'."Company Name".'</th>'.'<th width="40">'."Visit Purpose".'</th>'.'<th width="85">'."Assigned To".'</th>'.'<th width="">'."In Time/ Out Time".'</th>'.'<th width="">'."Elapsed Time".'</th>'.'<th width="">'."Status".'</th>'.'<th width="">'."Client Type".'</th>'.'<th>'."Office Remarks".'</th>'.'<th width="">'."Visitor Remarks".'</th>'.'</tr>';	
	
	function get_time_ago($time_stamp, $time_stamp1)
  {
    $time_difference = $time_stamp1 - $time_stamp;
	
	
	
    if ($time_difference >= 60 * 60 * 24 * 365.242199)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	
        //return get_time_ago_string($time_stamp, 60 * 60 * 24 * 365.242199, 'year');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 30.4368499)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 30.4368499, 'month');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 7)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 7, 'week');
    }
    elseif ($time_difference >= 60 * 60 * 24)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24, 'day');
    }
    elseif ($time_difference >= 60 * 60)
    {
	 	$time_difference = $time_difference / 60;
		return $time_difference;
	

	  // return get_time_ago_string($time_stamp, 60, 'minute');
    }
    else
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60, 'minute');
    }
}

$_SESSION['statusval'] = 'all';
$_SESSION['deptval'] = 'all';
$_SESSION['fromdateval'] = date('Y-m-d');
$_SESSION['todateval'] = date('Y-m-d');
$_SESSION['file'] = '';
$_SESSION['client'] = 'all';
$_SESSION['client_type'] = 'all';
									
?>

</table></font>

</div>	
<div style="overflow:auto"  class="table">
<font color="#000000">
<table border='0' id="tblDisplay" width="940" align="left">
<tbody>
<?php
$assigned_to = '';	
$today_date = date('Y-m-d');										
$sq = mysql_query("select * from client_info where date='$today_date' order by in_time desc");
$total=0;
while($row = mysql_fetch_assoc($sq))
{
	
	$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
	 $outtime = $row['out_time'];
		
    /*if($row['out_time'] == '')
	{
		  $outtime = strtotime('now');
	}*/
	   if($row['status'] != 'Complete' && $row['client_type'] != 'Outside Visit')
		{
		   $outtime = strtotime('now');
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] == '')
		{
		   $outtime = strtotime('now');
		}
		
date_default_timezone_set('Asia/Calcutta');
	    if($row['client_type'] != 'Outside Visit')
		{
   			date_default_timezone_set('Asia/Calcutta');
			$intime = date('h:i a', $row['in_time']);
			$outtim = date('h:i a', $outtime);
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] == '')
		{
                         //date_default_timezone_set('Europe/Dublin');
		         $intime = date('h:i a', $row['in_time']);
			
			
			// $row['in_time'] = $row['in_time'] - 19800;	
			 date_default_timezone_set('Asia/Calcutta');	         
			 $outtim = date('h:i a', $outtime);
			// $outtime = $outtime - 19080;
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] != '')
		{
		     date_default_timezone_set('Asia/Calcutta');
		     $intime = date('h:i a', $row['in_time']);
		     $outtim = date('h:i a', $outtime);
		}
		
		
	//19080
//1081800
$timediff = get_time_ago($row['in_time'], $outtime);

if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
$timediffhr = $timediff / 60;
  $timediff = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";
  }
}

	    $timediffseconds = $outtime - $row['in_time'];
		
		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{	$bgcolor='#FF7777';	}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{	$bgcolor='#FF9900';	}
		else if($timediffseconds < 600)
		{	$bgcolor='#66FF99';	}
		else if($timediffseconds >= 2400)
		{	$bgcolor='#FF8888';	}
//@@@
 echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">';
 echo '<td width="40">'.$row['token_no'].'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.dateconvert($row['date']).'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		$total++;
		$assigned_to = '';
		$outtime = '';
}
echo '<tr><td colspan="13"><b>Total No. Of Records : '.$total.'</b></td></tr>';
?>
</tbody>
</table>
</font>


</div>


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
<?php
}
}
else
{
 echo "Invalid Password";
}
