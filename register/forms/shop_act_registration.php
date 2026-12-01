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
	
function displayownedother()
{

 if(document.frm_shop_act_regi.other_owned_proff.checked == true)
 {

	 document.getElementById("txt_other_owned_proof").disabled = false;
 }
 if(document.frm_shop_act_regi.other_owned_proff.checked == false)
 {
	 document.getElementById("txt_other_owned_proof").disabled = true;
 }
 
 
}

function displayrentedother()
{

 if(document.frm_shop_act_regi.other_rented_proff.checked == true)
 {

	 document.getElementById("txt_other_rented_proof").disabled = false;
 }
 if(document.frm_shop_act_regi.other_rented_proff.checked == false)
 {
	 document.getElementById("txt_other_rented_proof").disabled = true;
 }
 
 
}	
	
	
function dispalyadditionaladdress()
{
for (var i=0; i < document.frm_shop_act_regi.rdb_business_branch.length; i++)
{
 if(document.frm_shop_act_regi.rdb_business_branch[i].checked)
 {
    str1 = document.frm_shop_act_regi.rdb_business_branch[i].value;
	
	if(str1 == 'Yes')
	{
	 document.getElementById("txt_business_branch").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_business_branch").disabled = true;
	 document.getElementById("txt_business_branch").value = '';
	 }
 }
}

}

	
	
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
	
	
	
	

function showresaddr()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;

var str1 = '';
	for (var i=0; i < document.frm_shop_act_regi.rdb_addr.length; i++)
  	{
   			if (document.frm_shop_act_regi.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_shop_act_regi.rdb_addr[i].value;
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
xmlhttp.open("GET","showshopactregistrtionaddress.php?id="+str+"&id1="+str1,true);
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

 var a = document.getElementById("txt_sar_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_firm").value;
	  var e = document.getElementById("radio_constitution").value;
	  var f = document.getElementById("txt_name_of_authorised_signatory").value;
	 
	  
	  var btn = document.getElementById("btn_shop_act_regi");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	   var radio_constitution = '';
		for (var i=0; i < document.frm_shop_act_regi.radio_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_regi.radio_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_shop_act_regi.radio_constitution[i].value;
     		 }
   		}
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && radio_constitution!='')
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
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Shop Act Registration </title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../../jquery.js"></script> -->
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
                                        <h2 class="art-postheader">
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
 <?php
$count = 0;
$sql1=mysql_query("SELECT sar_no from shop_act_registration order by sar_no");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}
$var = $count + 1;
$code = 'SAR'.$var;
$date =date('d-m-Y');
?>   
<form name="frm_shop_act_regi" action="#" method="post" id="frm_shop_act_regi">
<table align="center" border="1" width="750">
<tr><td><h2><center>Shop Act Registration</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>SAR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_sar_no" id="txt_sar_no" size="10" onkeyup="validatetxtbox(this.id);" value="<?php echo $code; ?>" disabled="disabled"  maxlength ="20" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date; ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="showresaddr()" disabled="disabled">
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
<tr style="display:none;"><td width="340"><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" checked="checked" onclick="showresaddr()"/><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="showresaddr()" /><b>Residential</b>
</td></tr>
</table>

<table id="tblresaddr" border="1" width="750" align="center"><tbody></tbody></table>

<table id="tblhideresaddr" border="1" width="750" align="center"><tbody> 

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

<tr><td width="340"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_firm" id = "txt_name_of_firm" size="50"onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php  echo $client_code ;?>" style="display:none"/></td></tr>

<tr><td width="340"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="radio_constitution" id ="radio_constitution" value="Proprietary" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked"/>Proprietary<input type="radio" name="radio_constitution" id ="radio_constitution" value="Partnership" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?>/>Partnership<input type="radio" name="radio_constitution" id ="radio_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>


<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address1" id="txt_address1" size="50" onKeyUp="validatetxtbox(this.id);" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>" maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_address2" id="txt_address2" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" disabled="disabled" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled"  value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"/></td></tr>
<tr><td><b>PAN NUMBER</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>

<tr><td width="340"><b>Nature of Business</b></td><td><input type="text" name="txt_nature_of_business" id="txt_nature_of_business"/></td></tr>

<tr><td><label><b>P A N of Proprietor/Partnership/<br />Private Limited Company</b></label></td><td><input type="text" name="txt_pan_of_company" id="txt_pan_of_company" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>
</tbody></table>
<table align="center" border="1" width="750">

<tr><td width="340"><label><b>If Registration is late then Penalty of Rs.</b></label></td><td><input type="text" name="txt_penalty" id = "txt_penalty" size="50"  /></td></tr>

<tr><td align="center" colspan="2"><center><b>Proof Of Business Address</b></center></td></tr>

