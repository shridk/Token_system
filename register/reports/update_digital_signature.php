	
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>DIGITAL SIGNATURE</title>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>
</head>
<body>

<form name="frm_update_digital_signature" action="../reports/update_digital_signature.php" target="_blank" method="post" id="frm_update_digital_signature">

<input type="text" id="cmb_ds_no" name="cmb_ds_no" value="<?php echo $_POST['cmb_ds_no']; ?>" style="display:none" />
<?php
$sql = mysql_query("select * from digital_signature where ds_no='$_POST[cmb_ds_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['ds_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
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

<?php
/*$sql = mysql_query("select * from digital_signature where ds_no='$_POST[cmb_ds_no]'");
while($row = mysql_fetch_assoc($sql))
{*/
?>
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>DIGITAL SIGNATURE</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>DS No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ds_no" id="txt_ds_no" size="10"  value="<?php echo $row['ds_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no"  style="width:100px">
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
	<?php
	/*echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	*/
	?>
	
	
</td>
</tr>


<tr style="display:none"><td> <b>Previous Token And Date</b></td><td colspan="6">

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[ds_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".$r_form_token_date['date'];
	  echo "</td></tr>";
	  }
	}
?>
</table></td></tr>
<tr><td><label><b>Name </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" value="<?php echo $row['name']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year'];?>" /></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_1" id="txt_address_1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_1']; ?>"></td></tr>
<tr><td><input type="text" name = "txt_address_2" id = "txt_address_2" size = "50" value="<?php echo $row['address_2']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_3" id = "txt_address_3" size = "50" value="<?php echo $row['address_3']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_4" id = "txt_address_4" size = "50" value="<?php echo $row['address_4']; ?>"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city']; ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['pin_code']; ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state']; ?>"></td></tr>



<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" value = "<?php echo $row['pan_number'];?>"/></td></tr>

<tr><td><label><b>Name Of Father </b></label></td><td><input type="text" name="txt_name_father" id="txt_name_father" size="50" value="<?php echo $row['name_father']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Date Of Birth</b></label></td><td><input type="text" name="txt_date_birth" id="txt_date_birth" size="20" value="<?php echo dateconvert($row['date_birth']); ?>" ></td></tr>

<tr><td><label><b>Proof Of Address</b></label></td><td><input type="checkbox" name="election_card" id="election_card" value="yes" <?php if($row['election_card']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card <br /><input type="checkbox" name="latest_electricity_bill" id="latest_electricity_bill" value="yes" <?php if($row['latest_electricity_bill']=='yes')  
{ ?> checked="checked" <?php } ?>/>Latest Electricity Bill<br /><input type="checkbox" name="passport" id="passport" value="yes" <?php if($row['passport']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport<br /><input type="checkbox" name="bank_account_passport" id="bank_account_passport" value="yes" <?php if($row['bank_account_passport']=='yes')  
{ ?> checked="checked" <?php } ?>/>Bank Account Passport With <br /> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Main Page And Transaction Page

<input type="checkbox" style="display:none" name="main_page_transaction_page" id="main_page_transaction_page" value="yes" <?php if($row['main_page_transaction_page']=='yes')  
{ ?> checked="checked" <?php } ?>/>

<br /><input type="checkbox" name="other" id="other" value="yes" onchange="displayothertext()" <?php if($row['other']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other" id="txt_other" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['txt_other']; ?>"/></td></tr>

<tr><td><label><b>Proof Of ID(Pan Card)</b></label></td><td><input type="radio" name="radio_proof_id" id ="radio_proof_id" value="yes" <?php if($row['radio_proof_id']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="radio_proof_id" id ="radio_proof_id" value="no" <?php if($row['radio_proof_id']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Passport Size Two Colour Photographs Of Signatory</b></label></td><td><input type="radio" name="radio_photographs_signatory" id ="radio_photographs_signatory" value="received" <?php if($row['radio_photographs_signatory']=='received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="radio_photographs_signatory" id ="radio_photographs_signatory" value="not received" <?php if($row['radio_photographs_signatory']=='not received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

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
while($row_emp_work_done_by = mysql_fetch_array($result)) 
{
echo "<option value='$row_emp_work_done_by[emp_no]'>$row_emp_work_done_by[emp_name]</option>";
}

?>
</select></td></tr>
</table>

<!--<center><input type="button" name="btn_digital_signature" id="btn_digital_signature" value="Update" onclick="update_digital_signature()"  /></center>-->


<?php
}
?>


</table>
</form>


</body>
</html>
