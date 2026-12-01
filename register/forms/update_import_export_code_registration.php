<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>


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
	<ul class="art-hmenu">
		
	</ul>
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
								<form action="../reports/update_import_export_code_registration.php" name="frm_update_import_export_code_registration" id = "frm_update_import_export_code_registration" method="post"  enctype="multipart/form-data" target="_blank" >
<table class="table" width="750" align="center">

<tr><td colspan=" 5"><h2><center>Import Export Code Registration</center></h2>
<?php
$count = 0;
$sql=mysql_query("SELECT * from import_export_code_registration where str_no='$_POST[cmb_str_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['str_no'];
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

<input type="text" name="cmb_str_no" id="cmb_str_no" value="<?php echo $_POST['cmb_str_no'] ?>" style="display:none" />
<tr><td colspan="4"><label><b>I.E.C.R No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_str_no" id="txt_str_no" size="10" disabled="disabled" value="<?php echo $row['str_no']; ?>"/><input type="text" name="txt_str_no" id="txt_str_no" size="10"  value="<?php echo $row['str_no']; ?>" style="display:none;"/><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" value="<?php echo $row['nwr_no']; ?>" style="display:none" /> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" value="<?php echo $row['vn_no']; ?>"  style="display:none"/>
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
	<?php
	/*echo "<option value='$row[token_no]' selected='selected'> $row[token_no] </option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='18'");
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
</td>
</tr>

<tr><td> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[str_no]'");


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
<tr><td width="270"><label><b>Name of the Firm<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_firm" id="txt_name_of_firm" size="50" value="<?php echo $row['name_of_firm']; ?>" />
</td></tr>
<tr style="display:none;"><td ><b>If Registration is late then Penalty of Rs.</b></td><td colspan="5"><input type="text" name="txt_penalty" id="txt_penalty" size="50" value="<?php echo $row['penalty_rs']; ?>"  /></td></tr>


<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td colspan="4"><input type="radio" name="radio_constitution" id ="radio_constitution" value="Proprietary"  <?php if($row['contitution'] == 'Proprietary') { ?> checked="checked" <?php } ?>/>

Proprietary <input type="radio" name="radio_constitution" id ="radio_constitution" value="Partnership" <?php if($row['contitution'] == 'Partnership') { ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="radio_constitution" id = "radio_constitution" value="Private Limited" <?php if($row['contitution'] == 'Private Limited') { ?> checked="checked" <?php } ?>/>Private Limited</td>
</tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_signatory" id="txt_name_of_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorised_signatory']; ?>"></td></tr>


<tr><td rowspan="4"><b>Address Of Business Place</b></td><td colspan="4"><input type="text" name="txt_address1" id="txt_address1"  value="<?php echo $row['address1']; ?>" size="50"/></td>
<tr><td colspan="4"><input type="text" name="txt_address2" id="txt_address2" value="<?php echo $row['address2']; ?>"  size="50"/></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address3" id="txt_address3" value="<?php echo $row['address3']; ?>"  size="50"/></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address4" id="txt_address4" value="<?php echo $row['address4']; ?>"  size="50"/></td></tr>

<tr><td><b>City</b></td><td colspan="4"><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>"  size="30"/></td></tr>
<tr><td><b>State</b></td><td colspan="4"><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>"  size="30"/></td></tr>
<tr><td><b>Pin Code</b></td><td colspan="4"><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pin_code']; ?>"  size="30"/></td></tr>

<tr><td><b>PAN No.</b></td><td colspan="4"><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_no']; ?>"  ></td></tr>

<tr><td><b>Financial Year</b></td><td colspan="4"><input type="text" name="txt_finacial_year" id="txt_finacial_year" value="<?php echo $row['year']; ?>" ></td></tr>

<tr style="display:none;"><td>Cust_code</td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value="<?php echo $row['cust_code']; ?>"  ></td></tr>

<tr style="display:none;"><td><input type="text" name="txt_penalty" id="txt_penalty" /></td></tr>

<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Business Address</font></center></b></label></td></tr>

<tr><td><label><b><br /><br />IF Owned</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes" <?php if($row['business_proof_if_owned_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />
<input type="checkbox" name="municipal_tax_receipt_owned" id="municipal_tax_receipt_owned" value="yes" <?php if($row['business_proof_if_owned_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="passport_owned" id="passport_owned" value="yes" <?php if($row['business_proof_if_owned_passport'] == 'yes') { ?> checked="checked" <?php } ?> />
Passport<br />
<input type="checkbox" name="drive_license_owned" id="drive_license_owned" value="yes" <?php if($row['business_proof_if_owned_drive_licence'] == 'yes') { ?> checked="checked" <?php } ?> />Drive License</td></tr>

<tr><td><label><b><br /><br />IF Rented</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes" <?php if($row['business_proof_if_rented_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_rented" id="municipal_tax_receipt_rented" value="yes" <?php if($row['business_proof_if_rented_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />
<input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes" <?php if($row['business_proof_if_rented_no_objection_certificate'] == 'yes') { ?> checked="checked" <?php } ?> />Owner leave and license agreement registered or notarised owners No Objection Certificate</td></tr>


<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Residential Address of Proprietor/All Partner/All Directors:</font></center></b></label></td></tr>

<tr><td><label><b>IF Owned</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_address_owned" id="electricity_bill_address_owned" value="yes" <?php if($row['address_proof_if_owned_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_address_owned" id="municipal_tax_receipt_address_owned" value="yes" <?php if($row['address_proof_if_owned_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />

<input type="checkbox" name="passport_address_owned" id="passport_address_owned" value="yes" <?php if($row['address_proof_if_owned_passport'] == 'yes') { ?> checked="checked" <?php } ?> />Passport<br />
<input type="checkbox" name="drive_license_address_owned" id="drive_license_address_owned" value="yes" <?php if($row['address_proof_if_owned_drive_licence'] == 'yes') { ?> checked="checked" <?php } ?> />Drive License <br />
<input type="checkbox" name="election_card_address_owned" id="election_card_address_owned" value="yes" <?php if($row['address_proof_if_owned_election_card'] == 'yes') { ?> checked="checked" <?php } ?> />Election Card<br />
</td></tr>

<tr><td><label><b>IF Rented</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_address_rented" id="electricity_bill_address_rented" value="yes" <?php if($row['address_rented_if_owned_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_address_rented" id="municipal_tax_receipt_address_rented" value="yes" <?php if($row['address_rented_if_owned_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />
<input type="checkbox" name="objection_certificate_address_rented" id="objection_certificate_address_rented" value="yes" <?php if($row['address_rented_if_owned_no_objection_certificate'] == 'yes') { ?> checked="checked" <?php } ?> />
Leave and License agreement registered or notarised Owners No Objection Certificate</td></tr>

<tr><td><label><b>If Private Limited Company, Whether Further Documents Recieved</b></label></td>
<td colspan="6"><input type="checkbox" name="chk_moa_aoa" id="chk_moa_aoa" value="MOA_AOA"  <?php if($row['moa_aoa'] == 'MOA_AOA') { ?> checked="checked" <?php } ?> />Moa & Aoa<br />
<input type="checkbox" name="chk_cretificate_of_incorporation" id="chk_cretificate_of_incorporation" value="cretificate_of_incorporation"  <?php if($row['cretificate_of_incorporation'] == 'cretificate_of_incorporation') { ?> checked="checked" <?php } ?> />Certificate of Incorporation<br />
<input type="checkbox" name="chk_list_of_directors" id="chk_list_of_directors" value="List_of_directors"  <?php if($row['list_of_directors'] == 'List_of_directors') { ?> checked="checked" <?php } ?> />List of Directors<br />
<input type="checkbox" name="chk_bank_certificate_private_ltd" id="chk_bank_certificate_private_ltd" value="Bank_certificate_private_ltd"  <?php if($row['bank_certificate_private_ltd'] == 'Bank_certificate_private_ltd') { ?> checked="checked" <?php } ?> />Bank Certificate (Authorized Person)
</td></tr>

<tr><td><label><b>Partnership Firm, Whether Further Documents Recieved</b></label></td>
<td colspan="6"><input type="checkbox" name="chk_partnership_deed" id="chk_partnership_deed" value="Partnership_deed"  <?php if($row['partnership_deed_proff'] == 'Partnership_deed') { ?> checked="checked" <?php } ?> />Partnership Deed<br />
<input type="checkbox" name="chk_list_of_all_partners" id="chk_list_of_all_partners" value="list_of_all_partners"  <?php if($row['list_of_all_partners'] == 'list_of_all_partners') { ?> checked="checked" <?php } ?> />List of all Partners<br />

<input type="checkbox" name="chk_address_of_proff" id="chk_address_of_proff" value="Address_of_proff"  <?php if($row['address_of_proff'] == 'Address_of_proff') { ?> checked="checked" <?php } ?> />Address Proof & I.D. Proof of All Partners<br />
<input type="checkbox" name="chk_bank_certificate_partnership" id="chk_bank_certificate_partnership" value="Bank_certificate_partnership"  <?php if($row['bank_certificate_partnership'] == 'Bank_certificate_partnership') { ?> checked="checked" <?php } ?> />Bank Certificate (Authorized Person)
</td></tr>

<tr><td><label><b>Bank Certificate</b></label></td><td  colspan="4"><input type="radio" name="rdb_bank_certificate" id="rdb_bank_certificate" value="Recived" <?php if($row['bank_certificate'] == 'Recived') { ?> checked="checked" <?php } ?> />Recived<input type="radio" name="rdb_bank_certificate" id="rdb_bank_certificate" value="Not Recived" <?php if($row['bank_certificate'] == 'Not Recived') { ?> checked="checked" <?php } ?> />Not Recived</td>
</tr>



<tr><td><label><b>Date Of Commencenent of Business<br>(ON LETTERHEAD OF BANK ALONG WITH PHOTO ATTESTATION)</br></b></label></td><td colspan="5"><input type="text" name="txt_date_of_business" id="txt_date_of_business" value="<?php echo dateconvert($row['date_of_commencement_of_business']); ?>" disabled="disabled" /><button id="f_btn1">...</button></td>
</tr>
<tr><td><label><b>Estimated Charges(Including Out of pocket express and Govt.Fess)</b></label></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="30" value="<?php echo $row['estimated_charges']; ?>"  /></td>
</tr>
<tr><td></td><td colspan="5"><input type="checkbox" name="shop_act_license" id="shop_act_license" value="yes" <?php if($row['shop_act_licence'] == 'yes') { ?> checked="checked" <?php } ?> /><label>Shop Act License</label><br />
<input type="checkbox" name="grampanchayat_objection_certificate" id="grampanchayat_objection_certificate" value="yes" <?php if($row['grampanchayat_no_objection_certificate'] == 'yes') { ?> checked="checked" <?php } ?> />Grampanchayat No Objection Certificate</td>
</tr>


<tr><td></td><td colspan="5"><input type="checkbox" name="pan_of_proprietor" id="pan_of_proprietor" value="yes" <?php if($row['pan_of_proprietor'] == 'yes') { ?> checked="checked" <?php } ?> /><label>Pan Of Proprietor</label><br />
<input type="checkbox" name="chk_partnership" id="chk_partnership" value="yes" <?php if($row['partnership'] == 'yes') { ?> checked="checked" <?php } ?> />Partnership<br />
<input type="checkbox" name="chk_private_limited" id="chk_private_limited" value="yes" <?php if($row['pvt_ltd_company'] == 'yes') { ?> checked="checked" <?php } ?> />Private Limited Company & Partners<br />
<input type="checkbox" name="chk_directors" id="chk_directors" value="yes" <?php if($row['director'] == 'yes') { ?> checked="checked" <?php } ?> />Directors</td>
</tr>

<tr style="display:none;"><td><label><b>Nature of Service Provided</b></label></td><td colspan="5"><input type="text" name="txt_nature_provided" id="txt_nature_provided" size="30" value="<?php echo $row['nature_of_service']; ?>" /></td>
</tr>
<tr><td><label><b>Is there any additional place of Business or Branch</b></label></td><td colspan="5"><input type="text" name="txt_business_branch" id="txt_business_branch" size="30" value="<?php echo $row['branch_of_business']; ?>" /></td></tr>


<tr><td colspan="8" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Cancelled Cheque of Current Account</font></center></b></label></td></tr>
<tr><td><label><b>Name of Bank</b></label></td><td colspan="5"><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="30" value="<?php echo $row['name_of_bank']; ?>" /></td></tr>
<tr><td><label><b>Branch</b></label></td><td colspan="5"><input type="text" name="txt_branch" id="txt_branch" size="30" value="<?php echo $row['branch_of_bank']; ?>"  /></td></tr>
<tr><td><label><b>Account Number</b></label></td><td colspan="5"><input type="text" name="txt_acc_no" id="txt_acc_no" size="30" value="<?php echo $row['account_no']; ?>" /></td></tr>
<tr><td><label><b>Micr Code</b></label></td><td colspan="5"><input type="text" name="txt_micr_code" id="txt_micr_code" size="30" value="<?php echo $row['micr_code']; ?>" /></td></tr>


<tr><td><label><b>Company Letter Head In Duplicate</b></label></td><td><input type="radio" name="rd_company_letter_head_dup" id ="rd_company_letter_head_dup" value="Recived" <?php if($row['company_letter_head_dup'] == 'Recived') { ?> checked="checked" <?php } ?>/>Recived<input type="radio" name="rd_company_letter_head_dup" id ="rd_company_letter_head_dup" value="Not Recived" <?php if($row['passport_size_photo'] == 'Not Recived') { ?> checked="checked" <?php } ?>/>Not Recived</td></tr>

<tr><td><label><b>Passport size three colour Photographs of Signatory</b></label></td><td><input type="radio" name="rd_passport_size_photo" id ="rd_passport_size_photo" value="Recived" <?php if($row['company_letter_head_dup'] == 'Recived') { ?> checked="checked" <?php } ?>/>Recived<input type="radio" name="rd_passport_size_photo" id ="rd_passport_size_photo" value="Not Recived" <?php if($row['passport_size_photo'] == 'Not Recived') { ?> checked="checked" <?php } ?>/>Not Recived</td><tr>


<tr><td><label><b>If Partnership Firm: Partnership Deed</b></label></td><td colspan="5"><input type="text" name="txt_partnership_firm" id="txt_partnership_firm" size="50" value="<?php echo $row['partnership_deed']; ?>" /></td></tr>

<tr><td><label><b>If private limited company: Memorandum and articles of association</b></label></td><td colspan="5"><input type="text" name="txt_private_limited" id="txt_private_limited" size="50" value="<?php echo $row['memorandum_of_association']; ?>" /></td></tr>

<tr style="display:none"><td><label><b>Profession Tax Number of Proprietor/Partners/Directors and Company</b></label></td><td colspan="5"><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50" value="<?php echo $row['profession_tax_no']; ?>" /></td></tr>

<tr style="display:none;"><td><label><b>Prepared By</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]'>$r1[emp_name]</option>";
}
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row11 = mysql_fetch_array($result1)) 
{
if($row11['emp_no'] != $row['prepared_by'])
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}
}

?>
</select>
</td></tr>


<tr style="display:none;"><td><label><b>Work Done By</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}
$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['work_done_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}

?>
</select>
</td></tr>

<tr style="display:none;"><td><label><b>Approved By</b></label></td><td colspan="5">
<select name="txt_approved_by" id="txt_approved_by">
<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}
$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['approved_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}

?>
</select>
</td></tr>

<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_import_export_code_registration" id="btn_update_import_export_code_registration" value="Update" onclick="update_import_export_code_registration();"  />
<?php
complete_forms('import_export_code_registration','str_no',$_POST['cmb_str_no'], 'Update');
}
else
//if($row['form_status']=='Complete')
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>
<table width="750" border="1">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('import_export_code_registration','str_no',$_POST['cmb_str_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_pan_register_print" id="btn_update_pan_register_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('import_export_code_registration','str_no','Form',$_POST['cmb_str_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('import_export_code_registration','str_no',$_POST['cmb_str_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('import_export_code_registration','str_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'IMPORT AND EXPORT CODE REG','update_import_export_code_registration.php',$_POST,'cmb_str_no',$code, 'Update');
?>
</center></td></tr>

</table>
<?php
}
?>
</form>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_business",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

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
