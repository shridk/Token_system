
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>S S I CANCELLATION</title>
</head>
<body>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>

</head>
<?php
$cmb_ssic_no = $_POST['cmb_ssic_no'];
$sq = mysql_query("select * from ssi_cancellation where ssic_no='$cmb_ssic_no'");
$row = mysql_fetch_assoc($sq);
{
$code = $row['ssic_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>
<form name="frm_ssi_cancellation" action="#" method="post" id="frm_ssi_cancellation">
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>S S I CANCELLATION</center></h2>
</td></tr>
<tr><td colspan="2" align="center"><label><b>SSIC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ssic_no" id="txt_ssic_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['ssic_no'] ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y') ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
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

<tr><td><label><b>Name Of The Firm</b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>
<tr><td><label><b>If Late for Cancellation then Interest/ Penalty of Rs.</b></label></td><td><input type="text" name="txt_penalty" id = "txt_penalty" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="10"  value="<?php echo $row['penalty'] ?>"></td></tr>
<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"  <?php if($row['rd_constitution']=='Proprietary'){ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['rd_constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['rd_constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place</b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30" value="<?php echo $row['address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" maxlength ="30" value="<?php echo $row['address_of_business_place2'] ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" maxlength ="30" value="<?php echo $row['address_of_business_place3'] ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" maxlength ="30" value="<?php echo $row['address_of_business_place4'] ?>"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" maxlength ="30" value="<?php echo $row['city'] ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" maxlength ="30" value="<?php echo $row['state'] ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" maxlength ="30" value="<?php echo $row['pincode'] ?>" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"value="<?php echo $row['pan_number'];?>"/></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year'];?>" /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code"  value="<?php echo $row['cust_code'];?>"/></td></tr>
<tr><td><b>Reason for Cancellation</b></td><td><input type="checkbox" name="closing_down_of_business_activity" id="closing_down_of_business_activity" value="yes"  <?php if($row['closing_down_of_business_activity']=='yes')  
{ ?> checked="checked" <?php } ?>/>Closing Down Of Business Activity<br /><input type="checkbox" name="any_other_reason" id="any_other_reason" value="yes"  <?php if($row['any_other_reason']=='yes')  
{ ?> checked="checked" <?php } ?> onclick="displayothertext()"/>Any Other Activity <br />
<input type="text" id="txt_other_reason" name="txt_other_reason" size="50" onkeyup="validatetxtbox(this.id);" maxlength="200" value="<?php echo $row['other_reason'] ?>"/></td></tr>


<tr><td>Original Certificate Of Registration</td><td><input type="radio" name="rd_original_certificate_of_registration" id ="rd_original_certificate_of_registration" value="Received" <?php if($row['original_certificate_of_registration']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_original_certificate_of_registration" id ="rd_original_certificate_of_registration" value="Not Received" <?php if($row['original_certificate_of_registration']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

<tr><td><label><b>Proof Showing Reasons For Cancellation of Registration</b></label></td><td>
<textarea name="txt_proof_showing_reason_for_cancellation" id="txt_proof_showing_reason_for_cancellation"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38" ><?php echo $row['proof_showing_reason_for_cancellation'] ?></textarea>
</td></tr>

<tr style="display:none;"><td><label><b>Prepared By</b></label></td>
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


<tr style="display:none;"><td><label><b>Work Done By</b></label></td>
<td><select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php
$sq42 ="select emp_name from emp where emp_no='$row[prepared_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[prepared_by]' selected = 'selected'>$row42[emp_name]</option>";
$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>

</table>
<?php } ?>

<div id="error"></div>
</form>

</body>
</html>