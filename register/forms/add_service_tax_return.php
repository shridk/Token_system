<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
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
	
	function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_add_service_tax_return.rdb_addr.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_service_tax_return.rdb_addr[i].value;
     		 }
   		}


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
xmlhttp.open("GET","show_address_tantative_project_balance_sheet.php?id="+str+"&id1="+str1,true);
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

  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("rdb_return_type").value;
	 //var h = document.getElementById("txt_address_of_business_place1").value;
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	
	  var btn = document.getElementById("btn_add_service_tax_return");
		
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='' && e!='' && f!='' && g!='' )
	  { 
 		btn_creat_task.style.display ='block';
 		bt_save.style.display ='none';
 	  }
 	else
 	{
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



	function display_text(id)
{

if(id=='rd_advance_service_tax_paid')
{
for (var i=0; i < document.frm_add_service_tax_return.rd_advance_service_tax_paid.length; i++)
{
 if(document.frm_add_service_tax_return.rd_advance_service_tax_paid[i].checked)
 {
    str1 = document.frm_add_service_tax_return.rd_advance_service_tax_paid[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_advance_service_tax_paid_yes").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_advance_service_tax_paid_yes").disabled = true;
	 document.getElementById("txt_advance_service_tax_paid_yes").value = '';
	 }
 }
}
}

if(id=='rd_previous_set_off_balance')
{
for (var i=0; i < document.frm_add_service_tax_return.rd_previous_set_off_balance.length; i++)
{
 if(document.frm_add_service_tax_return.rd_previous_set_off_balance[i].checked)
 {
    str1 = document.frm_add_service_tax_return.rd_previous_set_off_balance[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_previous_set_off_balance_yes").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_previous_set_off_balance_yes").disabled = true;
	 document.getElementById("txt_previous_set_off_balance_yes").value = '';
	 }
 }
}
}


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
    <title>Service Tax Return</title>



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


<form name="frm_add_service_tax_return" action="#" method="post" id="frm_add_service_tax_return">
<center><table align="center"><tr></table></center>

<?php
$count = 0;
$sql=mysql_query("SELECT str_no from service_tax_return");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}
$var = $count + 1;
$code = 'STR'.$var;
$date =date('d-m-Y');
?>
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>SERVICE TAX RETURN</center></h2></td></tr></td></tr>


<tr><td colspan="2" align="center"><label><b>STR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_str_no" id="txt_str_no" size="10" disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date; ?>" disabled="disabled"/>
&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">
    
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
<tr style="display:none"><td width="300"><b>Upload Document</b></td><td><input type="file" id="upload_file" name="upload_file"/><input type="button" name="btn_upload" id="btn_uplaod" onclick="loadFile()" value="Upload" /></td></tr>

<tr><td width="300"><b>Return Type</b><font color="#FF0000">*</font></td><td><b>Revised<input type="radio" name="rdb_return_type" id="rdb_return_type" value="REVISED" checked="checked"/>Original<input type="radio" name="rdb_return_type" id="rdb_return_type" value="ORIGINAL" /></b></td></tr>

<tr style="display:none;"><td width="300"><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" checked="checked" /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential"/><b>Residential</b>
</td></tr>
<!--<table id="tblresaddr" border="1" width="750" align="center"><tbody></tbody></table>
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

<!--<table id="tblhideresaddr" border="1" width="750" align="center"><tbody> 
-->

<tr><td width="300"><label><b>Name of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value ="<?php if(isset($_POST['token_no'])) { echo $row['client_name'] ; }?>"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>

<tr><td width="300"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled" /> </td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietory"<?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked" /><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/><b>Private Limited</b></td></tr>


<tr><td><label><b>Name of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td rowspan="4"><label><b>Address of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="200"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" /></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" /></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>" maxlength ="30"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"  maxlength ="30"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>" maxlength ="30" /></td></tr>


<table align="center" border="1" width="750">


<tr><td  width="300"><label><b>Nature of Service</b></label></td><td>
<input type="text" name="txt_nature_of_service" id="txt_nature_of_service" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="20"  />
</td></tr>

<tr><td><label><b>Service Tax Number</b></label></td><td><input type="text" name="txt_service_tax_number" id="txt_service_tax_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Period of Service Tax Return</b></label></td><td><input type="text" name="txt_period_service_tax_return" id="txt_period_service_tax_return" size="10" disabled="disabled" /><button id="f_btn2">...</button><label><b>&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;</b></label><input type="text" name="txt_period_service_tax_return_to" id="txt_period_service_tax_return_to" size="10" disabled="disabled"/><button id="f_btn3">...</button></td></tr>

