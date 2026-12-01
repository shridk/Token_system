<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>PROFESSION TAX CANCELLATION</title>



   
<form name="frm_update_profession_tax_cancellation" action="#" method="post" id="frm_update_profession_tax_cancellation">

<?php
$sql = mysql_query("select * from profession_tax_cancellation where ptc_no='$_POST[txt_ptc_no_for_report]'");
while($row = mysql_fetch_assoc($sql))
{
?>
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>PROFESSION TAX CANCELLATION</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PTC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ptc_no" id="txt_ptc_no" size="10" value="<?php echo $row['ptc_no']; ?>"/>

<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y'); ?>"/>

<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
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

<tr><td><label><b>Name Of The Firm </b></label></td><td><input type="text" name="txt_name_firm" id="txt_name_firm" size="50" value="<?php echo $row['name_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" /></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['radio_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['radio_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id = "rd_constitution" value="Private Limited" <?php if($row['radio_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_authorised_signatory" id="txt_name_authorised_signatory" size="50" value="<?php echo $row['name_authorised_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onKeyUp="validatetxtbox(this.id);" value="<?php echo $row['address_of_business_place1']; ?>"  maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"  value="<?php echo $row['pan_no']; ?>" /></td></tr>

<tr><td width="345"><b>Whether Director Is Continuing With His Own Profession Tax Registration Number</b></td><td><b>Yes</b><input type="radio" name="rdb_prof_tax_reg_no" id="rdb_prof_tax_reg_no" value="Yes" <?php if($row['prof_tax_reg_no']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_prof_tax_reg_no" id="rdb_prof_tax_reg_no" value="No" <?php if($row['prof_tax_reg_no']=='No')  
{ ?> checked="checked" <?php } ?> /></td></tr>
<tr><td><b>Whether Closure Of Shop Act</b></td><td><b>Done</b><input type="radio" name="rdb_closure_of_shop_act" id="rdb_closure_of_shop_act" value="Done" <?php if($row['closure_of_shop_act']=='Done')  
{ ?> checked="checked" <?php } ?> /><b>Not</b><input type="radio" name="rdb_closure_of_shop_act" id="rdb_closure_of_shop_act" value="Not" <?php if($row['closure_of_shop_act']=='Not')  
{ ?> checked="checked" <?php } ?> /></td></tr>

<tr><td><label><b>If Late For Cancellation Then Interest/Penalty Of Rs.</b></label></td><td><input type="text" name="txt_late_cancellation_interst" id="txt_late_cancellation_interst" size="50" value="<?php echo $row['late_cancellation_interst']; ?>"></td></tr>

<tr><td><label><b>Reason For Cancellation</b></label></td><td><input type="checkbox" name="cross_65_year_age" id="cross_65_year_age" value="crossing 65 year of age" <?php if($row['cross_65_year_age']=='crossing 65 year of age')  
{ ?> checked="checked" <?php } ?>/>Crossing 65 Year Of Age<br /><input type="checkbox" name="close_bussiness_activity" id="close_bussiness_activity" value="close bussiness activity" <?php if($row['close_bussiness_activity']=='close bussiness activity')  
{ ?> checked="checked" <?php } ?>/>Closing Down Of Business Activity<br /><input type="checkbox" name="any_other_reasion" id="any_other_reasion" value="any other reasion" onchange="displayothertext()" <?php if($row['any_other_reasion']=='any other reasion')  
{ ?> checked="checked" <?php } ?>/>Any Other Reason <input type="text" name="txt_other_reson_details" id="txt_other_reson_details" size="25" value="<?php echo $row['other_reson_details']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"><br/></td></tr>

<tr><td><label><b>Obtain Original Certificate Of Registration</b></label></td><td><input type="radio" name="rd_original_registration" id ="rd_original_registration" value="yes" <?php if($row['original_registration']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_original_registration" id ="rd_original_registration" value="no" <?php if($row['original_registration']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>


<tr><td><label><b>Proof Showing Reason For Cancellation Of Registration</b></label></td><td><input type="radio" name="rd_reasion_cancellation_of_registration" id ="rd_reasion_cancellation_of_registration" onchange="display_text(id);" value="recived" <?php if($row['upload_file']=='recived')  
{ ?> checked="checked" <?php } ?>/>Recived<input type="radio" name="rd_reasion_cancellation_of_registration" id ="rd_reasion_cancellation_of_registration" value="not recived" onchange="display_text(id);" <?php if($row['upload_file']=='not recived')  
{ ?> checked="checked" <?php } ?>/>Not Recived&nbsp;&nbsp;<input type="text" name="txt_reasion_cancellation_of_registration" id="txt_reasion_cancellation_of_registration" size="20" value="<?php echo $row['reasion_cancellation_of_registration']; ?>" ></td></tr>




<tr><td><label><b>Type Of Registration </b></label></td><td><input type="radio" name="radio_type_registration" id ="radio_type_registration" value="e c" <?php if($row['radio_type_registration']=='e c')  
{ ?> checked="checked" <?php } ?>/>E.C<input type="radio" name="radio_type_registration" id ="radio_type_registration" value="r c" <?php if($row['radio_type_registration']=='r c')  
{ ?> checked="checked" <?php } ?>/>R.C<input type="radio" name="radio_type_registration" id ="radio_type_registration" value="both" <?php if($row['radio_type_registration']=='both')  
{ ?> checked="checked" <?php } ?>/>BOTH</td></tr>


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


<table width="750">
<td id="bt_create_task" style="display:none" colspan="2"><center><input type="button" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" />
</form>
<?php
include("generic_create_task.php"); 
?>
<?php
generic_create_task('profession_tax_cancellation','ptc_no','Form',$_POST['cmb_ptc_no']);
?>
</center>
</td></tr>
</table>

<table width="750">

<?php
include("generic_approve_authorize.php");
include("complete_forms.php"); 

generic_approve_authorize('profession_tax_cancellation','ptc_no',$_POST['cmb_ptc_no']);


?>
</table>

<tr><td><center>
<?php
complete_forms('profession_tax_cancellation','ptc_no',$_POST['cmb_ptc_no']);
?>
</center></td></tr>


<?php
}
?>

</body>
</html>