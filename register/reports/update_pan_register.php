<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>PAN REGISTER</title>
</head>
<body>
<form name="frm_update_pan_register" action="#" method="post" id="frm_update_pan_register">
<?php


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
	
	
$sql = mysql_query("select * from pan_register where pr_no='$_POST[cmb_pr_no]'");
$row = mysql_fetch_assoc($sql);
{
$code = $row['pr_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>PAN Register</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pr_no" id="txt_pr_no" size="10"  disabled="disabled" value="<?php echo $row['pr_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y'); ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>

<!--    <option value="<?php /*echo $row['token_no'];*/ ?>" selected="selected" ><?php /*echo $row['token_no'];*/ ?></option>
-->	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	*/
	?>
	<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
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
<tr><td><label><b>Name </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50"  value="<?php echo $row['name']; ?>"></td></tr>
<tr><td><label><b>Name of Father</b></label></td><td><input type="text" name="txt_name_of_father" id="txt_name_of_father" size="50"  value="<?php echo $row['name_of_father']; ?>"></td></tr>
<tr><td><label><b>Date of Birth </b></label></td><td><input type="text" name="txt_date_of_birth" id="txt_date_of_birth" size="20"  value="<?php echo dateconvert($row['date_of_birth']);?>"></td></tr>


<tr><td rowspan="4"><b>Address</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value="<?php echo $row['address_of_business_place1'];?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2'];?>"  /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3'];?>"  /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4'];?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city'];?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state'];?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode'];?>" /></td></tr>
<tr style="display:none"><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"value="<?php echo $row['pan_number'];?>"/></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year'];?>" /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code"  value="<?php echo $row['cust_code'];?>"/></td></tr>

<tr><td><b>Address Of Communication</b></td><td><input type="text" name="txt_address_of_communication" id="txt_address_of_communication" size="50" value="<?php echo $row['address_of_communication'];?>" /></td></tr>



<tr><td><label><b>Proof Of Address</b></label></td><td><input type="checkbox" name="ration_card" id="ration_card" value="yes" <?php if($row['ration_card']=='yes')  
{ ?> checked="checked" <?php } ?>/>Ration Card <br /><input type="checkbox" name="election_card" id="election_card" value="yes" <?php if($row['election_card']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card <br /><input type="checkbox" name="passport" id="passport" value="yes" <?php if($row['passport']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport<br /><input type="checkbox" name="bank_account_passbook" id="bank_account_passbook" value="yes" <?php if($row['bank_account_passbook']=='yes')  
{ ?> checked="checked" <?php } ?>/>Bank Account Passbook<br /><input type="checkbox" name="main_page_transaction_page" id="main_page_transaction_page" value="yes" <?php if($row['main_page_transaction_page']=='yes')  
{ ?> checked="checked" <?php } ?>/>Main Page And Transaction Page </td></tr>
<tr><td><label><b>Photo</b></label></td><td><input type="radio" name="rd_photo" id="rd_photo" value="recieved" <?php if($row['photo']=='recieved')  
{ ?> checked="checked" <?php } ?> /> Received&nbsp;&nbsp;<input type="radio" name="rd_photo" id="rd_photo" value="not recieved" <?php if($row['photo']=='not recieved')  
{ ?> checked="checked" <?php } ?> />Not Received</td></td>

<tr><td><label><b>Proof of Date of Birth</b></label></td><td><input type="text" name="txt_proof_of_date_of_birth" id="txt_proof_of_date_of_birth" size="50" value="<?php echo $row['proof_of_date_of_birth'];?>"></td></tr>

<tr><td><label><b>In case of Partnership Firm :- Deed of Partnership</b></label></td><td><input type="radio" name="rd_deed_of_partnership" id="rd_deed_of_partnership" value="yes" <?php if($row['deed_of_partnership']=='yes')  
{ ?> checked="checked" <?php } ?> >Yes <input type="radio" name="rd_deed_of_partnership" id="rd_deed_of_partnership" value="no" <?php if($row['deed_of_partnership']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>In case of Private Limited Company :- Certificate Of Incorporation</b></label></td><td><input type="radio" name="rd_certificate_of_incorporation" id="rd_certificate_of_incorporation" value="yes"  <?php if($row['certificate_of_incorporation']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes <input type="radio" name="rd_certificate_of_incorporation" id="rd_certificate_of_incorporation" value="no" <?php if($row['certificate_of_incorporation']=='no')  
{ ?> checked="checked" <?php } ?> >No</td></tr>

<tr style="display:none"><td><label><b>In case of Trust  </b></label></td><td><input type="radio" name="rd_trust" id="rd_trust" value="yes" <?php if($row['trust']=='yes')  
{ ?> checked="checked" <?php } ?> >Yes <input type="radio" name="rd_trust" id="rd_trust" value="no" <?php if($row['trust']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>


<tr><td><label><b>In case of Trust Deed And Registration Certificate</b></label></td><td><input type="radio" name="rd_trust_deed_and_registration_certificate" id="rd_trust_deed_and_registration_certificate" value="yes"  <?php if($row['trust_deed_and_registration_certificate']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes <input type="radio" name="rd_trust_deed_and_registration_certificate" id="rd_trust_deed_and_registration_certificate" value="no" <?php if($row['trust_deed_and_registration_certificate']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>In case of Society :- Society Registration Certificate</b></label></td><td><input type="radio" name="rd_society_registration_certificate" id="rd_society_registration_certificate" value="yes" <?php if($row['society_registration_certificate']=='yes')  
{ ?> checked="checked" <?php } ?> />Yes <input type="radio" name="rd_society_registration_certificate" id="rd_society_registration_certificate" value="no" <?php if($row['society_registration_certificate']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>In case of AOP :- Deed Of Association Of Persons</b></label></td><td><input type="radio" name="rd_deed_of_association_of_persons" id="rd_deed_of_association_of_persons" value="yes"  <?php if($row['deed_of_association_of_persons']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes <input type="radio" name="rd_deed_of_association_of_persons" id="rd_deed_of_association_of_persons" value="no" <?php if($row['deed_of_association_of_persons']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>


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
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>
</select></td></tr>
</table>
<?php } ?>
<div id="error"></div>
</form>
</body>
</html>
