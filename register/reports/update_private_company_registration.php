<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>PRIVATE LIMITED COMPANY REGISTRATION</title>

</head>
<body>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>


<form name="frm_update_private_company_registration" action="#" method="post" id="frm_update_private_company_registration">

<?php
$sql = mysql_query("select * from private_limited_company_regi where plcr_no='$_POST[cmb_plcr_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['plcr_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>
<?php
/*$sql = mysql_query("select * from private_limited_company_regi where plcr_no='$_POST[cmb_plcr_no]'");
while($row = mysql_fetch_assoc($sql))
{*/
?>

<table align="center" border="2" width="750">
<tr><td colspan="2"><center><h2><center>PRIVATE LIMITED COMPANY REGISTRATION</center></h2></center></td></tr>
<tr><td colspan="2" align="center"><label><b>PLCR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_plcr_no" id="txt_plcr_no" size="10" value="<?php echo $row['plcr_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"  />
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

<?php
/*$sq_form_token = mysql_query("select * from forms_token where form_id='$row[plcr_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".$r_form_token_date['date'];
	  echo "</td></tr>";
	  }
	}*/
?>

<tr><td><label><b>Proposed Name Of The Company <br />(Name Should Be Related To The Nature Of Business)</b></label></td><td><input type="text" name="txt_proposed_name_of_company" id = "txt_proposed_name_of_company" size="50" value="<?php echo $row['proposed_name_of_company']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50" ></td></tr>

<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"/> </td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" value = "<?php echo $row['pan_number']; ?>"/></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="200" value="<?php echo $row['address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" value="<?php echo $row['address_of_business_place2'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" value="<?php echo $row['address_of_business_place3'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" value="<?php echo $row['address_of_business_place4'] ?>" /></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city'] ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state'] ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['pin_code'] ?>"></td></tr>



<tr><td rowspan="4"><label><b>Near Police Station Address </b></label></td><td><input type="text" name="txt_near_police_station_address1" id="txt_near_police_station_address1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['near_police_station_address1'] ?>"></td></tr>
<tr><td><input type="text" name = "txt_near_police_station_address2" id = "txt_near_police_station_address2" size = "50" value="<?php echo $row['near_police_station_address2'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_near_police_station_address3" id = "txt_near_police_station_address3" size = "50" value="<?php echo $row['near_police_station_address3'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_near_police_station_address4" id = "txt_near_police_station_address4" size = "50" value="<?php echo $row['near_police_station_address4'] ?>"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_near_police_station_city" id="txt_near_police_station_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['near_police_station_city'] ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_near_police_station_state" id="txt_near_police_station_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['near_police_station_state'] ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_near_police_station_pin_code" id="txt_near_police_station_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['near_police_station_pin_code'] ?>"></td></tr>

<tr><td width="380"><label><b><center>Alternative Names Of Company</center></b></label></td><td><b><center>Reasons</center></b></td></tr>
<tr><td><input type="text" name="txt_alternative_name_company1" id="txt_alternative_name_company1"  size="50"  onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['alternative_name_company1'] ?>"/></td><td><input type="text" name="txt_alternative_name_company1_reason" id="txt_alternative_name_company1_reason" size="50" onkeyup="validatetxtbox(this.id);"    maxlength ="50" value="<?php echo $row['alternative_name_company1_reason'] ?>"></td></tr>
<tr><td><input type="text" name = "txt_alternative_name_company2" id = "txt_alternative_name_company2" size = "50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['alternative_name_company2'] ?>"/></td>
<td><input type="text" name="txt_alternative_name_company1_reason" id="txt_alternative_name_company2_reason" size="50" onkeyup="validatetxtbox(this.id);"    maxlength ="50" value="<?php echo $row['alternative_name_company2_reason'] ?>"></td>
</tr>
<tr><td><input type="text" name = "txt_alternative_name_company3" id = "txt_alternative_name_company3" size = "50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['alternative_name_company3'] ?>"/></td>
<td><input type="text" name="txt_alternative_name_company1_reason" id="txt_alternative_name_company3_reason" size="50" onkeyup="validatetxtbox(this.id);"    maxlength ="50" value="<?php echo $row['alternative_name_company3_reason'] ?>"></td></tr>
<tr><td><input type="text" name = "txt_alternative_name_company4" id = "txt_alternative_name_company4" size = "50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['alternative_name_company4'] ?>"/></td>
<td><input type="text" name="txt_alternative_name_company1_reason" id="txt_alternative_name_company4_reason" size="50" onkeyup="validatetxtbox(this.id);"    maxlength ="50" value="<?php echo $row['alternative_name_company4_reason'] ?>"></td></tr>
<tr><td><input type="text" name = "txt_alternative_name_company5" id = "txt_alternative_name_company5" size = "50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['alternative_name_company5'] ?>"/></td>
<td><input type="text" name="txt_alternative_name_company1_reason" id="txt_alternative_name_company5_reason" size="50" onkeyup="validatetxtbox(this.id);"    maxlength ="50" value="<?php echo $row['alternative_name_company5_reason'] ?>"></td></tr>

<tr><td><label><b>Number Of Directors</b></label></td><td><input type="text" name="txt_number_of_directors" id="txt_number_of_directors" size="50" value="<?php echo $row['number_of_directors']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td></tr>


<tr><td><label><b>Main Object Of The Proposed Company<font color="#FF0000">*</font></b></label></td><td>
<textarea name="txt_main_obj_pro_company" id="txt_main_obj_pro_company"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38" ><?php echo $row['main_obj_pro_company']; ?></textarea>
</td></tr>

<!-------------------------------------------------------->

<tr><td width="380"><label><b>Type of Company</b></label></td><td><select  name="cmb_type_of_company" id="cmb_type_of_company" >
<?php echo "<option value = '$row[type_of_company]' >$row[type_of_company]</option>";?>
<option>Section 25 company-If yes-Section 25 license number</option><option>Part IX Company</option><option>Part IX Company</option><option>Producer (Part IXA) Company</option></select></td></tr>

<tr><td width="380"><label><b>Whether company is public or private</b></label></td><td><b>Public</b><input type="radio" name="rdb_public_private" id="rdb_public_private" value="Public" <?php if($row['public_private']=='Public')  
{ ?> checked="checked" <?php } ?> /><b>Private</b><input type="radio" name="rdb_public_private" id="rdb_public_private" value="Private" <?php if($row['public_private']=='Private')  
{ ?> checked="checked" <?php } ?> /></td></tr>

<tr><td width="380"><label><b>Category of Company </b></label></td><td><select  name="cmb_category_of_company" id="cmb_category_of_company" >
<?php echo "<option value = '$row[category_of_company]' >$row[category_of_company]</option>";?>
<option>Unlimited Company</option><option>Limited By Shares</option><option>Limited By Guarantee</option></select></td></tr>

<tr><td width="380"><label><b>Sub Category </b></label></td><td><select  name="cmb_sub_category_of_company" id="cmb_sub_category_of_company" >
<?php echo "<option value = '$row[sub_category_of_company]' >$row[sub_category_of_company]</option>";?>
<option>Union Government Company</option><option>State Government Company</option><option>Indian Non-Government Company</option><option>Subsidiary of Foreign Company</option><option>Guarantee and Association Company</option></select></td></tr>

<tr><td width="380"><label><b>Other Objects of the Business</b></label></td><td><input type="text" name="txt_other_objects_of_the_businiess" id="txt_other_objects_of_the_businiess" maxlength="200" size="40"  value="<?php echo $row['other_objects_of_the_businiess']; ?>" /></td></tr>

<tr><td width="380"><label><b>Paid Up Capital of Company</b></label></td><td><input type="text" name="txt_paid_up_capital_of_company" id="txt_paid_up_capital_of_company" maxlength="100" size="40" value="<?php echo $row['paid_up_capital_of_company']; ?>" /></td></tr>

<tr><td width="380"><label><b>Face Value Per Share</b></label></td><td><input type="text" name="txt_face_value_per_share" id="txt_face_value_per_share" maxlength="100" size="40" value="<?php echo $row['face_value_per_share']; ?>" /></td></tr>

<!------------------------------------------------------>


<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of All Directors</b></td></tr>
<tr><td><b>If Owned</b></td><td><input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes" <?php if($row['electricity_bill_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned" id="muncipal_tax_reciept_owned" value="yes" <?php if($row['muncipal_tax_reciept_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned" id="passport_owned" value="yes" <?php if($row['passport_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned" id="driving_license_owned" value="yes" <?php if($row['driving_license_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="election_card_owned" id="election_card_owned" value="yes" <?php if($row['election_card_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card<br /><input type="checkbox" name="other_owned" id="other_owned" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned" id="txt_other_owned" size="20" value="<?php echo $row['txt_other_owned']; ?>"/></td></tr>


<tr><td><b>If Rented</b></td><td><input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes" <?php if($row['electricity_bill_rented']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented" id="muncipal_tax_reciept_rented" value="yes" <?php if($row['muncipal_tax_reciept_rented']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes" <?php if($row['certificate_rented']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement Owners No <br />Objection Certification(Registered Or Notarized)<br /><input type="checkbox" name="other_rented" id="other_rented" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_rented" id="txt_other_rented" size="20" value="<?php echo $row['txt_other_rented']; ?>"/></td></tr>


<tr><td><label><b>Nature Of Business</b></label></td><td>
<textarea name="txt_nature_of_bussiness" id="txt_nature_of_bussiness"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38"><?php echo $row['nature_of_bussiness']; ?></textarea>
</td></tr>


<tr><td><label><b>Estimated Charges<br />(Including Out Of Pocket Expense And Govt. Fees)</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>Proposed Authorized Share Capital</b></label></td><td><input type="text" name="txt_pro_autho_capital" id="txt_pro_autho_capital" size="50" value="<?php echo $row['pro_autho_capital']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>


<tr><td><label><b>P A N of All Directors</b></label></td><td><input type="radio" name="rd_pan_of_all_directors" id ="rd_pan_of_all_directors" value="recived" <?php if($row['pan_of_all_directors']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_pan_of_all_directors" id ="rd_pan_of_all_directors" value="not recived" <?php if($row['pan_of_all_directors']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>


<tr><td><label><b>Passport Size Two Colour Photographs Of Directors</b></label></td><td><input type="radio" name="radio_photographs_directors" id ="radio_photographs_directors" value="recived" <?php if($row['radio_photographs_directors']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Recived</b><input type="radio" name="radio_photographs_directors" id ="radio_photographs_directors" value="not recived"/ <?php if($row['radio_photographs_directors']=='not recived')  
{ ?> checked="checked" <?php } ?> /><b>Not Recived</b></td></tr>

<tr><td><label><b>Director Share</b></label></td><td><input type="radio" name="rd_director_share" id ="rd_director_share" value="yes" onclick="display_text(this.id)"<?php if($row['director_share']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_director_share" id ="rd_director_share" value="no" onclick="display_text(this.id)" <?php if($row['director_share']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b><input type="text" name="txt_director_share_text" id ="txt_director_share_text" size="25"  value="<?php echo $row['director_share_text']; ?>"/> <b>%</b></td></tr>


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


<!--<center><input type="button" name="btn_update_private_limited_company_regi" id="btn_update_private_limited_company_regi" value="Update" onclick="update_private_limited_company_regi()"   /></center>
</td></tr>-->
</td></tr>
</table>


<?php
}
?>
</form>
</body>
</html>