<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function showresaddr()
{


document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;

var str1 = '';
	for (var i=0; i < document.frm_add_import_export_code_registration.rdb_addr.length; i++)
  	{
   			if (document.frm_add_import_export_code_registration.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_import_export_code_registration.rdb_addr[i].value;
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
xmlhttp.open("GET","import_export_code_registration_address.php?id="+str+"&id1="+str1,true);
xmlhttp.send();

}
</script>
<script type="text/javascript">
	
function btn_printenable(form)
{

var objA1 = document.getElementById('btn_add_import_export_code_registration');

var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_str_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_firm').value;
var d = document.getElementById('txt_name_of_signatory').value;


 if(a!='' && b!='select' && c!='' && d!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
 
}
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

   var d = document.getElementById("txt_name_of_signatory").value;
	
	  var btn = document.getElementById("btn_add_import_export_code_registration");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' &&c!='' &&*/  d!='')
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


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>IMPORT EXPORT CODE REGISTRATION</title>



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
<?php include('generic_logout.php'); ?>                                                </div>
                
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
								
					<form action="#" name="frm_add_import_export_code_registration"  method="post" id="frm_add_import_export_code_registration">
							
<table class="table" width="750" align="center" >
<tr><td colspan="4"><h2><center>IMPORT EXPORT CODE REGISTRATION</center></h2></td></tr>
<?php
$count = 0;
$sql=mysql_query("SELECT str_no from import_export_code_registration");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'IECR'.$var;
$date =date('d-m-Y');

?>



<tr><td colspan="4"><label><b>I.E.C.R No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_str_no" id="txt_str_no" size="10" value="<?php echo $code; ?>" disabled="disabled" />
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" onkeyup="validatetxtbox(this.id);" value="<?php echo $date; ?>" disabled="disabled"  maxlength ="20"/>
<b>Token No.<font color="#FF0000">*</font></b>
<!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" style="display:none"/> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" style="display:none"/>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled" onchange="showresaddr()">
<!--    <option value="select">Select</option>
-->	<?php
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
<tr style="display:none;"><td width="340"><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" checked="checked" onclick="showresaddr()"/><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="showresaddr()" /><b>Residential</b>
</td></tr>
</table>

<table id="tblresaddr" border="1" width="750" align="center"><tbody></tbody></table>



<table id="tblhideresaddr" border="1" width="750" align="center"><tbody> 

<tr><td width="330"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_firm" id = "txt_name_of_firm" size="50"onkeyup="validatetxtbox(this.id);" value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"  maxlength ="50"></td></tr>


<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="radio_constitution" id ="radio_constitution" value="Proprietary" checked="checked"/>Proprietary<input type="radio" name="radio_constitution" id ="radio_constitution" value="Partnership" />Partnership<input type="radio" name="radio_constitution" id = "radio_constitution" value="Private Limited"/>Private Limited</td>
</tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_signatory" id="txt_name_of_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>


<tr><td rowspan="4"><b>Address Of Business Place</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>" size="50"/></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>" size="50"/></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" size="50"/></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" size="50"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>" size="30"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>" size="30"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>" size="30"/></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled" ></td></tr>

<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled" ></td></tr>

<tr style="display:none;"><td>Cust_code</td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" disabled="disabled" ></td></tr>

</tbody></table>


<table align="center" border="1" width="750">
<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Business Address</font></center></b></label></td></tr>
<tr style="display:none;"><td><input type="text" name="txt_penalty" id="txt_penalty" /></td></tr>
<tr><td><label><b><br /><br />IF Owned</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes" />Electricity Bill<br>
<input type="checkbox" name="municipal_tax_receipt_owned" id="municipal_tax_receipt_owned" value="yes" />Tax Receipt<br />
<input type="checkbox" name="passport_owned" id="passport_owned" value="yes" />Passport<br />
<input type="checkbox" name="drive_license_owned" id="drive_license_owned" value="yes" />Drive License  </td></tr>

<tr><td><label><b><br /><br />IF Rented</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes" />Electricity Bill <br />
<input type="checkbox" name="municipal_tax_receipt_rented" id="municipal_tax_receipt_rented" value="yes" />Municipal Tax Receipt<br />
<input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes" />Owner leave and license agreement registered or notarised owners No Objection Certificate</td></tr>


<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Residential Address of Proprietor/All Partner/All Directors:</font></center></b></label></td></tr>

<tr><td><label><b><br /><br />IF Owned</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_address_owned" id="electricity_bill_address_owned" value="yes" />Electricity Bill <br />

<input type="checkbox" name="municipal_tax_receipt_address_owned" id="municipal_tax_receipt_address_owned" value="yes" />Municipal Tax Receipt <br />
<input type="checkbox" name="passport_address_owned" id="passport_address_owned" value="yes" />Passport<br />
<input type="checkbox" name="drive_license_address_owned" id="drive_license_address_owned" value="yes" />Drive License<br />
<input type="checkbox" name="election_card_address_owned" id="election_card_address_owned" value="yes" />Election Card </td></tr>

<tr><td><label><b><br /><br />IF Rented</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_address_rented" id="electricity_bill_address_rented" value="yes" />Electricity Bill <br />
<input type="checkbox" name="municipal_tax_receipt_address_rented" id="municipal_tax_receipt_address_rented" value="yes" />Municipal Tax Receipt<br />
<input type="checkbox" name="objection_certificate_address_rented" id="objection_certificate_address_rented" value="yes" />Leave and license agreement registered or notarised owners No Objection Certificate</td></tr>


<tr><td><label><b>If Private Limited Company, Whether Further Documents Recieved</b></label></td>
<td colspan="6"><input type="checkbox" name="chk_moa_aoa" id="chk_moa_aoa" value="MOA_AOA" />Moa & Aoa<br />
<input type="checkbox" name="chk_cretificate_of_incorporation" id="chk_cretificate_of_incorporation" value="cretificate_of_incorporation" />Certificate of Incorporation<br />
<input type="checkbox" name="chk_list_of_directors" id="chk_list_of_directors" value="List_of_directors" />List of Directors<br />
<input type="checkbox" name="chk_bank_certificate_private_ltd" id="chk_bank_certificate_private_ltd" value="Bank_certificate_private_ltd" />Bank Certificate (Authorized Person)
</td></tr>

<tr><td><label><b>Partnership Firm, Whether Further Documents Recieved</b></label></td>
<td colspan="6"><input type="checkbox" name="chk_partnership_deed" id="chk_partnership_deed" value="Partnership_deed" />Partnership Deed<br />
<input type="checkbox" name="chk_list_of_all_partners" id="chk_list_of_all_partners" value="list_of_all_partners" />List of all Partners<br />
<input type="checkbox" name="chk_address_of_proff" id="chk_address_of_proff" value="Address_of_proff" />Address Proof & I.D. Proof of All Partners<br />
<input type="checkbox" name="chk_bank_certificate_partnership" id="chk_bank_certificate_partnership" value="Bank_certificate_partnership" />Bank Certificate (Authorized Person)
</td></tr>

<tr><td><label><b>Bank Certificate</b></label></td><td  colspan="4"><input type="radio" name="rdb_bank_certificate" id="rdb_bank_certificate" value="Recived" />Recived<input type="radio" name="rdb_bank_certificate" id="rdb_bank_certificate" value="Not Recived" />Not Recived</td>
</tr>

<tr><td><label><b>Date of Commencenent of Business<br>(ON LETTERHEAD OF BANK ALONG WITH PHOTO ATTESTATION)</br></b></label></td><td colspan="5"><input type="text" name="txt_date_of_business" id="txt_date_of_business" size="10" disabled="disabled" /><button id="f_btn1">...</button></td>
</tr>
<tr><td><label><b>Estimated Charges(Including Out Of pocket Express And Govt.Fess)</b></label></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="30" /></td>
</tr>
<tr><td></td><td colspan="5"><input type="checkbox" name="shop_act_license" id="shop_act_license" value="yes" /><label>Shop Act License</label><br />
<input type="checkbox" name="grampanchayat_objection_certificate" id="grampanchayat_objection_certificate" value="yes" />Grampanchayat No Objection Certificate</td>
</tr>


<tr><td></td><td colspan="5"><label><input type="checkbox" name="pan_of_proprietor" id="pan_of_proprietor" value="yes" />Pan Of Proprietor</label><br />
<input type="checkbox" name="chk_partnership" id="chk_partnership" value="yes" />Partnership <br />
<input type="checkbox" name="chk_private_limited" id="chk_private_limited" value="yes" />Private Limited Company & Partners<br />
<input type="checkbox" name="chk_directors" id="chk_directors" value="yes" />Directors</td>
</tr>
<!--<tr><td colspan="4"><label><b>Bank Certificate on letterhead of bank along with photo Attestation</b></label></td>
</tr> -->

<tr style="display:none;"><td><label><b>Nature of Service Provided</b></label></td><td colspan="5"><input type="text" name="txt_nature_provided" id="txt_nature_provided" size="30"/></td>
</tr>
<tr><td><label><b>Is There any additional place of Business or Branch</b></label></td><td colspan="5"><input type="text" name="txt_business_branch" id="txt_business_branch" size="30"/></td></tr>

<tr><td colspan="8" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Cancelled Cheque of Current Account</font></center></b></label></td></tr>
<tr><td><label><b>Name of Bank</b></label></td><td colspan="5"><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="30"/></td></tr>
<tr><td><label><b>Branch</b></label></td><td colspan="5"><input type="text" name="txt_branch" id="txt_branch" size="30"/></td></tr>
<tr><td><label><b>Account Number</b></label></td><td colspan="5"><input type="text" name="txt_acc_no" id="txt_acc_no" size="30"/></td></tr>
<tr><td><label><b>Micr Code</b></label></td><td colspan="5"><input type="text" name="txt_micr_code" id="txt_micr_code" size="30"/></td></tr>

<!--Start New field -->


<tr><td><label><b>Company Letter Head In Duplicate</b></label></td><td><input type="radio" name="rd_company_letter_head_dup" id ="rd_company_letter_head_dup" value="Recived"/>Recived<input type="radio" name="rd_company_letter_head_dup" id ="rd_company_letter_head_dup" value="Not Recived" />Not Recived</td></tr>

<tr><td><label><b>Passport size three colour Photographs of Signatory</b></label></td><td><input type="radio" name="rd_passport_size_photo" id ="rd_passport_size_photo" value="Recived"/>Recived<input type="radio" name="rd_passport_size_photo" id ="rd_passport_size_photo" value="Not Recived" />Not Recived</td><tr>


<!--end New field -->


<tr><td><label><b>If Partnership Firm: Partnership Deed</b></label></td><td colspan="5"><input type="text" name="txt_partnership_firm" id="txt_partnership_firm" size="50"/></td></tr>

<tr><td><label><b>If private limited company: Memorandum and articles of association</b></label></td><td colspan="5"><input type="text" name="txt_private_limited" id="txt_private_limited" size="50"/></td></tr>

<tr style="display:none;"><td><label><b>Profession Tax Number of Proprietor/Partners/Directors and Company</b></label></td><td colspan="5"><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50"/></td></tr>


<tr style="display:none"><td><label><b>Prepared By</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php

$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}

?>

</select>

</td></tr>

<tr style="display:none"><td><label><b>Work Done By</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>
<tr style="display:none;">
<td><b>Approved By</b></td>
<td colspan="3"><select name="txt_approved_by" id="txt_approved_by" style="width:200px"><option></option>
<option value='select' selected="selected">Select</option>
<?php

$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>
</select></td>
</tr>

<tr><td id="bt_save" colspan="6"><center><input type="button" name="btn_add_import_export_code_registration" id="btn_add_import_export_code_registration" value="Save" onclick="add_import_export_code_registration();show_generic_code();"/>

</center></td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="import_export_code_registration" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="str_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="IMPORT AND EXPORT CODE REG" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_import_export_code_registration.php" />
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
generic_remarks('import_export_code_registration','str_no',$code,'Add','IECR');
?>



<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_business",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	 
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>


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