<tr><td><label><b>Period In Quarter</b></label></td><td>
<select name="cmb_period_quarter_q3_q1" id="cmb_period_quarter_q3_q1" style="width:100px">
    <option>Quarter 1</option>
	<option>Quarter 2</option>
	<option>Quarter 3</option>
	<option>Quarter 4</option>
	<option>1 st Half</option>
	<option>1 st Half</option>
	</select>
	<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	<select name="cmb_period_quarter_q4_q2" id="cmb_period_quarter_q4_q2" style="width:100px">
    <option value="Q4">Q4</option>
	<option value="Q2">Q2</option>
	</select> -->
</td></tr>

<tr><td><label><b>Billing Done</b></label></td><td><b>Yes</b><input type="radio" name="rdb_billing_done" id="rdb_billing_done" value="Yes" /><b>No</b><input type="radio" name="rdb_billing_done" id="rdb_billing_done" value="No" /><input type="text" name="txt_billing_done_remark" id="txt_billing_done_remark" /></td></tr>
<tr><td><b>Bill No.</b></td><td><input type="text" name="txt_bill_no" id="txt_bill_no"  /></td></tr>
<tr><td><b>Amount</b></td><td><input type="text" name="txt_amount" id="txt_amount"  /></td></tr>

<tr><td><label><b>Amount Received</b></label></td><td><b>Yes</b><input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="Yes" /><b>No</b><input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="No" /><input type="text" name="txt_amount_received_remark" id="txt_amount_received_remark" /></td></tr>

<tr><td><label><b>Service Tax Paid</b></label></td><td><b>Yes</b><input type="radio" name="rdb_service_tax_paid" id="rdb_service_tax_paid" value="Yes" /><b>No</b><input type="radio" name="rdb_service_tax_paid" id="rdb_service_tax_paid" value="No" /><input type="text" name="txt_service_tax_paid_remark" id="txt_service_tax_paid_remark" /></td></tr>

<tr><td><label><b> Set off for current period</b></label></td><td><b>Yes</b><input type="radio" name="rdb_set_off" id="rdb_set_off" value="Yes" /><b>No</b><input type="radio" name="rdb_set_off" id="rdb_set_off" value="No" /><input type="text" name="txt_set_off_remark" id="txt_set_off_remark" /></td></tr>

<tr><td><label><b>Advance Service Tax Paid</b></label></td><td><b>Yes<input type="radio" name="rd_advance_service_tax_paid" id ="rd_advance_service_tax_paid" value="yes" onclick="display_text(this.id)"/>No<input type="radio" name="rd_advance_service_tax_paid" id ="rd_advance_service_tax_paid" value="no" onclick="display_text(this.id)"/><input type="text" name="txt_advance_service_tax_paid_yes" id="txt_advance_service_tax_paid_yes" size="25" onkeyup="validatetxtbox(this.id);" disabled="disabled"></b></td></tr>

<tr><td><label><b>Previous Set off Balance</b></label></td><td><b>Yes<input type="radio" name="rd_previous_set_off_balance" id ="rd_previous_set_off_balance" value="yes" onclick="display_text(this.id)"/>No<input type="radio" name="rd_previous_set_off_balance" id ="rd_previous_set_off_balance" value="no" onclick="display_text(this.id)"/><input type="text" name="txt_previous_set_off_balance_yes" id="txt_previous_set_off_balance_yes" size="25" onkeyup="validatetxtbox(this.id);" disabled="disabled"></td></tr>

<tr><td><label><b>Any Other Information</b></label></td><td><input type="text" name="txt_any_other_information" id ="txt_any_other_information" size = "50"/></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td>
<td><select name="txt_prepared_by" id="txt_prepared_by">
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


<tr style="display:none"><td><label><b>Work Done By</b></label></td>
<td><select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_add_service_tax_return" id="btn_add_service_tax_return" value="Save" onclick="add_service_tax_return();show_generic_code();"   /></center>
</td></tr>


<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="service_tax_return" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="str_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="SERVICE TAX RETURN" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_service_tax_return.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_str_no" />
</td>
</tr>
</table>
</form>

<table width="750">
<tr>
<td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
</center>
</td>
</tr>
</table>
<table width="750" id="generic_code">
<tbody>


</tbody>
</table>
<center><div id="error"></div></center>
<?php	
include("generic_remarks.php"); 
generic_remarks('service_tax_return','str_no',$code,'Add','STR');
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
        inputField : "txt_period_service_tax_return",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	  
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_period_service_tax_return_to",
        trigger    : "f_btn3",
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
