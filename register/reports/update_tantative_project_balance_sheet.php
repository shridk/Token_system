<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>TENTATIVE /PROJECTED BALANCE SHEET</title>
</head>
<body>
<form name="frm_update_tantative_project_balance_sheet" action="#" method="post" id="frm_update_tantative_project_balance_sheet">

<?php
/*$sql = mysql_query("select * from tantative_project_balance_sheet where tpbs_no='$_POST[cmb_tpbs_no]'");
while($row = mysql_fetch_assoc($sql))
{*/
?>
<?php
$sql = mysql_query("select * from tantative_project_balance_sheet where tpbs_no='$_POST[cmb_tpbs_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['tpbs_no'];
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
<tr><td colspan="4"><h2><center>TENTATIVE /PROJECTED BALANCE SHEET</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>T./P.B.S. No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_tpbs_no" id="txt_tpbs_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20"  value="<?php echo $row['tpbs_no']; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font> </b></label><input type="text" name="txt_date" id="txt_date" size="10" onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo date('d-m-Y'); ?>" />

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >    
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
<tr style="display:none"><td> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[tpbs_no]'");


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
<tr><td width="260"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['name_of_the_firm']; ?>"  maxlength ="50"></td></tr>
<tr><td width="300"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  /> </td></tr>
<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['rd_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['name_of_authorized_signatory']; ?>" maxlength ="50" /></td></tr>


<tr><td rowspan="4"><b>Address Business Place</b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_number']; ?>"  /></td></tr>
<tr style="display:none;"><td><b>cust code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code"  value="<?php echo $row['cust_code']; ?>"  /></td></tr>

<tr><td><b>Completion Date Stated</b></td><td><input type="text" name="txt_completion_date_stated" id="txt_completion_date_stated" size="20" value="<?php echo dateconvert($row['completion_date_stated']); ?>" /></td></tr>
<tr><td><b>Latest Balance Sheet Date</b></td><td><input type="text" name="txt_latest_balance_sheet_date" id="txt_latest_balance_sheet_date" value="<?php echo dateconvert($row['latest_balance_sheet_date']); ?>"/></td></tr>
<tr><td><b>Tentative Balance Sheet To Be Submitted</b></td><td><input type="text" name="txt_tentative_balance_sheet_to_be_submitted" id="txt_tentative_balance_sheet_to_be_submitted" value="<?php echo $row['tentative_balance_sheet_to_be_submitted']; ?>"/></td></tr>
<tr><td><b>Period</b></td><td> <input type="text" name="txt_period1" id="txt_period1" value="<?php echo dateconvert($row['period1']); ?>"/><b>To</b> <input type="text" name="txt_period2" id="txt_period2" value="<?php echo dateconvert($row['period2']); ?>"/> </td></tr>
<tr><td><label><b>Requirement</b></label></td><td>
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Term Loan"  onclick="displayothertext()" <?php if($row['rd_requirment']=='Term Loan')  
{ ?> checked="checked" <?php } ?>/><b>Term Loan</b><br />
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Cash Credit" onclick="displayothertext()" <?php if($row['rd_requirment']=='Cash Credit')  
{ ?> checked="checked" <?php } ?>/><b>Cash Credit</b><br />
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Bank Guarantee" onclick="displayothertext()" <?php if($row['rd_requirment']=='Bank Guarantee')  
{ ?> checked="checked" <?php } ?>/><b>Bank Guarantee</b><br />
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Other" onclick="displayothertext()" <?php if($row['rd_requirment']=='Other')  
{ ?> checked="checked" <?php } ?>/><b>Other</b><input type="text" name="txt_requirment_other" id ="txt_requirment_other"  value="<?php echo $row['requirment_other']; ?>"/></td></tr>

<tr style="display:none"><td><label><b>Asset Purchase Quotation(If Any)</b></label></td><td><input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="Received" <?php if($row['rd_asset_purchase_quotation']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="Not Received" <?php if($row['rd_asset_purchase_quotation']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Margin</b></label></td><td><input type="text" name="txt_margin" id="txt_margin" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['margin']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Rate Of interest</b></label></td><td><input type="text" name="txt_rate_of_interest" id="txt_rate_of_interest" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['rate_of_interest']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Stock In Hand</b></label></td><td><input type="text" name="txt_stock_in_hand" id="txt_stock_in_hand" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['stock_in_hand']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Sundry Debtors</b></label></td><td><input type="text" name="txt_sundry_debtors" id="txt_sundry_debtors" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['sundry_debtors']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Sundry Creditors</b></label></td><td><input type="text" name="txt_sundry_creditors" id="txt_sundry_creditors" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['sundry_creditors']; ?>"></td></tr>

<tr><td><label><b>Existing Turnover</b></label></td><td><input type="text" name="txt_existing_turnover" id="txt_existing_turnover" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['existing_turnover']; ?>" ></td></tr>

<tr><td><label><b>Proposed Turnover</b></label></td><td><input type="text" name="txt_proposed_turnover" id="txt_proposed_turnover" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['proposed_turnover']; ?>"></td></tr>

<tr><td><label><b>Bill Number</b></label></td><td><input type="text" name="txt_bill_number" id="txt_bill_number" size="20" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['bill_number']; ?>"></td></tr>

<tr><td><label><b>Bill Date</b></label></td><td><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" onkeyup="validatetxtbox(this.id);" value="<?php echo dateconvert($row['bill_date']); ?>" /> </td></tr>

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
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>
</select></td></tr>

</table>
<?php
}
?>

<div id="error"></div>
</body>
</html>

