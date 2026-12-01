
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
	
	function display_text(id)
{

if(id=='rd_are_there_any_extra_ordinary_acti')
{
for (var i=0; i < document.frm_update_vat_assessment.rd_are_there_any_extra_ordinary_acti.length; i++)
{
 if(document.frm_update_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].checked)
 {
    str1 = document.frm_update_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].value;
	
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
for (var i=0; i < document.frm_update_vat_assessment.rd_is_there_any_asset_sales.length; i++)
{
 if(document.frm_update_vat_assessment.rd_is_there_any_asset_sales[i].checked)
 {
    str1 = document.frm_update_vat_assessment.rd_is_there_any_asset_sales[i].value;
	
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
    <title>Update VAT Assessment</title>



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



<form name="frm_update_vat_assessment" action="../reports/update_vat_assessment.php" target="_blank" method="post" id="frm_update_vat_assessment">
<input type="text" name="cmb_va_no" id="cmb_va_no" value="<?php echo $_POST['cmb_va_no']?>" style="display:none" />
<?php
$sql = mysql_query("select * from vat_assessment where va_no='$_POST[cmb_va_no]'");
while($row = mysql_fetch_assoc($sql))
{

$code = $row['va_no'];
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
<tr><td colspan="4"><h2><center> VAT ASSESSMENT</center></h2></td></tr>

<input type="text" name="txt_va_no_for_report" id="txt_va_no_for_report" size="10" value="<?php echo $row['va_no']; ?>" style="display:none"/>
<tr><td colspan="2" align="center"><label><b>VA No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_va_no" id="txt_va_no" size="10" disabled="disabled" value="<?php echo $row['va_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
   
<!--    <option value="<?php /*echo $row['token_no'];*/ ?>" selected="selected"><?php /*echo $row['token_no'];*/ ?></option>
-->	<?php
	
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
<tr><td> <b>Previous Token And Date</b></td><td>

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[va_no]'");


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
<tr><td><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['name_of_the_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_number']; ?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['rd_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td width="350"><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" value="<?php echo $row['name_of_authorized_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value="<?php echo $row['cust_code']; ?>"  /></td></tr>

<tr><td width="350"><b>Period</b></td><td><!--F.Y--> <input type="text" name="txt_period1" id="txt_period1" size="10" value="<?php echo dateconvert($row['period1']); ?>" disabled="disabled"/><button id="f_btn2">...</button><b>To</b><input type="text" name="txt_period2" id="txt_period2" size="10" value="<?php echo dateconvert($row['period2']); ?>" disabled="disabled"/><button id="f_btn3">...</button> </td></tr>

<tr style="display:none"><td><label><b>Prepare Statement Of Sales: <br />NET,VAT,CST,OTHER CHARGES,GROSS MONTH WISE AND YEARLY </b></label></td><td><input type="radio" name="rd_prepare_statement_sales" id ="rd_prepare_statement_sales" value="recived" <?php if($row['prepare_statement_sales']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_prepare_statement_sales" id ="rd_prepare_statement_sales" value="not recived" <?php if($row['prepare_statement_sales']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr style="display:none"><td><label><b>Prepare Statement Of Purchases: <br />NET,VAT,CST,OTHER CHARGES,GROSS MONTH WISE AND YEARLY </b></label></td><td><input type="radio" name="rd_prepare_statement_purchases" id ="rd_prepare_statement_purchases" value="recived" <?php if($row['prepare_statement_purchases']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_prepare_statement_purchases" id ="rd_prepare_statement_purchases" value="not recived" <?php if($row['prepare_statement_purchases']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Compute VAT & CST </b></label></td><td><input type="radio" name="rd_compute_vat_cst" id ="rd_compute_vat_cst" value="Payable"  <?php if($row['compute_vat_cst']=='Payable')  
{ ?> checked="checked" <?php } ?>/><b>Payable</b><input type="radio" name="rd_compute_vat_cst" id ="rd_compute_vat_cst" value="Refundable"  <?php if($row['compute_vat_cst']=='Refundable')  
{ ?> checked="checked" <?php } ?>/><b>Refundable</b><br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label><b>Amount </b></label><input type="txt_compute_vat_cst_amount" id="txt_compute_vat_cst_amount" size="25" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['compute_vat_cst_amount']; ?>" /></td></tr>

<tr style="display:none"><td><label><b>Arrange Sales And Purchases Bill Date Wise</b></label></td><td><input type="radio" name="rd_arrange_sales_purchases_bill_datewise" id ="rd_arrange_sales_purchases_bill_datewise" value="yes" <?php if($row['rd_arrange_sales_purchases_bill_datewise']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_arrange_sales_purchases_bill_datewise" id ="rd_arrange_sales_purchases_bill_datewise" value="no" <?php if($row['rd_arrange_sales_purchases_bill_datewise']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr style="display:none"><td><label><b>Arrange Sales And OMS Purchases Bill Date Wise</b></label></td><td><input type="radio" name="txt_put_flag_tag_oms_purchases_sales" id ="txt_put_flag_tag_oms_purchases_sales" value="Yes" <?php if($row['put_flag_tag_oms_purchases_sales']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>Yes</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="txt_put_flag_tag_oms_purchases_sales" id ="txt_put_flag_tag_oms_purchases_sales" value="No" <?php if($row['put_flag_tag_oms_purchases_sales']=='No')  
{ ?> checked="checked" <?php } ?>  /><b>No</b></td></tr>


<tr><td><label><b>Put Flag Or Tags On Asset Purchases And Sales</b></label></td><td><input type="text" name="txt_put_flag_tag_asset_purchases_sales" id ="txt_put_flag_tag_asset_purchases_sales" size="50" value="<?php echo $row['put_flag_tag_asset_purchases_sales']; ?>" onkeyup="validatetxtbox(this.id);" maxlength ="50"></td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>Are There Any Extra Ordinary Activities <br />Other Than Regular Business Activity</b></label></td><td><input type="radio" name="rd_are_there_any_extra_ordinary_acti" id ="rd_are_there_any_extra_ordinary_acti" value="yes" onclick="display_text(this.id)" <?php if($row['rd_are_there_any_extra_ordinary_acti']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_are_there_any_extra_ordinary_acti" id ="rd_are_there_any_extra_ordinary_acti" value="no" onclick="display_text(this.id)" <?php if($row['rd_are_there_any_extra_ordinary_acti']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_are_there_any_extra_ordinary_acti_text" id="txt_are_there_any_extra_ordinary_acti_text" size="20" disabled="disabled" value="<?php echo $row['are_there_any_extra_ordinary_acti_text']; ?>" /></td></tr>



<tr><td><label><b>Is There Any Asset Sales, Whether VAT Is Paid On It</b></label></td><td><input type="radio" name="rd_is_there_any_asset_sales" id ="rd_is_there_any_asset_sales" value="yes" onclick="display_text(this.id)" <?php if($row['rd_is_there_any_asset_sales']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_is_there_any_asset_sales" id ="rd_is_there_any_asset_sales" value="no" onclick="display_text(this.id)" <?php if($row['rd_is_there_any_asset_sales']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_is_there_any_asset_sales_text" id="txt_is_there_any_asset_sales_text" size="20" disabled="disabled" value="<?php echo $row['is_there_any_asset_sales_text']; ?>"/></td></tr>

<tr><td><label><b>Whether Any Deposit Of Rs. 25000/- <br />Was Paid While Taking Registration</b></label></td><td><input type="radio" name="rd_whether_any_deposit" id ="rd_whether_any_deposit" value="yes" <?php if($row['rd_whether_any_deposit']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_whether_any_deposit" id ="rd_whether_any_deposit" value="no" <?php if($row['rd_whether_any_deposit']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><b>Challan of Rs. 25000</b></td><td><input type="radio" name="rdb_challan_of_rs_2500" id="rdb_challan_of_rs_2500" value="Recived" <?php if($row['challan_of_rs_2500']=='Recived')  
{ ?> checked="checked" <?php } ?> /><b>Received</b><input type="radio" name="rdb_challan_of_rs_2500" id="rdb_challan_of_rs_2500" value="Not Recived" <?php if($row['challan_of_rs_2500']=='Not Recived')  
{ ?> checked="checked" <?php } ?> /><b>Not Received</b></td></tr>


<tr><td><label><b>Letter of Authority In Form 709</b></label></td><td><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="recived" <?php if($row['rd_letter_authority_form709']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="not recived" <?php if($row['rd_letter_authority_form709']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Profession Tax Paid Challan </b></label></td><td><input type="radio" name="rd_profession_tax_paid_challan" id ="rd_profession_tax_paid_challan" value="recived" <?php if($row['rd_profession_tax_paid_challan']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_profession_tax_paid_challan" id ="rd_profession_tax_paid_challan" value="not recived" <?php if($row['rd_profession_tax_paid_challan']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Copy Of Balance Sheet & Profit & Loss Account</b></label></td><td><input type="radio" name="rd_copy_balace_sheet" id ="rd_copy_balace_sheet" value="recived" <?php if($row['rd_copy_balace_sheet']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_balace_sheet" id ="rd_copy_balace_sheet" value="not recived" <?php if($row['rd_copy_balace_sheet']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>




<tr><td><label><b>C Form</b></label></td><td><input type="radio" name="rd_c_form" id ="rd_c_form" value="Recived" <?php if($row['c_form']=='Recived')  
{ ?> checked="checked" <?php } ?> /><b>Received</b><input type="radio" name="rd_c_form" id ="rd_c_form" value="Not Recived" <?php if($row['c_form']=='Not Recived')  
{ ?> checked="checked" <?php } ?> /><b>Not Received</b><input type="radio" name="rd_c_form" id ="rd_c_form" value="NA" <?php if($row['c_form']=='NA')  
{ ?> checked="checked" <?php } ?> /><b>NA</b></td></tr>

<tr><td><label><b>Form H</b></label></td><td><input type="radio" name="rd_h_form" id ="rd_h_form" value="Recived" <?php if($row['h_form']=='Recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_h_form" id ="rd_h_form" value="Not Recived" <?php if($row['h_form']=='Not Recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b><input type="radio" name="rd_h_form" id ="rd_h_form" value="NA" <?php if($row['h_form']=='NA')  
{ ?> checked="checked" <?php } ?>/><b>NA</b></td></tr>

<tr><td><label><b>Export Sales Bills</b></label></td><td><input type="radio" name="rd_export_sales_bils" id ="rd_export_sales_bils" value="Recived" <?php if($row['export_sales_bils']=='Recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_export_sales_bils" id ="rd_export_sales_bils" value="Not Recived" <?php if($row['export_sales_bils']=='Not Recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b><input type="radio" name="rd_export_sales_bils" id ="rd_export_sales_bils" value="NA" <?php if($row['export_sales_bils']=='NA')  
{ ?> checked="checked" <?php } ?>/><b>NA</b></td></tr>

<tr><td><label><b>Is Vat Audit Applicable</b></label></td><td><input type="radio" name="rd_vat_applicable" id ="rd_vat_applicable" value="Yes" <?php if($row['vat_applicable']=='Yes')  
{ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_vat_applicable" id ="rd_vat_applicable"  value="No" onclick="display_text(this.id)" <?php if($row['vat_applicable']=='No')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>
<!--</table>
<table width="750" id="audit_applicable">-->
<tr><td width="350"><label><b>Vat Audit Report Submitted Ack Duly Stamped and Signed by Respective STO</b></label></td><td width="360"><input type="radio" name="rd_vat_audit_report_submidtted" id ="rd_vat_audit_report_submidtted" value="Received" <?php if($row['vat_audit_report_submidtted']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_vat_audit_report_submidtted" id ="rd_vat_audit_report_submidtted" value="Not Received" <?php if($row['vat_audit_report_submidtted']=='Not Received')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Signed Vat Audit Report</b></label></td><td><input type="radio" name="rd_signed_vat_audit_report" id ="rd_signed_vat_audit_report" value="Received" <?php if($row['signed_vat_audit_report']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_signed_vat_audit_report" id ="rd_signed_vat_audit_report" value="Not Received" <?php if($row['signed_vat_audit_report']=='Not Received')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>


<tr><td width="350"><label><b>Is VAT / CST / Both Returns to be Revised</b></label></td><td><input type="radio" name="rd_vat_cst_returns_revised" id ="rd_vat_cst_returns_revised" value="Yes" <?php if($row['vat_cst_returns_revised']=='Yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_vat_cst_returns_revised" id ="rd_vat_cst_returns_revised" value="No" <?php if($row['vat_cst_returns_revised']=='No')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>



<tr><td><label><b>Is J1 / J2 / Both to be Revised</b></label></td><td><input type="radio" name="rd_j1_j2_returns_revised" id ="rd_j1_j2_returns_revised" value="Yes" <?php if($row['j1_j2_returns_revised']=='Yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_j1_j2_returns_revised" id ="rd_j1_j2_returns_revised" value="No" <?php if($row['j1_j2_returns_revised']=='No')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>VAT Challans Including TDS Certificates</b></label></td><td><input type="radio" name="rd_vat_challans_include_tds_certificates" id ="rd_vat_challans_include_tds_certificates" value="Received" <?php if($row['vat_challans_include_tds_certificates']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_vat_challans_include_tds_certificates" id ="rd_vat_challans_include_tds_certificates" value="Not Received" <?php if($row['vat_challans_include_tds_certificates']=='Not Received')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b><input type="radio" name="rd_vat_challans_include_tds_certificates" id ="rd_vat_challans_include_tds_certificates" value="NA" <?php if($row['vat_challans_include_tds_certificates']=='NA')  
{ ?> checked="checked" <?php } ?>/><b>NA</b></td></tr>


<tr><td><label><b>Purchase Orders</b></label></td><td><input type="radio" name="rd_purchase_order" id ="rd_purchase_order" value="Received" <?php if($row['purchase_order']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_purchase_order" id ="rd_purchase_order" value="Not Received"/><b>Not Received</b><input type="radio" name="rd_purchase_order" id ="rd_purchase_order" value="NA" <?php if($row['purchase_order']=='NA')  
{ ?> checked="checked" <?php } ?>/><b>NA</b></td></tr>


<tr><td><label><b>Cancelled Cheque</b></label></td><td><input type="radio" name="rd_cancelled_cheque" id ="rd_cancelled_cheque" value="Received" <?php if($row['cancelled_cheque']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_cancelled_cheque" id ="rd_cancelled_cheque" value="Not Received" <?php if($row['cancelled_cheque']=='Not Received')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b><input type="radio" name="rd_cancelled_cheque" id ="rd_cancelled_cheque" value="NA" <?php if($row['cancelled_cheque']=='NA')  
{ ?> checked="checked" <?php } ?>/><b>NA</b></td></tr>


<tr><td><label><b>Suppliers Ledger Account Duly Signed & Stamped by Supplier</b></label></td><td><input type="radio" name="rd_suppliers_ledger_account" id ="rd_suppliers_ledger_account" value="Received" <?php if($row['suppliers_ledger_account']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_suppliers_ledger_account" id ="rd_suppliers_ledger_account" value="Not Received" <?php if($row['suppliers_ledger_account']=='Not Received')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b><input type="radio" name="rd_suppliers_ledger_account" id ="rd_suppliers_ledger_account" value="NA" <?php if($row['suppliers_ledger_account']=='NA')  
{ ?> checked="checked" <?php } ?>/><b>NA</b></td></tr>

<tr><td><label><b>Is Payment Pending from Client</b></label></td><td><input type="radio" name="rd_payment_pending_from_client" id ="rd_payment_pending_from_client" value="Yes" <?php if($row['payment_pending_from_client']=='Yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_payment_pending_from_client" id ="rd_payment_pending_from_client" value="No" <?php if($row['payment_pending_from_client']=='No')  
{ ?> checked="checked" <?php } ?>/><b>No</b>&nbsp;<b>Balance Amount</b><input type="text" name="txt_balance_amount" id="txt_balance_amount" value="<?php echo $row['balance_amount'] ?>" /></b></td></tr>

<tr><td><label><b>Labor Bills (Sub Head)</b></label></td><td><input type="radio" name="rd_labour_bills" id ="rd_labour_bills" value="Received" <?php if($row['labour_bills']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_labour_bills" id ="rd_labour_bills" value="Not Received" <?php if($row['labour_bills']=='Not Received')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b><input type="radio" name="rd_labour_bills" id ="rd_labour_bills" value="NA" <?php if($row['labour_bills']=='NA')  
{ ?> checked="checked" <?php } ?> /><b>NA</b></td></tr>


<tr><td><label><b>Are there Scrap Sale</b></label></td><td><input type="radio" name="rd_scrap_sale" id ="rd_scrap_sale" value="Yes"  onclick="display_text(this.id)" <?php if($row['scrap_sale']=='Yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_scrap_sale" id ="rd_scrap_sale" value="No" <?php if($row['scrap_sale']=='No')  
{ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/><b>No</b>&nbsp;<b>Amount<input type="text" name="txt_scrap_amount" id="txt_scrap_amount" value="<?php echo $row['scrap_amount'] ?>"  /></b></td></tr>
<!--</table>

<table width="750" id="scrap_sale" border="1">
-->
<tr><td width="350"><label><b>Scrap Sale Bills</b></label></td><td width="360"><input type="radio" name="rd_scrap_sale_bill" id ="rd_scrap_sale_bill" value="Received" <?php if($row['scrap_sale_bill']=='Received')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_scrap_sale_bill" id ="rd_scrap_sale_bill" value="Not Received" <?php if($row['scrap_sale_bill']=='Not Received')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b><input type="radio" name="rd_scrap_sale_bill" id ="rd_scrap_sale_bill" value="NA" <?php if($row['scrap_sale_bill']=='NA')  
{ ?> checked="checked" <?php } ?>/><b>NA</b></td></tr>


<tr><td><label><b>Is there TDS on Scrap Sales</b></label></td><td><input type="radio" name="rd_tds_on_scrap_sale" id ="rd_tds_on_scrap_sale" value="Yes" <?php if($row['tds_on_scrap_sale']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>Received</b><input type="radio" name="rd_tds_on_scrap_sale" id ="rd_tds_on_scrap_sale" value="No" <?php if($row['tds_on_scrap_sale']=='No')  
{ ?> checked="checked" <?php } ?>/><b>No</b>&nbsp;<b>Amount<input type="text" name="txt_tds_scrap_amount" id="txt_tds_scrap_amount" value="<?php echo $row['tds_scrap_amount'] ?>" /></b></td></tr>

<tr><td width="350"><label><b>Any Other Information</b></label></td><td>
<textarea name="txt_any_other_information" id="txt_any_other_information"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38"><?php echo $row['any_other_information']; ?></textarea>
</td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="25" value="<?php echo dateconvert($row['bill_date']); ?>" disabled="disabled"/><button id="f_btn4">...</button></td></tr>

<tr><td><label><b>Amount</b></label></td><td><input type="text" name="txt_amount" id="txt_amount" size="50" value="<?php echo $row['amount']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td>
<td><select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php
$sq42 ="select emp_name from emp where emp_no='$row[prepared_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[prepared_by]' selected = 'selected'>$row42[emp_name]</option>";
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
$sq42 ="select emp_name from emp where emp_no='$row[work_done_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[work_done_by]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_work = mysql_fetch_array($result)) 
{
echo "<option value='$row_work[emp_no]'>$row_work[emp_name]</option>";
}

?>
</select></td></tr>

<!--<tr><td colspan="2">
<center><input type="button" name="btn_update_vat_assessment" id="btn_update_vat_assessment" value="Update" onclick="update_vat_assessment();button_enable();"   /></center>
</td></tr>

</table> -->

<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_vat_assessment" id="btn_update_vat_assessment" value="Update" onclick="update_vat_assessment()" /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('vat_assessment','va_no',$_POST['cmb_va_no'], 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>



<table width="750" border="1">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('vat_assessment','va_no',$_POST['cmb_va_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_vat_assessment_print" id="btn_update_vat_assessment_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('vat_assessment','va_no','Form',$_POST['cmb_va_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('vat_assessment','va_no',$_POST['cmb_va_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('vat_assessment','va_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'VAT ASSESSMENT','update_vat_assessment.php',$_POST,'cmb_va_no',$code, 'Update');
?>
</center></td></tr>

</table>


<?php
}
?>


<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

</form>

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

