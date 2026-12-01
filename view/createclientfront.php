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
}


		
function btn_printenable(form)
{
var objA1 = document.getElementById('btn_addclient');
var objA2 = document.getElementById('btn_add_next');
var objA2 = document.getElementById('btn_add_next');
var objA3 = document.getElementById('btn_print');
var a = document.getElementById('txt_token_no').value;
var b = document.getElementById('txt_date').value;
var c = document.getElementById('txt_visitors_name').value;

 if(a!='' && b!='' && c!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
  objA3.disabled = false;
}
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
   
   <style type="text/css">

/*Example CSS for demo ticker*/

#ajaxticker1{
width: 185px;
height: 100px;
border: 1px ridge black;
padding: 5px;
background-color: #FEEEB8;
}

#ajaxticker1 div{ /*IE6 bug fix when text is bold and fade effect (alpha filter) is enabled. Style inner DIV with same color as outer DIV*/
background-color: #FEEEB8;
}

.someclass{ //class to apply to your scroller(s) if desired
}

</style>

<script src="../js/ajaxticker.js" type="text/javascript">

/***********************************************
* Ajax Ticker script (txt file source)- © Dynamic Drive (www.dynamicdrive.com)
* This notice MUST stay intact for legal use
* Visit http://www.dynamicdrive.com/ for this script and 100s more.
***********************************************/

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
                                                 <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                                                         <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<!--<div class="art-bar art-nav">
<div class="art-nav-outer">
	<ul class="art-hmenu">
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
			<a href="#">Customer</a>
			<ul>
			<li>
			<a href="addcustomer.php">Add Customer</a>
			</li>
			<li>
			<a href="updatecustomer.php">Update Customer</a>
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
			<a href="#">Update Gruop</a>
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
			<a href="#">Update Service Tax Registration</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="report.php">Report</a>
		</li> 
	</ul>
</div>
</div> -->
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
               <!-- <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div> -->
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
					<br /><img src="../images/Welcome images.jpg" width="198" height="120">
<script type="text/javascript">

var xmlfile="tickercontent.txt" //path to ticker txt file on your server.

//ajax_ticker(xmlfile, divId, divClass, delay, optionalfadeornot)
new ajax_ticker(xmlfile, "ajaxticker1", "someclass", [3500], "fade")
</script>
                <!--<ul class="art-vmenu">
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
			<a href="#">Customer</a>
			<ul>
			<li>
			<a href="addcustomer.php">Add Customer</a>
			</li>
			<li>
			<a href="updatecustomer.php">Update Customer</a>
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
			<a href="#">Update Gruop</a>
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
			<a href="#">Update Service Tax Registration</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="report.php">Report</a>
		</li> 
		
</ul> -->
                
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
								<form action="../report/client_info.php" name="customer_info"  method="post"  target="_blank">
<table class="table" width="750" align="center" border="1">
<?php
include('../model/Model.php');
$count = 0;
$sql=mysql_query("SELECT token_no from client_info order by token_no");
  while($row = mysql_fetch_assoc($sql))
   {
   $count = $count + 1;
   }
    $var = $count + 1;
   $code = 'T'.$var;
  $date =date('Y/m/d'); 
   ?>
<tr><td width="100"><label><b>Token NO</b></label></td><td><input type="text" name="txt_token_no" id="txt_token_no" size="30"  value="<?php echo $code; ?>"/></td><td><label><b>Date</b></label></td><td><input type="text" name="txt_date" id="txt_date" size="30" value="<?php echo $date; ?>" /><button id="f_btn1">...</button></td></tr>
<tr><td><label><b>Customer Code</b></label></td><td colspan="3"><input type="text" name="txt_cust_code" id="txt_cust_code" size="30"  onkeyup="displaycustinfo()" /></td></tr>
</table>

<table id="displaycustinfo" class="table" width="750" align="center" border="1">
<tr><td width="100"><label><b>Visitors Name</b></label></td><td ><input type="text" name="txt_visitors_name" id="txt_visitors_name" size="30" /></td></tr>




