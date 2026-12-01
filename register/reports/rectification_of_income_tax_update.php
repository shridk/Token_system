
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>RECTIFICATION U/S 154 OF INCOME TAX ACT</title>

<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>
</head>


<form name="frm_update_rectification_us_incom_tax" action="../reports/rectification_of_income_tax_update.php" target="_blank" method="post" id="frm_update_rectification_us_incom_tax">

<?php
$sql = mysql_query("select * from rectification where regi_no='$_POST[txt_rgi_no_for_report]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['regi_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];

function dateconvert($regis_date) 
{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
	if($regis_date=='00-00-0000')
	{
	  $date;
	}
	else
	{
	 return $regis_date;
	}
}
?>

<table align="center" border="1" width="750">
<tr><td colspan="2"><center><h2><center>RECTIFICATION U/S 154 OF INCOME TAX ACT</center></h2></center></td></tr>
<tr><td colspan="2" align="center"><label><b>R/154 No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_r154_no" id="txt_r154_no" size="10"    value="<?php echo $row['regi_no']; ?>" />
<input type="text" name="txt_rgi_no_for_report" id="txt_rgi_no_for_report" size="10" value="<?php echo $row['regi_no']; ?>" style="display:none"/>
&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"   />
&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px"   >
	<?php
	/*echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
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




<tr style="display:none"><td><b>Upload Document</b></td><td>\forms_doc <input type="text" id="txt_upload_file" name="txt_upload_file"    value="<?php echo $row['upload_file']; ?>"/></td></tr>

<tr><td><label><b>Name </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" value="<?php echo $row['rg_name']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" size="50" value = "<?php echo $row['address1'];?>"/></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" size="50" value = "<?php echo $row['address2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" size="50" value = "<?php echo $row['address3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" size="50" value = "<?php echo $row['address4']; ?>"/></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value = "<?php echo $row['city'];?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value = "<?php echo $row['state'];?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value = "<?php echo $row['pincode'];?>"/></td></tr>




<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>"   /></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number'];?>"   /></td></tr>

<tr><td><b>DATE OF BIRTH</b></td><td><input type="text" name="txt_date_of_birth" id="txt_date_of_birth"  value = "<?php echo dateconvert($row['date_of_birth']);?>"/></td></tr>

<tr><td><label><b>A.Y</b></label></td><td><input type="text" name="txt_ay" id="txt_ay" size="50" value="<?php echo $row['a_y']; ?>"onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>CPC No</b></label></td><td><input type="text" name="txt_cpc_no" id="txt_cpc_no" size="50" value="<?php echo $row['cpc_no']; ?>"   maxlength ="25"></td></tr>
<tr><td><b>Date Of Order</b></label></td><td><input type="text" name="txt_date_of_order" id="txt_date_of_order" size="20" value="<?php echo dateconvert($row['date_order']); ?>"    /></td></td>

<tr><td><b>TYPE OF NOTICE</b></label></td><td><select name="txt_type_of_notice" id="txt_type_of_notice">

<?php echo "<option value='$row[type_of_notice]'>$row[type_of_notice]</option>";
?>


<option>Intimation u/s 143(1)</option><option>Communication in arrear demand notices (CAD)</option><option>Demand o/s for return processed at CPC</option><option>Notice for Non-Issuance of Refund</option><option>Others</option></select></td></td>
<tr><td><b>REASON FOR THE NOTICE</b></td><td><input type="checkbox" name="chk_depreciation" id="chk_depreciation" value="Depreciation" <?php if($row['depreciation']=='Depreciation')  
{ ?> checked="checked" <?php } ?> />Depreciation<br />

<input type="checkbox" name="chk_tds_credit" id="chk_tds_credit" value="TDS_Credit" <?php if($row['tds_credit']=='TDS_Credit')  
{ ?> checked="checked" <?php } ?> />TDS Credit<br />

<input type="checkbox" name="chk_self_assessment_tax_credit" id="chk_self_assessment_tax_credit" value="Self_assessment_tax_credit" <?php if($row['self_assessment_tax_credit']=='Self_assessment_tax_credit')  
{ ?> checked="checked" <?php } ?> />Self Assessment Tax Credit<br />

<input type="checkbox" name="chk_difference_in_chapter_via" id="chk_difference_in_chapter_via" value="Difference_in_chapter_VI_A" <?php if($row['difference_in_chapter_via']=='Difference_in_chapter_VI_A')  
{ ?> checked="checked" <?php } ?> />Difference in chapter VI A<br />

<input type="checkbox" name="chk_non_issuance_of_refund" id="chk_non_issuance_of_refund" value="Non-Issuance_of_refund" <?php if($row['non_issuance_of_refund']=='Non-Issuance_of_refund')  
{ ?> checked="checked" <?php } ?> />Non-Issuance of refund<br />

<input type="checkbox" name="chk_difference_in_interest_calculation" id="chk_difference_in_interest_calculation" value="Difference_in_Interest_calculation" <?php if($row['difference_in_interest_calculation']=='Difference_in_Interest_calculation')  
{ ?> checked="checked" <?php } ?> />Difference in Interest calculation<br />

<input type="checkbox" name="chk_fbt" id="chk_fbt" value="FBT" <?php if($row['fbt']=='FBT')  
{ ?> checked="checked" <?php } ?> />FBT<br />

<input type="checkbox" name="chk_difference_in_various_heads_of_income" id="chk_difference_in_various_heads_of_income" value="difference_in_various_heads_of_income" <?php if($row['difference_in_various_heads_of_income']=='difference_in_various_heads_of_income')  
{ ?> checked="checked" <?php } ?> />Difference In Various Heads of Income<br />

<input type="checkbox" name="chk_refund_of_current_year" id="chk_refund_of_current_year" value="refund_of_current_year" <?php if($row['refund_of_current_year']=='refund_of_current_year')  
{ ?> checked="checked" <?php } ?> />Refund of current year adjusted against <br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; liability of previous years<br />

<input type="checkbox" name="chk_other" id="chk_other" value="other" <?php if($row['other']=='other')  
{ ?> checked="checked" <?php } ?> />Others<br />
</td></tr>

<tr><td><label><b>DATE OF RECEIPT OF THE NOTICE </b></label></td><td>
<input type="text" name="txt_date_of_receipt_of_the_notice" id="txt_date_of_receipt_of_the_notice" value="<?php echo dateconvert($row['date_of_receipt_of_the_notice']); ?>"   /></td></tr>

<tr><td><label><b>DUE DATE FOR REPLYING TO THE NOTICE</b></label></td><td>
<input type="text" name="txt_due_date_for_replying_to_the_notice" id="txt_due_date_for_replying_to_the_notice" value="<?php echo dateconvert($row['due_date_for_replying_to_the_notice']); ?>"   /></td></tr>

<tr><td><label><b>ENTER GROSS TOTAL INCOME</b></label></td><td>
<input type="text" name="txt_gorss_total_income" id="txt_gorss_total_income" value="<?php echo $row['gorss_total_income']; ?>" /></td></tr>


<tr><td><label><b>DETAILS OF ORIGINAL RETURN</b></label></td><td>
<input type="text" name="txt_details_of_original_return" id="txt_details_of_original_return" value="<?php echo $row['details_of_original_return']; ?>" /></td></tr>


<tr><td><label><b>TYPE OF ITR</b></label></td><td>
<select name="txt_type_of_itr" id="txt_type_of_itr" >
<?php echo "<option value='$row[type_of_itr]'>$row[type_of_itr]</option>";
?>

<option>ITR1</option><option>ITR2</option><option>ITR3</option><option>ITR4</option><option>ITR5</option><option>ITR6</option><option>ITR7</option></select></td></tr>

<tr><td><label><b>WHETHER RECTIFICATION IS BEING DONE FOR REJECTED</b></label></td><td>
<b>YES</b><input type="radio" name="rdb_rectification_done_for_rejected" id="rdb_rectification_done_for_rejected" value="Yes" <?php if($row['rectification_done_for_rejected']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_rectification_done_for_rejected" id="rdb_rectification_done_for_rejected" value="No" <?php if($row['rectification_done_for_rejected']=='No')  
{ ?> checked="checked" <?php } ?> /></td></tr>

<tr><td><label><b>WHETHER TAX AUDIT IS APPLICABLE TO THE CLIENT</b></label></td><td>
<b>YES</b><input type="radio" name="rdb_tax_audit_applicable" id="rdb_tax_audit_applicable" value="Yes" <?php if($row['tax_audit_applicable']=='Yes')  
{ ?> checked="checked" <?php } ?>  /><b>No</b><input type="radio" name="rdb_tax_audit_applicable" id="rdb_tax_audit_applicable" value="No" <?php if($row['tax_audit_applicable']=='No')  
{ ?> checked="checked" <?php } ?> /></td></tr>



<tr><td><label><b>Aggregate Income Tax Liability <br />(As Computed U/s 154)</b></label></td><td><input type="text" name="txt_aggreate_income_tax_liability" id="txt_aggreate_income_tax_liability" size="50" value="<?php echo $row['incom_tax']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Total Tax Credit Allowed<br />(As Computed U/s 154)</b></label></td><td><input type="text" name="txt_total_tax_credit_allowed" id="txt_total_tax_credit_allowed"size="50" value="<?php echo $row['total_tax']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Contact No</b></label></td><td><input type="text" name="txt_contact_no" id="txt_contact_no" size="50" value="<?php echo $row['contact_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>
<tr><td><label><b>Estimated Charges </b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>
<tr><td><label><b>Client Reply</b></label></td><td><input type="text" name="txt_client_reply" id="txt_client_reply" size="50" value="<?php echo $row['client_reply']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><b>Bill Date</b></label></td><td><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" value="<?php echo dateconvert($row['bill_date']); ?>"   /></td></td>

<tr><td><label><b>Bill Amount</b></label></td><td><input type="text" name="txt_bill_amount" id="txt_bill_amount" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['bill_amount']; ?>"></td></tr>

<tr><td><label><b>Reference Number</b></label></td><td><input type="text" name="txt_reference_number" id="txt_reference_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['reference_number']; ?>"></td></tr>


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
while($row_emp_work_done_by = mysql_fetch_array($result)) 
{
echo "<option value='$row_emp_work_done_by[emp_no]'>$row_emp_work_done_by[emp_name]</option>";
}

?>
</select></td></tr>


</table>


<?php
}
?>

</form>

</body>
</html>