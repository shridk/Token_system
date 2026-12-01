
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Shop Act Cancellation</title>
<form name="frm_update_shop_act_cancellaton" action="#" method="post" id="frm_update_shop_act_cancellaton">

<?php
$sql = mysql_query("select * from shop_act_cancellation where sac_no='$_POST[txt_sac_no_for_report]'");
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
<table align="center" width="750" border="1">
<tr><td colspan="4"><h2><center>Shop Act Cancellation </center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>SAC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_sac_no" id="txt_sac_no" size="10"  value="<?php echo $row['sac_no']; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>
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
<tr><td width="320"><label><b>Name Of The Firm</b></label></td><td><input type="text" name="txt_name_of_firm" id="txt_name_of_firm" size="50" value="<?php echo $row['name_of_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rdb_constitution" id = "rdb_constitution" value="proprietary" <?php if($row['rdb_constitution']=='partnership')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rdb_constitution"  id = "rdb_constitution" value="partnership" <?php if($row['rdb_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rdb_constitution" id = "rdb_constitution" value="private_limited" <?php if($row['rdb_constitution']=='private_limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td>
</tr>
<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="50" value="<?php echo $row['name_of_authorised_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value="<?php echo $row['address_of_business_place1']?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  value="<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50"  value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  value="<?php echo $row['address_of_business_place4']; ?>"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['city']?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode"  value="<?php echo $row['pin_code']?>"/></td></tr>

<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"  value="<?php echo $row['pan_number']?>" ></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year"   value="<?php echo $row['year']?>" /></td></tr>
<tr style="display:none;"><td>Cust_code</td><td><input type="text" name="txt_cust_code" id="txt_cust_code"  value="<?php echo $row['cust_code']?>"  ></td></tr>


<tr><td><b>Renewal Validity</b></td><td>F.Y <input type="text" name="txt_renewal_validity1" id="txt_renewal_validity1" size="15" value="<?php echo dateconvert($row['renewal_validity1'])?>" disabled="disabled"/> To <input type="text" name="txt_renewal_validity2" id="txt_renewal_validity2" size="15" value="<?php echo dateconvert($row['renewal_validity2'])?>" disabled="disabled"/> </td></tr>

<tr style="display:none;"><td width="380"><label><b>If Registration is late then Penalty of Rs.</b></label></td><td><input type="text" name="txt_penalty" id="txt_penalty" size="50" value="<?php echo $row['penalty']; ?>" /></td></tr>


<tr><td><label><b>Original Shop Act License</b></label></td><td><input type="radio" name="rd_original_shop_act_license" id ="rd_original_shop_act_license" value="yes" <?php if($row['original_shop_act_license']=='yes')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_original_shop_act_license" id ="rd_original_shop_act_license" value="no" <?php if($row['original_shop_act_license']=='no')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Shop Act Registration No</b></label></td><td><input type="text" name="txt_shop_act_registration_no" id="txt_shop_act_registration_no" size="20" maxlength="20" value="<?php echo $row['shop_act_registration_no']; ?>"/></td></tr>

<tr><td><label><b>Application In Writing For Cancellation</b></label></td><td><input type="radio" name="rdb_application_in_writing_for_cancellation" id ="rdb_application_in_writing_for_cancellation" value="yes" <?php if($row['application_in_writing_for_cancellation']=='yes')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rdb_application_in_writing_for_cancellation" id ="rdb_application_in_writing_for_cancellation" value="no"  <?php if($row['application_in_writing_for_cancellation']=='no')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr style="display:none;"><td><label><b>Since When Cancellation Is To Be Done</b></label></td><td><input type="text" name="txt_since_when_cancellation_to_be_done" id="txt_since_when_cancellation_to_be_done" size="30" value="<?php echo $row['since_when_cancellation_to_be_done']; ?>"/></td>
</tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>
<tr><td><label><b>Any Shop Act Dues Upto Cancellation Date</b><br />(Including Interest & Penalty)</label></td><td><input type="text" name="txt_any_shop_act_dues_upto_cancellation_date" id="txt_any_shop_act_dues_upto_cancellation_date" size="20" value="<?php echo $row['any_shop_act_dues_upto_cancellation_date']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>
<tr><td><label><b>Amount Received</b></label></td><td><input type="text" name="txt_amount_recieved" id="txt_amount_recieved" size="20" value="<?php echo $row['amount_recieved']; ?>"></td></tr>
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

<?php
}
?>
</form>
</body>
</html>
