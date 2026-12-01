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
    <title>Service Tax Registration</title>
<script type="text/javascript">

function displayothertext()
{
 if(document.update_service_tax_reg.chk_other.checked == true)
 {
	 document.getElementById("txt_other").disabled = false;
 }
 if(document.update_service_tax_reg.chk_other.checked == false)
 {
	 document.getElementById("txt_other").disabled = true;
 }
}


function displayothertext1()
{
 if(document.update_service_tax_reg.chk_other_or_not.checked == true)
 {
	 document.getElementById("txt_other1").disabled = false;
 }
 if(document.update_service_tax_reg.chk_other_or_not.checked == false)
 {
	 document.getElementById("txt_other1").disabled = true;
 }
}


function showpartnershipbox()
{
  for (var i=0; i < document.update_service_tax_reg.rdb_constitution.length; i++)
  		 {
   			if (document.update_service_tax_reg.rdb_constitution[i].checked)
     		 {
       			 var constitution = document.update_service_tax_reg.rdb_constitution[i].value;
     		 }
   		}
		
		if(constitution == 'partnership')
		{
		  document.getElementById("txt_partnership_firm").disabled= false;
		  document.getElementById("pan_of_proprietor").disabled= true;
		  document.getElementById("chk_partnership").disabled= false;
		  document.getElementById("chk_private_limited").disabled= true;
		  document.getElementById("chk_directors").disabled= true;
		}
		else
		{
		  document.getElementById("txt_partnership_firm").disabled= true;
		}
		
		if(constitution == 'proprietory')
		{
		  document.getElementById("pan_of_proprietor").disabled= false;
		  document.getElementById("chk_partnership").disabled= true;
		  document.getElementById("chk_private_limited").disabled= true;
		  document.getElementById("chk_directors").disabled= true;
		}
		
		
		if(constitution == 'pvt_ltd')
		{
		  document.getElementById("txt_private_limited").disabled= false;
		  document.getElementById("pan_of_proprietor").disabled= true;
		  document.getElementById("chk_partnership").disabled= true;
		  document.getElementById("chk_private_limited").disabled= false;
		  document.getElementById("chk_directors").disabled= false;
		}
		else
		{
		 document.getElementById("txt_private_limited").disabled= true;
		}
}

function showamount()
{
 for(var i=0;i<document.update_service_tax_reg.rdb_amount_received.length;i++)
 {
   if(document.update_service_tax_reg.rdb_amount_received[i].checked)
   {
     var amount_received=document.update_service_tax_reg.rdb_amount_received[i].value;
   }
 }
  
  if(amount_received=='yes')
  {
  document.getElementById("txt_amount").disabled=false;
  }
  else
  {
      document.getElementById("txt_amount").disabled=true;
	  document.getElementById("txt_amount").value='';

  }
}


function showbankdetails()
{
  for (var i=0; i < document.update_service_tax_reg.rdb_estimated_charges_by.length; i++)
  		 {
   			if (document.update_service_tax_reg.rdb_estimated_charges_by[i].checked)
     		 {
       			 var charges_by = document.update_service_tax_reg.rdb_estimated_charges_by[i].value;
     		 }
   		}
		
		if(charges_by == 'cheque')
		{
		  document.getElementById("txt_bank_name").disabled=false;
		  document.getElementById("txt_bank_branch").disabled=false;
		  document.getElementById("txt_cheque_no").disabled=false;
		  document.getElementById("txt_cheque_date").disabled=false;
		  document.getElementById("f_btn").disabled=false;		  
		}
		else
		{
		   document.getElementById("txt_bank_name").disabled=true;
		  document.getElementById("txt_bank_branch").disabled=true;
		  document.getElementById("txt_cheque_no").disabled=true;
		  document.getElementById("txt_cheque_date").disabled=true;	
		   document.getElementById("f_btn").disabled=true;
		}
}

</script>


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
								<form action="../reports/update_service_tax_reg.php" name="update_service_tax_reg"  method="post"  enctype="multipart/form-data" target="_blank" >
								<input type="text" name="txt_str_no_for_report" id="txt_str_no_for_report" value="<?php echo $_POST['cmb_str_no']; ?>" style="display:none" />