<tr><td><label><b>Company</b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="30" /></td></tr>

<tr><td><label><b>Contact NO</b></label></td><td  colspan="3"><input type="text"  name="txt_contact_no" id="txt_contact_no" size="30"/></td>
</tr>

<tr><td><label><b>Email</b></label></td><td colspan="3"><input type="text" name="txt_email" id="txt_email" size="30" /></td></tr>
</table>

<table class="table" width="750" align="center" border="1">
<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>In time</b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $time ?>" disabled="disabled"  /><script>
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
<tr><td><label><b>Visit Purpose</b></label></td><td colspan="3"><input type="text" name="txt_client_reply" id="txt_client_reply" size="30" /></td></tr>
<tr><td><label><b>Category</b></label></td><td colspan="3">
<a href="tan_registration.php"><b>TAN Registration</b></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="chk_tan_reg" id="chk_tan_reg" value="TAN Registration" />&nbsp;&nbsp;&nbsp;

<a href="pan_registration.php"><b>PAN Registration</b></a>&nbsp;&nbsp;<input type="checkbox" name="chk_pan_reg" id="chk_pan_reg" value="PAN Registration" />&nbsp;&nbsp;&nbsp;

<a href="shopact_registration.php"><b>Shopact Registration</b></a><input type="checkbox" name="chk_shopact_reg" id="chk_shopact_reg" value="Shopact Registration"/>&nbsp;&nbsp;&nbsp;

<a href="shopact_renewal.php"><b>Shopact Renewal</b></a><input type="checkbox" name="chk_shopact_renewal" id="chk_shopact_renewal" value="Shopact Renewal"/><br />

<a href="shopact_cancellation.php"><b>Shopact Cancellation</b></a><input type="checkbox" name="chk_shopact_cancel" id="chk_shopact_cancel" value="Shopact Cancellation"/>&nbsp; &nbsp;

<a href="income_tax_return.php"><b>Income Tax return</b></a><input type="checkbox" name="chk_income_tax_return" id="chk_income_tax_return" value="Income Tax return"/>&nbsp;&nbsp;&nbsp;

<a href="vat_registration.php"><b>VAT Registration</b></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="chk_vat_reg" id="chk_vat_reg" value="VAT Registration"/></td></tr>

<tr><td><label><b>Status</b></label></td><td><select name="txt_status" id="txt_status"><option>Complete</option><option selected="selected">Pending</option><option>Workin Progress</option></select></td>


<td><label><b>Department</b></label></td><td><select name="txt_dept" id="txt_dept">
<option value='select'>Select</option>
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


</tr>
<tr><td><label><b>Visitor Remark</b></label></td><td><input type="text" name="txt_visitor_remark" id="txt_visitor_remark" size="30" /></td>
<td><b>Type of Client Tokens</b></td><td><select name="txt_type_ct" id="txt_type_ct"><option selected="selected">Select</option>
<option>By Email</option>
<option>By Phone</option>
<option>Outside Visit</option>
<option>Client Visit</option>
</select></td>
</tr>
<tr><td><label><b>Office Remark</b></label></td><td colspan="3"><input type="text" name="txt_office_remark" id="txt_office_remark" size="30" /></td></tr>


<tr><td><label><b>Attended By</b></label></td><td colspan="3"><select name="txt_attended_by" id="txt_attended_by"><option></option>
<option value=''>Select</option>
<?php

$sq4= "select * from emp where  status<>'disabled'";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_name]'>$row[emp_name]</option>";
}

?>

</select></td></tr>



<tr><td colspan="4"><center><input type="button" name="btn_addclient" id="btn_addclient" value="Save" onclick="btn_printenable(this.form)" /><a href="createclient.php"><input type="button" name="btn_add_next" id="btn_add_next" value="Add New" disabled="disabled" /></a><input type="submit" name="btn_print" id="btn_print" value="Print" disabled="disabled" /><input type="reset" name="btn_reset" value="Cancel" /></center></td></tr>

</table>
</form>
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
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
