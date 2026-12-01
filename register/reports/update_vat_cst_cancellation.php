<?php include("../model/Model_forms.php"); ?><title>VAT AND CST CANCELLATION</title>
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>VAT AND CST CANCELLATION</center></h2></td></tr>


<form name="frm_update_vat_cst_cancellation" action="../reports/update_vat_cst_cancellation.php" target="_blank" method="post" id="frm_update_vat_cst_cancellation">
<?php
$sql = mysql_query("select * from vat_cst_cancellation where vcc_no='$_POST[txt_for_report_print]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['vcc_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];

?>

<tr><td colspan="2" align="center"><label><b>VCC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vcc_no" id="txt_vcc_no" size="10"  value="<?php echo $row['vcc_no']; ?>"  />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" />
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


<tr><td><label><b>Name Of The Firm </b></label></td><td><input type="text" name="txt_name_firm" id="txt_name_firm" size="50" value="<?php echo $row['name_firm']; ?>" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  /></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['radio_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['radio_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id = "rd_constitution" value="Private Limited" <?php if($row['radio_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id="txt_name_of_authorized_signatory" size="50" value="<?php echo $row['name_authorised_signatory']; ?>" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td rowspan="4"><b>Address Business Place<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>"  /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"  value = "<?php echo $row['pan_no']; ?>" /></td></tr>

<tr><td><label><b>Latter Head With Stamp And Sign </b></label></td><td><input type="radio" name="rd_letterhead_stamp" id ="rd_letterhead_stamp" value="yes" <?php if($row['letterhead_stamp']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_letterhead_stamp" id ="rd_letterhead_stamp" value="no" <?php if($row['letterhead_stamp']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Cancellation Certificate Of Shop Act License</b></label></td><td><input type="radio" name="rd_cancellation_shop_license" id ="rd_cancellation_shop_license" value="Received" <?php if($row['cancellation_shop_license']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_cancellation_shop_license" id ="rd_cancellation_shop_license" value="Not Received" <?php if($row['cancellation_shop_license']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Original VAT And CST Certification</b></label></td><td><input type="radio" name="rd_original_vat_cst_certi" id ="rd_original_vat_cst_certi" value="Received" <?php if($row['original_vat_cst_certi']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_original_vat_cst_certi" id ="rd_original_vat_cst_certi" value="Not Received" <?php if($row['original_vat_cst_certi']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Deed Of Dissolution In Case Of Partnership Firm</b></label></td><td><input type="radio" name="rd_diss_partnership_firm" id ="rd_diss_partnership_firm" value="Received" <?php if($row['diss_partnership_firm']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_diss_partnership_firm" id ="rd_diss_partnership_firm" value="Not Received" <?php if($row['diss_partnership_firm']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Last Return And Challan Paid</b></label></td><td><input type="radio" name="rd_last_return_challan" id ="rd_last_return_challan" value="yes" <?php if($row['last_return_challan']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_last_return_challan" id ="rd_last_return_challan" value="no" <?php if($row['last_return_challan']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>From 103 Signed</b></label></td><td><input type="radio" name="rd_form103" id ="rd_form103" value="yes" <?php if($row['form103']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_form103" id ="rd_form103" value="no" <?php if($row['form103']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>


<tr><td><label><b>Estimated Charges <br /> (Including Out Of Pocket Expenses And Govt. Fees)</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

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

</form>
<?php } ?>