<table class="table" width="750" align="center">
<?php
$count = 0;
$sql=mysql_query("SELECT * from service_tax_registration where str_no='$_POST[cmb_str_no]'");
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
<tr><td colspan="6"><center> <h2 class="art-postheader">SERVICE TAX REGISTRATION</h2></center></td></tr>
<input type="text" name="cmb_str_no" id="cmb_str_no" value="<?php echo $code; ?>" style="display:none" />
<tr><td colspan="6">&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;<label><b>STR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_str_no" id="txt_str_no" size="10" disabled="disabled" value="<?php echo $row['str_no'];  ?>" /><input type="text" name="txt_str_no" id="txt_str_no" size="10" value="<?php echo $row['str_no']; ?>" style="display:none;"/><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" value="<?php echo $row['nwr_no']; ?>" style="display:none" /> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" value="<?php echo $row['vn_no']; ?>" style="display:none" />&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
	<?php
	/*echo "<option value='$row[token_no]' selected='selected'> $row[token_no] </option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	*/
	?>
	<?php
	
	if ($_POST['txt_origin'] == 'client_token')
    { echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";}
	else if ($_POST['txt_origin'] == 'direct_update_forms')
	{
	echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	/*while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	}
	else
	{echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";}
	?>
	</select>
</td>
</tr>
<tr><td> <b>Previous Token And Date</b></td><td colspan="3">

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
</table></td></tr>
<tr><td width="300"><label><b>Name of the Firm<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_firm" id="txt_name_of_firm" size="50" value="<?php echo $row['name_of_firm']; ?>" />
</td></tr>
<tr><td><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  disabled="disabled"/></td></tr>

<tr><td ><b>If Registration is late then Penalty of Rs.</b></td><td colspan="5"><input type="text" name="txt_penalty" id="txt_penalty" size="50" value="<?php echo $row['penalty_rs']; ?>"  /></td></tr>



<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td colspan="5"><b><input type="radio" name="rdb_constitution" id="rdb_constitution" value="Proprietary" <?php if($row['constitution'] == 'Proprietary') { ?> checked="checked" <?php } ?>  onchange="showpartnershipbox()" />Proprietary &nbsp; &nbsp; &nbsp;<input type="radio" name="rdb_constitution" id="rdb_constitution" value="partnership" <?php if($row['constitution'] == 'partnership') { ?> checked="checked" <?php } ?> onchange="showpartnershipbox()" />Partnership&nbsp;&nbsp;&nbsp;<input type="radio" name="rdb_constitution" id="rdb_constitution" value="pvt_ltd" <?php if($row['constitution'] == 'pvt_ltd') { ?> checked="checked" <?php } ?> onchange="showpartnershipbox()" />Private Limited
</b></td>
</tr>
<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value = "<?php echo $row['pan_no']; ?>" /></td></tr>
<tr><td><label><b>Name of the Authorized Signatory<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_signatory" id="txt_name_of_signatory" size="50" value="<?php echo $row['name_of_authorised_signatory']; ?>" /></td>
</tr>

<tr><td><label><b>Address of Business Place<font color="#FF0000">*</font></b></label></td><td  colspan="5"><input type="text"  name="txt_add_of_place" id="txt_add_of_place" size="50" value="<?php echo $row['address_of_business_place']; ?>" /></td>
</tr>
<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Business Address</font></center></b></label></td></tr>

<tr><td><label><b>IF Owned</b></label></td><td colspan="6">
<input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes" <?php if($row['business_proof_if_owned_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_owned" id="municipal_tax_receipt_owned" value="yes" <?php if($row['business_proof_if_owned_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />
<input type="checkbox" name="passport_owned" id="passport_owned" value="yes" <?php if($row['business_proof_if_owned_passport'] == 'yes') { ?> checked="checked" <?php } ?> />Passport<br />
<input type="checkbox" name="drive_license_owned" id="drive_license_owned" value="yes" <?php if($row['business_proof_if_owned_drive_licence'] == 'yes') { ?> checked="checked" <?php } ?> />Drive License</td></tr>

<tr><td><label><b>IF Rented</b></label></td><td colspan="6">
<input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes" <?php if($row['business_proof_if_rented_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_rented" id="municipal_tax_receipt_rented" value="yes" <?php if($row['business_proof_if_rented_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />
<input type="checkbox" name="chk_rent_agreement" id="chk_rent_agreement" value="yes" <?php if($row['business_proof_if_rented_rent_agreement'] == 'yes') { ?> checked="checked" <?php } ?> /> Rent Agreement <br />
<input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes" <?php if($row['business_proof_if_rented_no_objection_certificate'] == 'yes') { ?> checked="checked" <?php } ?> />Notarized Owners No Objection Certificate<br />
<input type="checkbox" name="chk_other" id="chk_other" onchange="displayothertext()" value="yes" <?php if($row['business_proof_if_rented_other'] == 'yes') { ?> checked="checked" <?php } ?> />Other
<input type="text" name="txt_other" id="txt_other" <?php if($row['business_proof_if_rented_other'] == '') { ?> disabled="disabled" <?php } ?> value="<?php echo $row['business_proof_if_rented_other_desc']; ?>" />

</td></tr>


<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Residential Address of Proprietor/All Partner/All Directors:</font></center></b></label></td></tr>

<tr><td><label><b>IF Owned</b></label></td><td colspan="6">
<input type="checkbox" name="electricity_bill_address_owned" id="electricity_bill_address_owned" value="yes" <?php if($row['address_proof_if_owned_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_address_owned" id="municipal_tax_receipt_address_owned" value="yes" <?php if($row['address_proof_if_owned_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />
<input type="checkbox" name="passport_address_owned" id="passport_address_owned" value="yes" <?php if($row['address_proof_if_owned_passport'] == 'yes') { ?> checked="checked" <?php } ?> />Passport<br />
<input type="checkbox" name="drive_license_address_owned" id="drive_license_address_owned" value="yes" <?php if($row['address_proof_if_owned_drive_licence'] == 'yes') { ?> checked="checked" <?php } ?> />Drive License<br />
<input type="checkbox" name="election_card_address_owned" id="election_card_address_owned" value="yes" <?php if($row['address_proof_if_owned_election_card'] == 'yes') { ?> checked="checked" <?php } ?> />Election Card</td></tr>

<tr><td><label><b>IF Rented</b></label></td><td colspan="6">
<input type="checkbox" name="electricity_bill_address_rented" id="electricity_bill_address_rented" value="yes" <?php if($row['address_rented_if_owned_electricity_bill'] == 'yes') { ?> checked="checked" <?php } ?> />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_address_rented" id="municipal_tax_receipt_address_rented" value="yes" <?php if($row['address_rented_if_owned_muncipal_tax_receipt'] == 'yes') { ?> checked="checked" <?php } ?> />Municipal Tax Receipt<br />
<input type="checkbox" name="chk_rent_agreement1" id="chk_rent_agreement1" value="yes" <?php if($row['address_rented_if_owned_no_objection_certificate'] == 'yes') { ?> checked="checked" <?php } ?>  /> Rent Agreement <br />
<input type="checkbox" name="objection_certificate_address_rented" id="objection_certificate_address_rented" value="yes" <?php if($row['address_rented_if_owned_no_objection_certificate'] == 'yes') { ?> checked="checked" <?php } ?> />Notarized Owners No Objection Certificate<br />
<input type="checkbox" name="chk_other_or_not" id="chk_other_or_not" onchange="displayothertext1()" value="yes" <?php if($row['address_rented_if_owned_other'] == 'yes') { ?> checked="checked" <?php } ?> />Other
<input type="text" name="txt_other1" id="txt_other1" <?php if($row['address_rented_if_owned_other'] == '') { ?> disabled="disabled" <?php } ?> value="<?php echo $row['address_rented_if_owned_other_desc']; ?>" />
</td></tr>

<tr><td><label><b>Date Of Commencement of Business</b></label></td><td colspan="5"><input type="text" name="txt_date_of_business" id="txt_date_of_business" value="<?php echo dateconvert($row['date_of_commencement_of_business']); ?>" disabled="disabled"/><button id="f_btn1">...</button></td>
</tr>
<tr><td><label><b>Estimated Charges(Including Out of pocket express and Govt. Fees)</b></label></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="30" value="<?php echo $row['estimated_charges']; ?>"  />
<table width="100%">
<tr><td><b>Amount Received</b></td>
<td><input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="yes" <?php if($row['amount_received'] == 'yes') { ?> checked="checked" <?php } ?> onchange="showamount()" />YES
<input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="no" <?php if($row['amount_received'] == 'no') { ?> checked="checked" <?php } ?> onchange="showamount()" />NO</td>
</tr>
<tr><td>Amount</td><td><input type="text" name="txt_amount" id="txt_amount" value="<?php echo $row['amount']; ?>"   <?php if($row['amount_received'] != 'yes') { ?> disabled="disabled" <?php } ?> /></td>
</tr>
<tr><td colspan="2"><b><input type="radio" name="rdb_estimated_charges_by" id="rdb_estimated_charges_by" value="cash" <?php if($row['amount_by'] == 'cash') { ?> checked="checked" <?php } ?> onchange="showbankdetails()" />By Cash
<input type="radio" name="rdb_estimated_charges_by" id="rdb_estimated_charges_by" value="cheque" <?php if($row['amount_by'] == 'cheque') { ?> checked="checked" <?php } ?> onchange="showbankdetails()" />By Cheque</b></td></tr>
<td>Name of Bank</td><td><input type="text" name="txt_bank_name" id="txt_bank_name" value="<?php echo $row['bank']; ?>" <?php if($row['amount_by'] == 'cash') { ?> disabled="disabled" <?php } ?> /></td>
<tr><td>Branch</td><td><input type="text" name="txt_bank_branch" id="txt_bank_branch" value="<?php echo $row['bank_branch']; ?>" <?php if($row['amount_by'] == 'cash') { ?> disabled="disabled" <?php } ?> /></td></tr>
<tr><td>Cheque Number</td><td><input type="text" name="txt_cheque_no" id="txt_cheque_no" value="<?php echo $row['cheque_no']; ?>" <?php if($row['amount_by'] == 'cash') { ?> disabled="disabled" <?php } ?> />
<?php
if($row['cheque_date'] == '0000-00-00')
{
  $row['cheque_date'] = '';
}
else
{
 $row['cheque_date'] = dateconvert($row['cheque_date']);
}
?></td></tr>
<tr><td>Cheque Date</td><td><input type="text" name="txt_cheque_date" id="txt_cheque_date"  value="<?php echo $row['cheque_date']; ?>" <?php if($row['amount_by'] == 'cash') { ?> disabled="disabled" <?php } ?> /><button id="f_btn" <?php if($row['amount_by'] == 'cash') { ?> disabled="disabled" <?php } ?>>...</button></td></tr>
</table>

<tr><td><b>Detail Documents</b></td><td colspan="5">
<input type="checkbox" name="shop_act_license" id="shop_act_license" value="yes" <?php if($row['shop_act_licence'] == 'yes') { ?> checked="checked" <?php } ?> /><label>Shop Act License</label><br />
<input type="checkbox" name="grampanchayat_objection_certificate" id="grampanchayat_objection_certificate" value="yes" <?php if($row['grampanchayat_no_objection_certificate'] == 'yes') { ?> checked="checked" <?php } ?> />Grampanchayat No Objection Certificate<br />
<input type="checkbox" name="pan_of_proprietor" id="pan_of_proprietor" value="yes" <?php if($row['pan_of_proprietor'] == 'yes') { ?> checked="checked" <?php } ?> /><label>Pan Of Proprietor</label><br />
<input type="checkbox" name="chk_partnership" id="chk_partnership" value="yes" <?php if($row['partnership'] == 'yes') { ?> checked="checked" <?php } ?> />Partnership<br />
<input type="checkbox" name="chk_private_limited" id="chk_private_limited" value="yes" <?php if($row['pvt_ltd_company'] == 'yes') { ?> checked="checked" <?php } ?> />Private Limited Company & Partners<br />
<input type="checkbox" name="chk_directors" id="chk_directors" value="yes" <?php if($row['director'] == 'yes') { ?> checked="checked" <?php } ?> />Directors</td></tr>

<tr><td><label><b>Nature of Service Provided</b></label></td><td colspan="5"><input type="text" name="txt_nature_provided" id="txt_nature_provided" size="30" value="<?php echo $row['nature_of_service']; ?>" /></td>
</tr>
<tr><td><label><b>Is there any additional place of Business or Branch</b></label></td><td colspan="5">
<textarea name="txt_business_branch" id="txt_business_branch" cols="50" rows="2"><?php echo $row['branch_of_business']; ?></textarea>

</td></tr>


<tr><td colspan="8" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Cancelled Cheque of Current Account</font></center></b></label></td></tr>
<tr><td><label><b>Name of Bank</b></label></td><td colspan="5"><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="30" value="<?php echo $row['name_of_bank']; ?>"  /></td></tr>
<tr><td><label><b>Branch</b></label></td><td colspan="5"><input type="text" name="txt_branch" id="txt_branch" size="30" value="<?php echo $row['branch_of_bank']; ?>"  /></td></tr>
<tr><td><label><b>Account Number</b></label></td><td colspan="5"><input type="text" name="txt_acc_no" id="txt_acc_no" size="30" value="<?php echo $row['account_no']; ?>" /></td></tr>
<tr><td><label><b>Micr Code</b></label></td><td colspan="5"><input type="text" name="txt_micr_code" id="txt_micr_code" size="30" value="<?php echo $row['micr_code']; ?>" /></td></tr>

<tr><td><label><b>If Partnership Firm: Partnership Deed</b></label></td><td colspan="5"><input type="text" name="txt_partnership_firm" id="txt_partnership_firm" size="50" value="<?php echo $row['partnership_deed']; ?>" <?php if($row['constitution'] != 'partnership') { ?> disabled="disabled" <?php } ?> /></td></tr>

<tr><td><label><b>If private limited company: Memorandum and articles of association</b></label></td><td colspan="5"><input type="text" name="txt_private_limited" id="txt_private_limited" size="50" value="<?php echo $row['memorandum_of_association']; ?>" /></td></tr>

<tr><td><label><b>Profession Tax Number of Proprietor/Partners/Directors and Company</b></label></td><td colspan="5"><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50" value="<?php echo $row['profession_tax_no']; ?>" /></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
/*$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]'>$r1[emp_name]</option>";
}
$sq41 = "select * from emp where status<>'disabled'";
$result1 = mysql_query($sq41);
while($row11 = mysql_fetch_array($result1)) 
{
if($row11['emp_no'] != $row['prepared_by'])
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}
}*/

?>
</select>
</td></tr>


<tr style="display:none"><td><label><b>Work Done By</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
/*$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}
$sq4= "select * from emp where status<>'disabled'";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['work_done_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}*/

?>
</select>
</td></tr>

<tr style="display:none"><td colspan="7"><br /><input type="checkbox" name="chk_approved_by_client" id="chk_approved_by_client" value="yes" <?php if($row['approved_by_client'] == 'yes')  { ?> checked="checked" <?php } ?> /><b>Approved By Client<br /></b></td></tr>

<tr style="display:none"><td><b>Sanctioned By: </b></td>
<td colspan="5"><select name="cmb_sanctioned_by" id="cmb_sanctioned_by">

<?php
/*<!--$s3 = mysql_query("select * from emp where emp_no='$row[sanctioned_by]'");
while($rs3 = mysql_fetch_assoc($s3))
{
  echo "<option value='$row[sanctioned_by]' selected='selected'>$rs3[emp_name]</option>";
}
$s1 = mysql_query("select * from login where role='Manager'");
while($rs1 = mysql_fetch_assoc($s1))
{
  $s2 = mysql_query("select * from emp where emp_no='$rs1[emp_no]'");
  while($rs2 = mysql_fetch_assoc($s2))
  {
   if($rs2['emp_no'] != $row['sanctioned_by'])
    echo "<option value='$rs2[emp_no]'>$rs2[emp_name]</option>";
  }
}
-->*/

?>
</select></td></tr>






<tr><td id="bt_save" colspan="6">
<center>
<?php

include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_service_tax_reg" id="btn_update_service_tax_reg" value="Update" onclick="updateservicetaxregister();"/>
<?php
complete_forms('service_tax_registration','str_no',$_POST['cmb_str_no'], 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>
<table  width="750">
<tr><td colspan="6" id="bt_create_task" style="display:none" ><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
complete_forms('service_tax_registration','str_no',$_POST['cmb_str_no'], 'Update');
?>
</center>
</td></tr>
<tr><td colspan="6"><center><div id="error"></div></center></td></tr>
<tr><td colspan="6"><center><input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /></center></td></tr>
<tr><td colspan="6">
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('service_tax_registration','str_no','Form',$_POST['cmb_str_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td colspan="6">
<?php
if(	$row['form_status'] == 'Complete' )
{

include("../../view/generic_approve_authorize.php");
generic_approve_authorize('service_tax_registration','str_no',$_POST['cmb_str_no']);

}
?>
</td></tr>
</table>
<table width="750">
<tr><td colspan="6">
<?php
include("generic_remarks.php"); 
generic_remarks('service_tax_registration','str_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'SERVICE TAX REGISTRATION','update_service_tax_reg.php',$_POST,'cmb_str_no',$code, 'Update');
?>
</center></td></tr>

</table>

<?php
}
?>


<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>
</form>
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_business",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_cheque_date",
        trigger    : "f_btn",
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
