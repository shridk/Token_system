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
		for (var i=0; i < document.frm_add_vat_assessment.rdb_addr.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_vat_assessment.rdb_addr[i].value;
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
xmlhttp.open("GET","show_vat_assesment_address.php?id="+str+"&id1="+str1,true);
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

 var a = document.getElementById("txt_va_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  var btn = document.getElementById("btn_add_vat_assessment");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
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


//code for radio button
	function display_text(id)
{

if(id=='rd_are_there_any_extra_ordinary_acti')
{
for (var i=0; i < document.frm_add_vat_assessment.rd_are_there_any_extra_ordinary_acti.length; i++)
{
 if(document.frm_add_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].checked)
 {
    str1 = document.frm_add_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_are_there_any_extra_ordinary_acti_text").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_are_there_any_extra_ordinary_acti_text").disabled = true;
	 document.getElementById("txt_are_there_any_extra_ordinary_acti_text").value = '';
	 }
 }
}
}

if(id=='rd_is_there_any_asset_sales')
{
for (var i=0; i < document.frm_add_vat_assessment.rd_is_there_any_asset_sales.length; i++)
{
 if(document.frm_add_vat_assessment.rd_is_there_any_asset_sales[i].checked)
 {
    str1 = document.frm_add_vat_assessment.rd_is_there_any_asset_sales[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_is_there_any_asset_sales_text").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_is_there_any_asset_sales_text").disabled = true;
	 document.getElementById("txt_is_there_any_asset_sales_text").value = '';
	 }
 }
}
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
if(id=='rd_whether_any_deposit')
{
for (var i=0; i < document.frm_add_vat_assessment.rd_whether_any_deposit.length; i++)
{
 if(document.frm_add_vat_assessment.rd_whether_any_deposit[i].checked)
 {
    str1 = document.frm_add_vat_assessment.rd_whether_any_deposit[i].value;
	
	if(str1 == 'yes')
	{
	
	 document.getElementById("challan").style.display = 'block';
	 }
	 else
	 {
	 document.getElementById("challan").style.display = 'none';
	
	 }
 }
}
}
//////////////////////////////////////////////////////////////////////////////////////
if(id=='rd_vat_applicable')
{
for (var i=0; i < document.frm_add_vat_assessment.rd_vat_applicable.length; i++)
{
 if(document.frm_add_vat_assessment.rd_vat_applicable[i].checked)
 {
    str1 = document.frm_add_vat_assessment.rd_vat_applicable[i].value;
	
	if(str1 == 'Yes')
	{
	
	 document.getElementById("audit_applicable").style.display = 'block';
	 }
	 else
	 {
	 document.getElementById("audit_applicable").style.display = 'none';
	
	 }
 }
}
}
/////////////////////////////////////////////////////////////////////////////////////
if(id=='rd_scrap_sale')
{
for (var i=0; i < document.frm_add_vat_assessment.rd_scrap_sale.length; i++)
{
 if(document.frm_add_vat_assessment.rd_scrap_sale[i].checked)
 {
    str1 = document.frm_add_vat_assessment.rd_scrap_sale[i].value;
	
	if(str1 == 'Yes')
	{
	
	 document.getElementById("scrap_sale").style.display = 'block';
	 document.getElementById("txt_scrap_amount").disabled = false;
	 }
	 else
	 {
	 document.getElementById("scrap_sale").style.display = 'none';
	  document.getElementById("txt_scrap_amount").disabled = true;
	
	 }
 }
}
}
//////////////////////////////////////////////////////////////////////////
if(id=='rd_payment_pending_from_client')
{
for (var i=0; i < document.frm_add_vat_assessment.rd_payment_pending_from_client.length; i++)
{
 if(document.frm_add_vat_assessment.rd_payment_pending_from_client[i].checked)
 {
    str1 = document.frm_add_vat_assessment.rd_payment_pending_from_client[i].value;
	
	if(str1 == 'Yes')
	{
	
	 
	 document.getElementById("txt_balance_amount").disabled = false;
	 }
	 else
	 {

	  document.getElementById("txt_balance_amount").disabled = true;
	
	 }
 }
}
}
///////////////////////////////////////////////////////////////////////////////
if(id=='rd_tds_on_scrap_sale')
{
for (var i=0; i < document.frm_add_vat_assessment.rd_tds_on_scrap_sale.length; i++)
{
 if(document.frm_add_vat_assessment.rd_tds_on_scrap_sale[i].checked)
 {
    str1 = document.frm_add_vat_assessment.rd_tds_on_scrap_sale[i].value;
	
	if(str1 == 'Yes')
	{
	
	 
	 document.getElementById("txt_tds_scrap_amount").disabled = false;
	 }
	 else
	 {

	  document.getElementById("txt_tds_scrap_amount").disabled = true;
	
	 }
 }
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
    <title>VAT Assessment</title>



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



<?php
$count = 0;
$sql=mysql_query("SELECT va_no from vat_assessment");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'VA'.$var;

?>


<form name="frm_add_vat_assessment" action="#" method="post" id="frm_add_vat_assessment">
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>VAT ASSESSMENT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VA No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_va_no" id="txt_va_no" size="10" disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y');?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">
    <option value="select">Select</option>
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

<tr style="display:none;"><td width="350"><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" checked="checked" /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="show_address()" /><b>Residential</b>
</td></tr>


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
<tr><td width="350"><label><b>Name of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"><input type="text" name="txt_cust_code" id="txt_cust_code" value ="<?php  echo $client_code ;?>"  style="display:none"/></td></tr>

<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" /></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>"  /></td></tr>


<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietary')  
{ ?> checked="checked" <?php } } ?> checked="checked"/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" onclick="display_wheter_for()" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?> /><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/><b>Private Limited</b></td></tr>


<!--<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor"/><b>Proprietor</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/><b>Private Limited</b></td></tr> -->

<tr><td><label><b>Name of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>


<tr><td rowspan="4"><label><b>Address of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"></td></tr>

<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"></td></tr>

<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"></td></tr>

<!--<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" disabled="disabled" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled"  /></td></tr> -->
<!--<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" disabled="disabled"  /></td></tr>
 -->
<tr><td width="350"><b>Period</b></td><td><!--<b>F.Y</b>--><input type="text" name="txt_period1" id="txt_period1" size="10" disabled="disabled"/><button id="f_btn2">...</button><b>To</b> <input type="text" name="txt_period2" id="txt_period2" size="10" disabled="disabled"/><button id="f_btn3">...</button> </td></tr>



<tr><td><label><b>Compute VAT & CST </b></label></td><td><input type="radio" name="rd_compute_vat_cst" id ="rd_compute_vat_cst" value="Payable"/><b>Payable</b><input type="radio" name="rd_compute_vat_cst" id ="rd_compute_vat_cst" value="Refundable"/><b>Refundable</b><br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label><b>Amount </b></label><input type="txt_compute_vat_cst_amount" id="txt_compute_vat_cst_amount" size="25" onkeyup="validatetxtbox(this.id);" /></td></tr>



<tr><td><label><b>Put Flaps Or Tags On Asset Purchases And Sales</b></label></td><td><input type="text" name="txt_put_flag_tag_asset_purchases_sales" id ="txt_put_flag_tag_asset_purchases_sales" size="50"  onkeyup="validatetxtbox(this.id);" maxlength ="50"></td></tr>

<tr><td><label><b>Estimated Charges<br />(Including Out of Pocket Expense And Govt. Fees)</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50"></td></tr>

<tr><td><label><b>Are There Any Extra Ordinary Activities <br />Other Than Regular Business Activity</b></label></td><td><input type="radio" name="rd_are_there_any_extra_ordinary_acti" id ="rd_are_there_any_extra_ordinary_acti" value="yes" onclick="display_text(this.id)"/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_are_there_any_extra_ordinary_acti" id ="rd_are_there_any_extra_ordinary_acti" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_are_there_any_extra_ordinary_acti_text" id="txt_are_there_any_extra_ordinary_acti_text" size="20" disabled="disabled" /></td></tr>

<tr><td><label><b>Is There Any Asset Sales, Whether VAT Is Paid On It</b></label></td><td><input type="radio" name="rd_is_there_any_asset_sales" id ="rd_is_there_any_asset_sales" value="yes" onclick="display_text(this.id)"/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_is_there_any_asset_sales" id ="rd_is_there_any_asset_sales" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_is_there_any_asset_sales_text" id="txt_is_there_any_asset_sales_text" size="20" disabled="disabled" /></td></tr>

<tr><td><label><b>Whether Any Deposit of Rs. 25000/- <br />Was Paid While Taking Registration</b></label></td><td><input type="radio" name="rd_whether_any_deposit" id ="rd_whether_any_deposit" value="yes" onclick="display_text(this.id)"/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_whether_any_deposit" id ="rd_whether_any_deposit" value="no" onclick="display_text(this.id)"/><b>No</b></td></tr>
<table width="750" id="challan" style="display:none" >
<tr><td width="350"><b>Challan of Rs. 25000</b></td><td width="390"><input type="radio" name="rdb_challan_of_rs_2500" id="rdb_challan_of_rs_2500" value="Recived"  /><b>Recived</b><input type="radio" name="rdb_challan_of_rs_2500" id="rdb_challan_of_rs_2500" value="Not Recived"  /><b>Not Recived</b></td></tr>
<tr><td width="350" ><label><b>Letter ofAuthority In Form 709</b></label></td><td><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="recived"/><b>Received</b><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="not recived"/><b>Not Received</b></td></tr>

<tr><td><label><b>Profession Tax Paid Challan </b></label></td><td><input type="radio" name="rd_profession_tax_paid_challan" id ="rd_profession_tax_paid_challan" value="recived"/><b>Received</b><input type="radio" name="rd_profession_tax_paid_challan" id ="rd_profession_tax_paid_challan" value="not recived"/><b>Not Received</b></td></tr>

<tr><td><label><b>Copy of Balance Sheet & Profit & Loss Account</b></label></td><td><input type="radio" name="rd_copy_balace_sheet" id ="rd_copy_balace_sheet" value="recived"/><b>Received</b><input type="radio" name="rd_copy_balace_sheet" id ="rd_copy_balace_sheet" value="not recived"/><b>Not Received</b></td></tr>


<tr><td><label><b>C Form</b></label></td><td><input type="radio" name="rd_c_form" id ="rd_c_form" value="Recived"/><b>Received</b><input type="radio" name="rd_c_form" id ="rd_c_form" value="Not Recived"/><b>Not Received</b><input type="radio" name="rd_c_form" id ="rd_c_form" value="NA"/><b>NA</b></td></tr>

<tr><td><label><b>Form H</b></label></td><td><input type="radio" name="rd_h_form" id ="rd_h_form" value="Recived"/><b>Received</b><input type="radio" name="rd_h_form" id ="rd_h_form" value="Not Recived"/><b>Not Received</b><input type="radio" name="rd_h_form" id ="rd_h_form" value="NA"/><b>NA</b></td></tr>

<tr><td><label><b>Export Sales Bills</b></label></td><td><input type="radio" name="rd_export_sales_bils" id ="rd_export_sales_bils" value="Recived"/><b>Received</b><input type="radio" name="rd_export_sales_bils" id ="rd_export_sales_bils" value="Not Recived"/><b>Not Received</b><input type="radio" name="rd_export_sales_bils" id ="rd_export_sales_bils" value="NA"/><b>NA</b></td></tr>

<tr><td><label><b>Is VAT Audit Applicable</b></label></td><td><input type="radio" name="rd_vat_applicable" id ="rd_vat_applicable" value="Yes" onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_vat_applicable" id ="rd_vat_applicable" value="No" onclick="display_text(this.id)"/><b>No</b></td></tr>
</table>
<table width="750" id="audit_applicable" style="display:none;">
<tr><td width="350"><label><b>VAT Audit Report Submitted Ack Duly Stamped and Signed by Respective STO</b></label></td><td width="360"><input type="radio" name="rd_vat_audit_report_submidtted" id ="rd_vat_audit_report_submidtted" value="Received"/><b>Received</b><input type="radio" name="rd_vat_audit_report_submidtted" id ="rd_vat_audit_report_submidtted" value="Not Received"/><b>Not Received</b></td></tr>

<tr><td><label><b>Signed VAT Audit Report</b></label></td><td><input type="radio" name="rd_signed_vat_audit_report" id ="rd_signed_vat_audit_report" value="Received"/><b>Received</b><input type="radio" name="rd_signed_vat_audit_report" id ="rd_signed_vat_audit_report" value="Not Received"/><b>Not Received</b></td></tr>

</table>
<table width="750">

<tr><td width="350"><label><b>Is VAT / CST / Both Returns to be Revised</b></label></td><td><input type="radio" name="rd_vat_cst_returns_revised" id ="rd_vat_cst_returns_revised" value="Yes"/><b>Yes</b><input type="radio" name="rd_vat_cst_returns_revised" id ="rd_vat_cst_returns_revised" value="No"/><b>No</b></td></tr>



<tr><td><label><b>IS J1 / J2 / BOTH to be Revised</b></label></td><td><input type="radio" name="rd_j1_j2_returns_revised" id ="rd_j1_j2_returns_revised" value="Yes"/><b>Yes</b><input type="radio" name="rd_j1_j2_returns_revised" id ="rd_j1_j2_returns_revised" value="No"/><b>No</b></td></tr>

<tr><td><label><b>Vat Challans Including TDS Certificates</b></label></td><td><input type="radio" name="rd_vat_challans_include_tds_certificates" id ="rd_vat_challans_include_tds_certificates" value="Received"/><b>Received</b><input type="radio" name="rd_vat_challans_include_tds_certificates" id ="rd_vat_challans_include_tds_certificates" value="Not Received"/><b>Not Received</b><input type="radio" name="rd_vat_challans_include_tds_certificates" id ="rd_vat_challans_include_tds_certificates" value="NA"/><b>NA</b></td></tr>


<tr><td><label><b>Purchase Orders</b></label></td><td><input type="radio" name="rd_purchase_order" id ="rd_purchase_order" value="Received"/><b>Received</b><input type="radio" name="rd_purchase_order" id ="rd_purchase_order" value="Not Received"/><b>Not Received</b><input type="radio" name="rd_purchase_order" id ="rd_purchase_order" value="NA"/><b>NA</b></td></tr>


<tr><td><label><b>Cancelled Cheque</b></label></td><td><input type="radio" name="rd_cancelled_cheque" id ="rd_cancelled_cheque" value="Received"/><b>Received</b><input type="radio" name="rd_cancelled_cheque" id ="rd_cancelled_cheque" value="Not Received"/><b>Not Received</b><input type="radio" name="rd_cancelled_cheque" id ="rd_cancelled_cheque" value="NA"/><b>NA</b></td></tr>


<tr><td><label><b>Suppliers Ledger Account Duly Signed & Stamped by Supplier</b></label></td><td><input type="radio" name="rd_suppliers_ledger_account" id ="rd_suppliers_ledger_account" value="Received"/><b>Received</b><input type="radio" name="rd_suppliers_ledger_account" id ="rd_suppliers_ledger_account" value="Not Received"/><b>Not Received</b><input type="radio" name="rd_suppliers_ledger_account" id ="rd_suppliers_ledger_account" value="NA"/><b>NA</b></td></tr>

<tr><td><label><b>Is Payment Pending From Client</b></label></td><td><input type="radio" name="rd_payment_pending_from_client" id ="rd_payment_pending_from_client" value="Yes" onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_payment_pending_from_client" id ="rd_payment_pending_from_client" value="No" onclick="display_text(this.id)"/><b>No</b>&nbsp;<b>Balance
Amount<input type="text" name="txt_balance_amount" id="txt_balance_amount" disabled="disabled" /></b></td></tr>

<tr><td><label><b>Labour Bills (Sub Head)</b></label></td><td><input type="radio" name="rd_labour_bills" id ="rd_labour_bills"  value="Received"/><b>Received</b><input type="radio" name="rd_labour_bills" id ="rd_labour_bills" value="Not Received"/><b>Not Received</b><input type="radio" name="rd_labour_bills" id ="rd_labour_bills" value="NA"/><b>NA</b></td></tr>


<tr><td><label><b>Are there Scrap Sale</b></label></td><td><input type="radio" name="rd_scrap_sale" id ="rd_scrap_sale" value="Yes"  onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_scrap_sale" id ="rd_scrap_sale" value="No"  onclick="display_text(this.id)"/><b>No</b>&nbsp;<b>Amount<input type="text" name="txt_scrap_amount" id="txt_scrap_amount"  disabled="disabled"/></b></td></tr>
</table>

<table width="750" id="scrap_sale"  style="display:none;">
<tr><td width="350"><label><b>Scrap Sale Bills</b></label></td><td width="360"><input type="radio" name="rd_scrap_sale_bill" id ="rd_scrap_sale_bill" value="Received"/><b>Received</b><input type="radio" name="rd_scrap_sale_bill" id ="rd_scrap_sale_bill" value="Not Received"/><b>Not Received</b><input type="radio" name="rd_scrap_sale_bill" id ="rd_scrap_sale_bill" value="NA"/><b>NA</b></td></tr>


<tr><td><label><b>Is there TDS on scrap sales</b></label></td><td><input type="radio" name="rd_tds_on_scrap_sale" id ="rd_tds_on_scrap_sale" value="Yes" onclick="display_text(this.id)"/><b>Received</b><input type="radio" name="rd_tds_on_scrap_sale" id ="rd_tds_on_scrap_sale" value="No" onclick="display_text(this.id)"/><b>No</b>&nbsp;<b>Amount<input type="text" name="txt_tds_scrap_amount" id="txt_tds_scrap_amount" disabled="disabled" /></b></td></tr>

</table>






<table width="750">
<tr><td width="350"><label><b>Any Other Information</b></label></td><td>
<textarea name="txt_any_other_information" id="txt_any_other_information"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38"></textarea>
</td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="25" disabled="disabled"/><button id="f_btn4">...</button></td></tr>

<tr><td><label><b>Amount</b></label></td><td><input type="text" name="txt_amount" id="txt_amount" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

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

<!--<tr><td colspan="2">
<center><input type="button" name="btn_add_vat_assessment" id="btn_add_vat_assessment" value="Save" onclick="add_vat_assessment()"   /></center>
</td></tr>

</table> -->

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_add_vat_assessment" id="btn_add_vat_assessment" value="Save" onclick="add_vat_assessment();show_generic_code();"  /></center>
</td></tr>


<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="vat_assessment" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="va_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="VAT ASSESSMENT" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_vat_assessment.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_va_no" />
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
generic_remarks('vat_assessment','va_no',$code,'Add','VA');
?>
</tr></table>


<div id="error"></div>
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
        inputField : "txt_period1",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_period2",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	  
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_bill_date",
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
