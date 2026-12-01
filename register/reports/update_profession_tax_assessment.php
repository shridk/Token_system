<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>


   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Profession Tax Assessment</title>



   
</head>
<body>


<form name="frm_update_profession_tax_assessment" action="#" method="post" id="frm_update_profession_tax_assessment">
<?php
$sql = mysql_query("select * from profession_tax_assessment where pta_no='$_POST[txt_pta_no_for_report]'");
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
<tr><td colspan="4"><h2><center>PROFESSION TAX ASSESSMENT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>P.T.A No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pta_no" id="txt_pta_no" size="10"  value="<?php echo $row['pta_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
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
<tr style="display:none"><td><b>Upload Document</b></td><td>\forms_doc <input type="text" id="txt_upload_file" name="txt_upload_file" value="<?php echo $row['upload_file']; ?>"/></td></tr>
<tr><td width="350"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_no'];  ?>" /></td></tr>

<tr><td><label><b>Name Of The Firm</b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['name_of_the_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor" <?php if($row['rd_constitution']=='Proprietor')  
{ ?> checked="checked" <?php } ?>/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" value="<?php echo $row['name_of_authorized_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50"  value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode"  value="<?php echo $row['pincode']; ?>" /></td></tr>

<tr><td><b>Professional Tax Paid Total Amount</b></td><td><input type="text" name="txt_professional_tax_paid_total_amount" id="txt_professional_tax_paid_total_amount" value="<?php echo $row['professional_tax_paid_total_amount']; ?>" /></td></tr>
<tr><td><b>Difference In Amount</b></td><td><input type="text" name="txt_difference_in_amount" id="txt_difference_in_amount" value="<?php echo $row['difference_in_amount']; ?>" /></td></tr>
<tr><td><b>Year Of Latest Assessment</b></td><td><input type="text" name="txt_year_of_latest_assessment" id="txt_year_of_latest_assessment" value="<?php echo $row['year_of_latest_assessment']; ?>" /></td></tr>


<tr><td width="350"><b>Period</b></td><td> <input type="text" name="txt_period1" id="txt_period1" size="10" value="<?php echo dateconvert($row['period1']); ?>"/><b> To</b><input type="text" name="txt_period2" id="txt_period2" size="10" value="<?php echo dateconvert($row['period2']); ?>"/> </td></tr>



<tr><td><label><b>Statement Of Salaries Employee Wise <br />(Number Of Employee In Each Category Of P.T)</b></label></td><td><input type="radio" name="rd_stat_salaries_employee" id ="rd_stat_salaries_employee" value="recived" <?php if($row['rd_stat_salaries_employee']=='recived')  
{ ?> checked="checked" <?php } ?> onclick="display_no_emp_text()"/><b>Received</b><input type="radio" name="rd_stat_salaries_employee" id ="rd_stat_salaries_employee" value="not recived" <?php if($row['rd_stat_salaries_employee']=='not recived')  
{ ?> checked="checked" <?php } ?> onclick="display_no_emp_text()"/><b>Not Received</b></b><br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Number Of Employees</b> <input type="text" name="txt_number_of_employee" id="txt_number_of_employee" size="20" value="<?php echo $row['number_of_employee']; ?>" /></td></td></tr>



<tr><td><label><b>Arrange Challan Profession Tax Paid Month Wise</b></label></td><td><input type="radio" name="rd_arrange_challan_prof_tax_paid_monthwise" id ="rd_arrange_challan_prof_tax_paid_monthwise" value="yes" <?php if($row['rd_arrange_challan_prof_tax_paid_monthwise']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_arrange_challan_prof_tax_paid_monthwise" id ="rd_arrange_challan_prof_tax_paid_monthwise" value="no" <?php if($row['rd_arrange_challan_prof_tax_paid_monthwise']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>Copy Of Balance Sheet And Profit And Loss Account</b></label></td><td><input type="radio" name="rd_copy_balance_sheet_profit_loss_account" id ="rd_copy_balance_sheet_profit_loss_account" value="recived" <?php if($row['rd_copy_balance_sheet_profit_loss_account']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_balance_sheet_profit_loss_account" id ="rd_copy_balance_sheet_profit_loss_account" value="not recived" <?php if($row['rd_copy_balance_sheet_profit_loss_account']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Copy Of Profession Tax Registration Certificate</b></label></td><td><input type="radio" name="rd_copy_prof_tax_regi_certificate" id ="rd_copy_prof_tax_regi_certificate" value="recived" <?php if($row['rd_copy_prof_tax_regi_certificate']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_prof_tax_regi_certificate" id ="rd_copy_prof_tax_regi_certificate" value="not recived" <?php if($row['rd_copy_prof_tax_regi_certificate']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Copy Of Challan Profession Tax Paid For<br />Proprietary/Partners/Company(Rs. 2500 Each)</b></label></td><td><input type="radio" name="rd_copy_challan_prof_tax_paid" id ="rd_copy_challan_prof_tax_paid" value="recived" <?php if($row['rd_copy_challan_prof_tax_paid']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_challan_prof_tax_paid" id ="rd_copy_challan_prof_tax_paid" value="not recived" <?php if($row['rd_copy_challan_prof_tax_paid']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>Letter of Authority In Form 709</b></label></td><td><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="recived" <?php if($row['rd_letter_authority_form709']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="not recived" <?php if($row['rd_letter_authority_form709']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Any Other Information</b></label></td><td><input type="text" name="txt_any_other_information" id="txt_any_other_information" size="50" value="<?php echo $row['any_other_information']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" value="<?php echo dateconvert($row['bill_date']); ?>" /></td></tr>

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
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>

</table>

<table width="750">
<tr><td id="bt_create_task" style="display:none" colspan="2"><center><input type="button" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
</form>

<?php
include("complete_forms.php");
include("generic_create_task.php"); 
?>
<?php
generic_create_task('profession_tax_assessment','pta_no','Form',$_POST['cmb_pta_no']);
?>
</center>
</td></tr>
</table>

<table width="750">
<div id="error"></div>
<?php
include("generic_approve_authorize.php");
 

generic_approve_authorize('profession_tax_assessment','pta_no',$_POST['cmb_pta_no']);


?>
<tr><td><center>
<?php

complete_forms('profession_tax_assessment','pta_no',$_POST['cmb_pta_no']);

?>
</center></td></tr>
</table>

<?php
}                  //end of fetch data
?>



</body>
</html>