<tr><td><b>If Owned</b></td><td><input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned" id="muncipal_tax_reciept_owned" value="yes"/>  Municipal Tax Receipt<br /><input type="checkbox" name="chk_index_2" id="chk_index_2" value="Index_2" />Index 2 <br /><input type="checkbox" name="other_owned_proff" id="other_owned_proff" value="yes" onclick="displayownedother()"/>Other<input type="text" name="txt_other_owned_proof" id="txt_other_owned_proof" disabled="disabled" /></tr>
<tr><td><b>If Rented</b></td><td><input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented" id="muncipal_tax_reciept_rented" value="yes"/>  Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes"/>Leave and License Agreement Owners No Objection<br /> Certificate On Rs.100/- Stamp Paper<br /><input type="checkbox" name="chk_rent_agreement" id="chk_rent_agreement" value="Rent Agreement" />Rent Agreement<br>
<input type="checkbox" name="chk_noc" id="chk_noc" value="Noc" />NOC<br>
<input type="checkbox" name="other_rented_proff" id="other_rented_proff" value="yes" onclick="displayrentedother()" />Other<input type="text" name="txt_other_rented_proof" id="txt_other_rented_proof" disabled="disabled" /></td></tr>

<tr><td><br /><br /><br /><b>Whether Futher Documents Recived ?</b></td><td>
<input type="checkbox" name="chk_partnership_deed" id="chk_partnership_deed" value="partnership deed" />Partnership Deed<br />
<input type="checkbox" name="chk_all_partners_address_proff" id="chk_all_partners_address_proff" value="All Partners address Address proff" />All Partners Address Proof<br />
<input type="checkbox" name="chk_moa_and_aoa" id="chk_moa_and_aoa" value="Moa and Aoa" />Moa & Aoa<br />
<input type="checkbox" name="chk_certificate_of_incorporation" id="chk_certificate_of_incorporation" value="Certificate Of Incorporation" />Certificate Of Incorporation<br />
<input type="checkbox" name="chk_pan_copies" id="chk_pan_copies" value="Pan Copies" />Pan Copies<br />

</td></tr>

<tr><td><label><b>Number Of Employees</b></label></td><td><input type="text" name="txt_number_of_employees" id="txt_number_of_employees" size="10" onkeyup="validatetxtbox(this.id);"  maxlength ="10"></td></tr>
<tr><td><label><b>Date Of Commencement Of Business</b></label></td><td><input type="text" name="txt_date_of_commencement_of_business" id="txt_date_of_commencement_of_business" size="10" disabled="disabled" /><button id="f_btn2">...</button></td>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20"></td></tr>

<tr><td><label><b>P A N of Owner Of Premises</b></label></td><td><input type="text" name="txt_pan_of_owner_of_premisis" id="txt_pan_of_owner_of_premisis" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr><tr><td><label><b>Is there any Additional Place of Business or Branch</b></label></td><td><input type="radio" name="rdb_business_branch" id="rdb_business_branch" value="Yes" onclick="dispalyadditionaladdress()" />Yes<input type="radio" name="rdb_business_branch" id="rdb_business_branch" value="No" onclick="dispalyadditionaladdress()"  />No<input type="text" name="txt_business_branch" id="txt_business_branch" disabled="disabled" size="60" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>

<tr><td><label><b>If Partnership Firm :- Partnership Deed</label></b></td><td>
<input type="radio" name="rdb_partnership_deed" id="rdb_partnership_deed" value="Yes" />Yes<input type="radio" name="rdb_partnership_deed" id="rdb_partnership_deed" value="No" />No
</td></tr>

<tr><td><label><b>If private limites - Memorandum and Articles of association</label></b></td><td>
<input type="radio" name="rdb_private_limited" id="rdb_private_limited" value="Yes" />Yes<input type="radio" name="rdb_private_limited" id="rdb_private_limited" value="No" />No
</td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="10" disabled="disabled" /><button id="f_btn3">...</button></td></tr>

<tr><td><label><b>Amount Received</b></label></td><td><input type="text" name="txt_amount_recieved" id="txt_amount_recieved" size="20"></td></tr>
<tr><td><label><b>Certificate Received On </b></label></td><td><input type="text" name="txt_certificate_recieved_on" id="txt_certificate_recieved_on" size="10" disabled="disabled" /><button id="f_btn4">...</button></td></tr>
<tr><td><label><b>Shop Act Registration No</b></label></td><td><input type="text" name="txt_shop_act_registration_no" id="txt_shop_act_registration_no" size="20" maxlength="20"/></td></tr>
<td><label><b>Other</label></b></td><td><input type="text" name="txt_other" id="txt_other" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>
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

<tr style="display:none"><td><label><b>Approved By</b></label></td>
<td><select name="txt_approved_by" id="txt_approved_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp where status!='disabled'";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>


<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_shop_act_regi" id="btn_shop_act_regi" value="Save" onclick="shop_act_regi();show_generic_code();"/></center>
</td></tr>



<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="shop_act_registration" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="sar_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="Shop Act Registration" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_shop_act_registration.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_sar_no" />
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
generic_remarks('shop_act_registration','sar_no',$code,'Add','SAR');
?>
</tr></table>





<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<!--<script type="text/javascript" src="../js/jquery.js"></script> --> 


<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	   <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_commencement_of_business",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_bill_date",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_certificate_recieved_on",
        trigger    : "f_btn4",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script><div class="art-content-layout">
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
