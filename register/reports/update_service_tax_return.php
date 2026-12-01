<?php include("../model/Model_forms.php"); ?>





<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Service Tax Return</title>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>


</head>

<form name="frm_update_service_tax_return" action="#" method="post" id="frm_update_service_tax_return">

<?php
$sql = mysql_query("select * from service_tax_return where str_no='$_POST[txt_str_no_for_report]'");
while($row = mysql_fetch_assoc($sql))
{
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
<tr><td colspan="2"><center><h2><center>SERVICE TAX RETURN</center></h2></center></td></tr>
<tr><td colspan="2" align="center"><label><b>STR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_str_no" id="txt_str_no" size="10" value="<?php echo $row['str_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>
&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px">
    <option value="select">Select</option>
	<?php
	echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	
	?>
	</select>
	
</td>
</tr>

<tr style="display:none"><td><b>Upload Document</b></td><td>\forms_doc <input type="text" id="txt_upload_file" name="txt_upload_file" disabled="disabled" value="<?php echo $row['upload_file']; ?>"/></td></tr>

<tr><td><b>Return Type</b></td><td><b>Revised<input type="radio" name="rdb_return_type" id="rdb_return_type" value="REVISED" <?php if($row['return_type']=='REVISED')  
{ ?> checked="checked" <?php } ?> />Original<input type="radio" name="rdb_return_type" id="rdb_return_type" value="ORIGINAL" <?php if($row['return_type']=='ORIGINAL')  
{ ?> checked="checked" <?php } ?> /></b></td></tr>
<tr><td><label><b>Name of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>"/></td></tr>

<tr><td width="300"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  /> </td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietory" <?php if($row['rd_constitution']=='Proprietory')  
{ ?> checked="checked" <?php } ?>/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_authorized_signatory']; ?>"/></td></tr>

<tr><td rowspan="4"><label><b>Address of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_of_business_place1']; ?>"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" value="<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" value="<?php echo $row['address_of_business_place3']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" value="<?php echo $row['address_of_business_place4']; ?>"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city']; ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['pin_code']; ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state']; ?>"></td></tr>




<tr><td><label><b>Nature of Service</b></label></td><td>
<input type="text" name="txt_nature_of_service" id="txt_nature_of_service" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['nature_of_service']; ?>" />
</td></tr>

<tr><td><label><b>Service Tax Number</b></label></td><td><input type="text" name="txt_service_tax_number" id="txt_service_tax_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['service_tax_number']; ?>"></td></tr>

<tr><td><label><b>Period Of Service Tax Return</b></label></td><td><input type="text" name="txt_period_service_tax_return" id="txt_period_service_tax_return" size="10" value="<?php echo dateconvert($row['period_service_tax_return']); ?>"/><label><b>&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;</b></label><input type="text" name="txt_period_service_tax_return_to" id="txt_period_service_tax_return_to" size="10" value="<?php echo dateconvert($row['period_service_tax_return_to']); ?>"/></td></tr>

<tr><td><label><b>Period In Quarter</b></label></td><td>
<select name="cmb_period_quarter_q3_q1" id="cmb_period_quarter_q3_q1" style="width:100px">
<?php echo "<option value = '$row[period_quarter_q3_q1]' selected = 'selected'>$row[period_quarter_q3_q1]</option>" ?>
    <option>Quarter 1</option>
	<option>Quarter 2</option>
	<option>Quarter 3</option>
	<option>Quarter 4</option>
	<option>1 st Half</option>
	<option>1 st Half</option>
	
	</select>
	<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	<select name="cmb_period_quarter_q4_q2" id="cmb_period_quarter_q4_q2" style="width:100px">
    <option value="Q4">Q4</option>
	<option value="Q2">Q2</option>
	<!--?php echo "<option value = '$row[period_quarter_q4_q2]' selected = 'selected'>$row[period_quarter_q4_q2]</option>" ?>
	</select> -->
</td></tr>

<tr><td><label><b>Billing Done</b></label></td><td><b>Yes</b><input type="radio" name="rdb_billing_done" id="rdb_billing_done" value="Yes" <?php if($row['billing_done']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_billing_done" id="rdb_billing_done" value="No" <?php if($row['billing_done']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_billing_done_remark" id="txt_billing_done_remark" value="<?php echo $row['billing_done_remark']?>" /></td></tr>
<tr><td><b>Bill No.</b></td><td><input type="text" name="txt_bill_no" id="txt_bill_no" value="<?php echo $row['bill_no']; ?>"  /></td></tr>
<tr><td><b>Amount</b></td><td><input type="text" name="txt_amount" id="txt_amount" value="<?php echo $row['amount']; ?>"  /></td></tr>

<tr><td><label><b>Amount Received</b></label></td><td><b>Yes</b><input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="Yes" <?php if($row['amount_received']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="No" <?php if($row['amount_received']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_amount_received_remark" id="txt_amount_received_remark" value="<?php echo $row['amount_received_remark']; ?>" /></td></tr>

<tr><td><label><b>Service Tax Paid</b></label></td><td><b>Yes</b><input type="radio" name="rdb_service_tax_paid" id="rdb_service_tax_paid" value="Yes" <?php if($row['service_tax_paid']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_service_tax_paid" id="rdb_service_tax_paid" value="No" <?php if($row['service_tax_paid']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_service_tax_paid_remark" id="txt_service_tax_paid_remark" value="<?php echo $row['service_tax_paid_remark']; ?>" /></td></tr>

<tr><td><label><b> Set off for current period</b></label></td><td><b>Yes</b><input type="radio" name="rdb_set_off" id="rdb_set_off" value="Yes" <?php if($row['set_off']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_set_off" id="rdb_set_off" value="No" <?php if($row['set_off']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_set_off_remark" id="txt_set_off_remark" value="<?php echo $row['set_off_remark']; ?>" /></td></tr>

<tr><td><label><b>Advance Service Tax Paid</b></label></td><td><b>Yes</b><input type="radio" name="rd_advance_service_tax_paid" id ="rd_advance_service_tax_paid" value="yes" <?php if($row['rd_advance_service_tax_paid']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rd_advance_service_tax_paid" id ="rd_advance_service_tax_paid" value="no" <?php if($row['rd_advance_service_tax_paid']=='no')  
{ ?> checked="checked" <?php } ?>/><input type="text" name="txt_advance_service_tax_paid_yes" id="txt_advance_service_tax_paid_yes" size="25" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['advance_service_tax_paid_yes']; ?>"></td></tr>

<tr><td><label><b>Previous Set off Balance</b></label></td><td><b>Yes</b><input type="radio" name="rd_previous_set_off_balance" id ="rd_previous_set_off_balance" value="yes" <?php if($row['rd_previous_set_off_balance']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rd_previous_set_off_balance" id ="rd_previous_set_off_balance" value="no" <?php if($row['rd_previous_set_off_balance']=='no')  
{ ?> checked="checked" <?php } ?>/><input type="text" name="txt_previous_set_off_balance_yes" id="txt_previous_set_off_balance_yes" size="25" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['previous_set_off_balance_yes']; ?>"></td></tr>

<tr><td><label><b>Any Other Information</b></label></td><td><input type="text" name="txt_any_other_information" id ="txt_any_other_information" size = "50" value="<?php echo $row['any_other_information']; ?>"/></td></tr>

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
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>

</table>

<table width="750">
<tr><td id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
</form>

<?php
include("generic_create_task.php"); 
?>
<?php
generic_create_task('service_tax_return','str_no','Form',$_POST['cmb_str_no']);
?>
</center>
</td></tr>
</table>

<table width="750">

<?php
include("generic_approve_authorize.php");
 

generic_approve_authorize('service_tax_return','str_no',$_POST['cmb_str_no']);


?>
<table width="750">
<tr><td><center>
<?php
include("complete_forms.php");
complete_forms('service_tax_return','str_no',$_POST['cmb_str_no']);

?>
</center></td></tr></table>
</table>

<?php
}
?>


</body>
</html>
