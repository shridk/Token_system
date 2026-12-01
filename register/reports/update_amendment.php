
<?php include("../model/Model_forms.php"); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Partnership Amendment</title>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>

</head>

<form name="frm_update_partnership_amendment" action="#" method="post" id="frm_update_partnership_amendment">

<?php
$sql = mysql_query("select * from partnership_amendment where pa_no='$_POST[txt_pa_no_for_report]'");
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
<tr><td colspan="2"><h2><center>Partnership Amendment</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PA No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pa_no" id="txt_pa_no" size="10" value="<?php echo $row['pa_no']; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
<tr style=" display:none"><td><b>Upload Document</b></td><td>\forms_doc <input type="text" id="txt_upload_file" name="txt_upload_file" value="<?php echo $row['upload_file']; ?>"/></td></tr>

<tr><td><label><b>Name of The Partnership Firm </b></label></td><td><input type="text" name="txt_name_partnership_firm" id="txt_name_partnership_firm" size="50" value="<?php echo $row['name_partnership_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  /></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number'];?>" /></td></tr>

<tr><td rowspan="4"><label><b>Address of Firm</b></label></td><td><input type="text" name="txt_address_firm1" id="txt_address_firm1" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30" value = "<?php echo $row['address_of_business_place1']; ?>"></td></tr>
<tr><td><input type="text" name="txt_address_firm2" id="txt_address_firm2" size="50" value = "<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm3" id="txt_address_firm3" size="50" value = "<?php echo $row['address_of_business_place3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm4" id="txt_address_firm4" size="50" value = "<?php echo $row['address_of_business_place4']; ?>"/></td></tr>
<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value = "<?php echo $row['city'];?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value = "<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value = "<?php echo $row['pin_code'];?>"/></td></tr>

<tr><td width="380" colspan="2" ><label><center><b>Nature of Amendment Required To Be Done</b></center></label></td></tr>
<tr><td><label><b>1. Name</b></label></td><td><input type="text" name="txt_req_name" id="txt_req_name" size="50" value="<?php echo $row['req_name']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>2. Partners </b></label></td><td><input type="text" name="txt_req_partners" id="txt_req_partners" size="50" value="<?php echo $row['req_partners']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="30"/></td></td>
<tr><td><label><b>3. Profit Sharing Ratio </b></label></td><td><input type="text" name="txt_req_profit_sharing_ration" id="txt_req_profit_sharing_ration" size="50" value="<?php echo $row['req_profit_sharing_ration']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>
<tr><td><label><b>4. Loss Sharing Ratio</b></label></td><td><input type="text" name="txt_req_loss_sharing_ration" id="txt_req_loss_sharing_ration" size="50" value="<?php echo $row['req_loss_sharing_ration']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>
<tr><td><label><b>5. Capital</b></label></td><td><input type="text" name="txt_req_captal" id="txt_req_captal"size="50" value="<?php echo $row['req_captal']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>
<tr><td><label><b>6. Interest On Capital </b></label></td><td><input type="text" name="txt_req_intrest_caf" id="txt_req_intrest_caf" size="50" value="<?php echo $row['req_intrest_caf']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>7. Other </b></label></td><td><input type="text" name="txt_req_other" id="txt_req_other" size="50" value="<?php echo $row['req_other']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>
<tr><td><label><b>Date Of Amendment </b></label></td><td><input type="text" name="txt_date_amendment" id="txt_date_amendment" size="40" value="<?php echo dateconvert($row['date_amendment']); ?>"> </td></tr>

<tr><td><label><b>Details To Be Amendment In The Partnership Deed </b></label></td><td><input type="text" name="txt_details_amendment_partnership_deed" id="txt_details_amendment_partnership_deed" size="50" value="<?php echo $row['details_amendment_partnership_deed']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>
<tr><td><label><b>Stamp Paper Registration Of Rs. </b></label></td><td><input type="text" name="txt_stamp_paper_regi" id="txt_stamp_paper_regi" size="50" value="<?php echo $row['stamp_paper_regi']; ?>"></td></tr>
<tr><td><label><b>Obtain Original Partnership Deed </b></label></td><td><input type="text" name="txt_original_partnership_deed" id="txt_original_partnership_deed" size="50" value="<?php echo $row['original_partnership_deed']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Profit Sharing Ratio of Partners </b></label></td><td><input type="text" name="txt_sharing_ratio_partner" id="txt_sharing_ratio_partner" size="50" value="<?php echo $row['sharing_ratio_partner']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr><td><label><b>Bank Account Operation</b></label></td><td><input type="radio" name="rdb_bank_account_operation" id="rdb_bank_account_operation" value="joint" <?php if($row['rdb_bank_account_oper']=='joint')  
{ ?> checked="checked" <?php } ?>>Joint&nbsp;&nbsp; &nbsp; 	&nbsp;&nbsp;<input type="radio" name="rdb_bank_account_operation" id="rdb_bank_account_operation" value="either_or_survivor" <?php if($row['rdb_bank_account_oper']=='either_or_survivor')  
{ ?> checked="checked" <?php } ?> >Either Or Survivour</td></tr>
<tr><td><label><b>Duration Of Partnership</b></label></td><td><input type="radio" name="rdb_duration_of_partnership" id="rdb_duration_of_partnership" value="at_will" <?php if($row['rdb_duration_of_partnership']=='at_will')  
{ ?> checked="checked" <?php } ?>>At Will &nbsp;&nbsp;<input type="radio" name="rdb_duration_of_partnership" id="rdb_duration_of_partnership" value="specific_duration" <?php if($row['rdb_duration_of_partnership']=='specific_duration')  
{ ?> checked="checked" <?php } ?> >Specific Duration</td></tr>
<tr><td colspan="2"><label><b><center>Form A To Be Signed By All The Partners And Notarized</center></label></b></td></tr>


<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>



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
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled"/>
</form>

<?php
include("complete_forms.php");
include("generic_create_task.php"); 
?>
<?php
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);
?>
</center>
</td></tr>
</table>

<table width="750">
<div id="error"></div>
<?php
include("generic_approve_authorize.php");
 

generic_approve_authorize('partnership_amendment','pa_no',$_POST['cmb_pa_no']);


?>
</table>
<table width="750">
<tr><td><center>
<?php

complete_forms('partnership_amendment','pa_no',$_POST['cmb_pa_no']);

?>
</center></td></tr>
</table>

<?php
}
?>


</body>
</html>