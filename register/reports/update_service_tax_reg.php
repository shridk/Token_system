<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Service Tax Registration</title>

</head>
<body>
<form action="../reports/service_tax_registration.php" name="update_service_tax_reg"  method="post"  enctype="multipart/form-data" target="_blank" >
<table class="table" width="750" align="center" border="2">
<?php
$count = 0;
$sql=mysql_query("SELECT * from service_tax_registration where str_no='$_POST[txt_str_no_for_report]'");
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
<tr><td colspan="6">&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;<label><b>STR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_str_no" id="txt_str_no" size="10"  value="<?php echo $row['str_no'];  ?>" /><input type="text" name="txt_str_no" id="txt_str_no" size="10" value="<?php echo $row['str_no']; ?>" style="display:none;"/><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" value="<?php echo $row['nwr_no']; ?>" style="display:none" /> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" value="<?php echo $row['vn_no']; ?>" style="display:none" />&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" />&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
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
<tr style="display:none"><td> <b>Previous Token And Date</b></td><td colspan="3">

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
<tr><td><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  /></td></tr>

<tr><td ><b>If Registration is late then Penalty of Rs.</b></td><td colspan="5"><input type="text" name="txt_penalty" id="txt_penalty" size="50" value="<?php echo $row['penalty_rs']; ?>"  /></td></tr>



<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td colspan="5"><b><input type="radio" name="rdb_constitution" id="rdb_constitution" value="Proprietary" <?php if($row['constitution'] == 'Proprietary') { ?> checked="checked" <?php } ?>  onchange="showpartnershipbox()" />Proprietary &nbsp; &nbsp; &nbsp;<input type="radio" name="rdb_constitution" id="rdb_constitution" value="partnership" <?php if($row['constitution'] == 'partnership') { ?> checked="checked" <?php } ?> onchange="showpartnershipbox()" />Partnership&nbsp;&nbsp;&nbsp;<input type="radio" name="rdb_constitution" id="rdb_constitution" value="pvt_ltd" <?php if($row['constitution'] == 'pvt_ltd') { ?> checked="checked" <?php } ?> onchange="showpartnershipbox()" />Private Limited
</b></td>
</tr>
<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_no" id="txt_pan_no"  value = "<?php echo $row['pan_no']; ?>" /></td></tr>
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
<input type="text" name="txt_other" id="txt_other" <?php if($row['business_proof_if_rented_other'] == '') { ?>  <?php } ?> value="<?php echo $row['business_proof_if_rented_other_desc']; ?>" />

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
<input type="text" name="txt_other1" id="txt_other1" <?php if($row['address_rented_if_owned_other'] == '') { ?>  <?php } ?> value="<?php echo $row['address_rented_if_owned_other_desc']; ?>" />
</td></tr>

<tr><td><label><b>Date Of Commencement of Business</b></label></td><td colspan="5"><input type="text" name="txt_date_of_business" id="txt_date_of_business" value="<?php echo dateconvert($row['date_of_commencement_of_business']); ?>" /></td>
</tr>
<tr><td><label><b>Estimated Charges(Including Out of pocket express and Govt. Fees)</b></label></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="30" value="<?php echo $row['estimated_charges']; ?>"  />
<table width="100%" border="1" >
<tr><td><b>Amount Received</b></td>
<td><input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="yes" <?php if($row['amount_received'] == 'yes') { ?> checked="checked" <?php } ?> onchange="showamount()" />YES
<input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="no" <?php if($row['amount_received'] == 'no') { ?> checked="checked" <?php } ?> onchange="showamount()" />NO</td></tr>
<tr>
<td>Amount</td><td><input type="text" name="txt_amount" id="txt_amount" value="<?php echo $row['amount']; ?>"   <?php if($row['amount_received'] != 'yes') { ?>  <?php } ?> /></td>
</tr>
<tr>
<td colspan="2"><b><input type="radio" name="rdb_estimated_charges_by" id="rdb_estimated_charges_by" value="cash" <?php if($row['amount_by'] == 'cash') { ?> checked="checked" <?php } ?> onchange="showbankdetails()" />By Cash
<input type="radio" name="rdb_estimated_charges_by" id="rdb_estimated_charges_by" value="cheque" <?php if($row['amount_by'] == 'cheque') { ?> checked="checked" <?php } ?> onchange="showbankdetails()" />By Cheque</b>
</td></tr>
<tr><td>Name of Bank</td><td><input type="text" name="txt_bank_name" id="txt_bank_name" value="<?php echo $row['bank']; ?>" <?php if($row['amount_by'] == 'cash') { ?>  <?php } ?> /></td></tr>
<tr><td>Branch</td><td><input type="text" name="txt_bank_branch" id="txt_bank_branch" value="<?php echo $row['bank_branch']; ?>" <?php if($row['amount_by'] == 'cash') { ?>  <?php } ?> /></td></tr>
<tr><td>Cheque Number</td><td><input type="text" name="txt_cheque_no" id="txt_cheque_no" value="<?php echo $row['cheque_no']; ?>" <?php if($row['amount_by'] == 'cash') { ?>  <?php } ?> />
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
<tr><td>Cheque Date</td><td><input type="text" name="txt_cheque_date" id="txt_cheque_date"  value="<?php echo $row['cheque_date']; ?>" <?php if($row['amount_by'] == 'cash') { ?>  <?php } ?> /> <?php if($row['amount_by'] == 'cash') { ?>  <?php } ?></td></tr>
</table></td></tr>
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

<tr><td><label><b>If Partnership Firm: Partnership Deed</b></label></td><td colspan="5"><input type="text" name="txt_partnership_firm" id="txt_partnership_firm" size="50" value="<?php echo $row['partnership_deed']; ?>" <?php if($row['constitution'] != 'partnership') { ?>  <?php } ?> /></td></tr>

<tr><td><label><b>If private limited company: Memorandum and articles of association</b></label></td><td colspan="5"><input type="text" name="txt_private_limited" id="txt_private_limited" size="50" value="<?php echo $row['memorandum_of_association']; ?>" /></td></tr>

<tr><td><label><b>Profession Tax Number of Proprietor/Partners/Directors and Company</b></label></td><td colspan="5"><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50" value="<?php echo $row['profession_tax_no']; ?>" /></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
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
}

?>
</select>
</td></tr>


<tr style="display:none"><td><label><b>Work Done By</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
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
}

?>
</select>
</td></tr>

<tr style="display:none"><td colspan="7"><br /><input type="checkbox" name="chk_approved_by_client" id="chk_approved_by_client" value="yes" <?php if($row['approved_by_client'] == 'yes')  { ?> checked="checked" <?php } ?> /><b>Approved By Client<br /></b></td></tr>

<tr style="display:none"><td><b>Sanctioned By: </b></td>
<td colspan="5"><select name="cmb_sanctioned_by" id="cmb_sanctioned_by">

<?php
$s3 = mysql_query("select * from emp where emp_no='$row[sanctioned_by]'");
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


?>
</select></td></tr>


<?php
}
?>



</table>


<div id="error"></div>
</form>
</body>
</html>
