<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>SHOP ACT RENEWAL/ CHANGES </title>

</head>
<body>
<form name="frm_update_shop_act_renewal" action="#" method="post" id="frm_update_shop_act_renewal">

<?php
//print_r($_POST);
$sql = mysql_query("select * from shop_act_renewal where pr_no='$_POST[txt_pr_no_for_print]'");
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
<tr><td colspan="4"><h2><center>SHOP ACT RENEWAL/ CHANGES</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>SR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pr_no" id="txt_pr_no" size="10" value="<?php echo $row['pr_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
<tr><td><label><b>Name Of The Firm </b></label></td><td><input type="text" name="txt_name_of_firm" id="txt_name_of_firm" size="50" value="<?php echo $row['name_of_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rdb_constitution" id = "rdb_constitution"value="Proprietary" <?php if($row['rdb_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rdb_constitution" id="rdb_constitution" value="Partnership" <?php if($row['rdb_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rdb_constitution" id="rdb_constitution" value="Private Limited" <?php if($row['rdb_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td>
</tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value="<?php echo $row['address_of_business_place1']?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  value="<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50"  value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  value="<?php echo $row['address_of_business_place4']; ?>"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['city']?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code"  value="<?php echo $row['pin_code']?>"/></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" ></td></tr>
<tr><td><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" /></td></tr>
<tr style="display:none;"><td>Cust_code</td><td><input type="text" name="txt_cust_code" id="txt_cust_code" ></td></tr>

<tr><td><b>WHETHER</b></td><td>RENEWAL<input type="radio" id="rdb_whether_renewal_or_change" name="rdb_whether_renewal_or_change" value="RENEWAL" <?php if($row['whether_renewal_or_change']=='RENEWAL')  
{ ?> checked="checked" <?php } ?> />CHANGE<input type="radio" id="rdb_whether_renewal_or_change" name="rdb_whether_renewal_or_change" value="CHANGE" <?php if($row['whether_renewal_or_change']=='CHANGE')  
{ ?> checked="checked" <?php } ?>  /></td></tr>


<tr><td><b>CHANGE IN OWNERSHIP(IF ANY)</b></td><td>Yes<input type="radio" id="rdb_change_in_ownership" name="rdb_change_in_ownership" value="Yes" <?php if($row['change_in_ownership']=='Yes')  
{ ?> checked="checked" <?php } ?>  />No<input type="radio" id="rdb_change_in_ownership" name="rdb_change_in_ownership" value="No" <?php if($row['change_in_ownership']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_change_in_ownership" id="txt_change_in_ownership" value="<?php echo $row['change_in_ownership_info'] ?>" /></td></tr>

<tr><td><b>CHANGE IN BUSINESS OBJECT(IF ANY)</b></td><td>Yes<input type="radio" id="rdb_change_in_business" name="rdb_change_in_business" value="Yes" <?php if($row['change_in_business']=='Yes')  
{ ?> checked="checked" <?php } ?> />No<input type="radio" id="rdb_change_in_business" name="rdb_change_in_business" value="No" <?php if($row['change_in_business']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_change_in_business" id="txt_change_in_business" value="<?php echo $row['change_in_business_info']; ?>" /></td></tr>


<tr><td><b>IF ADDRESS CHANGE -WHETHER DOCUMENTS RECEIVED</b></td><td>
<input type="checkbox" id="chk_new_address_of_electricity_bill" name="chk_new_address_of_electricity_bill" value="new_address_of_electricity_bill" <?php if($row['new_address_of_electricity_bill']=='new_address_of_electricity_bill')  
{ ?> checked="checked" <?php } ?>/>NEW ADDRESS ELECTRICITY BILL <br />
<input type="checkbox" id="rdb_new_address_index_2" name="rdb_new_address_index_2" value="new_address_index_2" <?php if($row['new_address_index_2']=='new_address_index_2')  
{ ?> checked="checked" <?php } ?> />NEW ADDRESS INDEX 2 <br />
<input type="checkbox" id="rdb_new_address_rent_agreement" name="rdb_new_address_rent_agreement" value="new_address_rent_agreement" <?php if($row['new_address_rent_agreement']=='new_address_rent_agreement')  
{ ?> checked="checked" <?php } ?> />NEW ADDRESS RENT AGREEMENT <br />
<input type="checkbox" id="rdb_new_address_noc" name="rdb_new_address_noc" value="new_address_noc" <?php if($row['new_address_noc']=='new_address_noc')  
{ ?> checked="checked" <?php } ?> />NEW ADDRESS NOC <br />
</td></tr>

<tr><td><b>IF CHANGE IN OWNERSHIP  -WHETHER DOCUMENTS RECEIVED</b></td><td>
<input type="checkbox" id="chk_pan_of_copy" name="chk_pan_of_copy" value="pan_of_copy" <?php if($row['new_pan_of_copy']=='pan_of_copy')  
{ ?> checked="checked" <?php } ?>/>PAN CARD COPY <br />
<input type="checkbox" id="rdb_address_of_proff_change_person" name="rdb_address_of_proff_change_person" value="address_of_proff_change_person" <?php if($row['address_of_proff_change_person']=='address_of_proff_change_person')  
{ ?> checked="checked" <?php } ?> />ADDRESS  PROOF OF ADDITIONAL/ CHANGED PERSON<br />
</td></tr>




<tr style="display:none"><td><label><b>If Registration Of Partnership Is Late<br /> Then Penalty Of </b></label></td><td>Rs.<input type="text" name="txt_late_fee" id="txt_late_fee" size="20" value="<?php echo $row['late_fee']; ?>"> /-</td></tr>


<tr><td><label><b>Original Shop Act License</b></label></td><td><input type="radio" name="rd_original_shop_act_license" id ="rd_original_shop_act_license" value="yes" <?php if($row['original_shop_act_license']=='yes')  
{ ?> checked="checked" <?php } ?>/>RECIVED<input type="radio" name="rd_original_shop_act_license" id ="rd_original_shop_act_license" value="no" <?php if($row['original_shop_act_license']=='no')  
{ ?> checked="checked" <?php } ?>/>NOT RECIVED</td></tr>

<tr><td ><b>Period For Which Renewal Is To Be Done</b></td><td>F.Y <input type="text" name="txt_period_of_renewal1" id="txt_period_of_renewal1" size="10" value="<?php echo dateconvert($row['period_of_renewa1']); ?>"/> To <input type="text" name="txt_period_of_renewa2" id="txt_period_of_renewal2" size="10" value="<?php echo dateconvert($row['period_of_renewa2']); ?>"/> </td></tr>

<tr><td><label><b>Shop Act Registration No</b></label></td><td><input type="text" name="txt_shop_act_registration_no" id="txt_shop_act_registration_no" size="20" maxlength="20" value="<?php echo $row['shop_act_registration_no']; ?>"/></td></tr>


<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>P A N of Proprietor/Partnership/<br />Private Limited Company</b></label></td><td><input type="text" name="txt_pan_of_company" id="txt_pan_of_company" size="50" value="<?php echo $row['pan_of_company']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr><td><label><b>P A N of Owner Of Premises</b></label></td><td><input type="text" name="txt_pan_of_owner_of_premisis" id="txt_pan_of_owner_of_premisis" size="50" value="<?php echo $row['pan_of_owner_of_premisis']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr><tr>

<tr><td><label><b>Number Of Employees</b></label></td><td><input type="text" name="txt_number_of_employees" id="txt_number_of_employees" size="50" value="<?php echo $row['number_of_employees']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td></tr>

<tr><td><label><b>Change in Number Of Employees (If Any)</b></label></td><td><input type="radio" name="rd_change_in_number_of_employees" id ="rd_change_in_number_of_employees" value="yes" onclick="display_text(this.id)" <?php if($row['rd_change_in_number_of_employees']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_change_in_number_of_employees" id ="rd_change_in_number_of_employees" value="no" onclick="display_text(this.id)" <?php if($row['rd_change_in_number_of_employees']=='no')  
{ ?> checked="checked" <?php } ?>/>No <input type="text" name="txt_change_in_number_of_employees" id="txt_change_in_number_of_employees" size="30" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['change_in_number_of_employees']; ?>"></td></tr>

<tr><td><label><b>Change in Address (If Any)</b></label></td><td><input type="radio" name="rd_change_of_address" id ="rd_change_of_address" value="yes" onclick="display_text(this.id)" <?php if($row['rd_change_of_address']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_change_of_address" id ="rd_change_of_address" value="no" onclick="display_text(this.id)" <?php if($row['rd_change_of_address']=='no')  
{ ?> checked="checked" <?php } ?>/>No <input type="text" name="txt_change_of_address" id="txt_change_of_address" size="30" onkeyup="validatetxtbox(this.id);"  value="<?php echo $row['change_of_address']; ?>"></td></tr>

<tr><td><label><b>Is there any Additional Place of Business or Branch</b></label></td><td><input type="radio" name="rd_business_branch" id ="rd_business_branch" value="yes" onclick="display_text(this.id)" <?php if($row['rd_business_branch']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_business_branch" id ="rd_business_branch" value="no" onclick="display_text(this.id)" <?php if($row['rd_business_branch']=='no')  
{ ?> checked="checked" <?php } ?>/>No <input type="text" name="txt_business_branch" id="txt_business_branch" size="30" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['business_branch']; ?>"></td></tr>


<tr><td><label><b>Amount Received Rs:</b></label><input type="text" name="txt_amount_recieved" id="txt_amount_recieved" size="20" value="<?php echo $row['amount_recieved']; ?>"></td><td><b>Date </b><input type="text" name="txt_amount_recieved_date" id="txt_amount_recieved_date" size="30" value="<?php echo dateconvert($row['amount_recieved_date']); ?>"/> </td></tr>

<tr><td><label><b>Certificate Received On </b></label></td><td><input type="text" name="txt_certificate_recieved_on" id="txt_certificate_recieved_on" size="10" value="<?php echo dateconvert($row['certificate_recieved_on']); ?>"/></td></tr>

<tr><td><label><b>Other</label></b></td><td><input type="text" name="txt_other" id="txt_other" size="50" value="<?php echo $row['other']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>

<tr><td><label><b>Prepared By</b></label></td>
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


<tr><td><label><b>Work Done By</b></label></td>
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
</form>

<?php
}
?>


</body>
</html>