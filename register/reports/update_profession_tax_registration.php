
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>



    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Profession Tax Registration</title>



   
<form name="frm_profession_tax_registration" action="#" method="post" id="frm_profession_tax_registration">
<?php
$cmb_ptr_no = $_POST['txt_ptr_no_for_report'];
$sq = mysql_query("select * from profession_tax_registration where ptr_no='$cmb_ptr_no'");
$row = mysql_fetch_assoc($sq);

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
<tr><td colspan="4"><h2><center>PROFESSION TAX REGISTRATION</center></h2>
</td></tr>
<tr><td colspan="2" align="center"><label><b>CR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ptr_no" id="txt_ptr_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20"  value="<?php echo $row['ptr_no'] ?>" />

<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y') ?>"/>

<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px">
    <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
	<?php
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	
	?>
	</select>
	
</td>
</tr>


<tr style="display:none"><td><b>Upload Document</b></td><td>\forms_doc <input type="text" id="txt_upload_file" name="txt_upload_file" value="<?php echo $row['upload_file']; ?>"/></td></tr>
<tr><td><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>
<tr><td width="325"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_no'] ?>"  /></td></tr>
<tr><td><label><b>If Registration Of Partnership Firm Is Late<br /> Then A Penalty Of Rs.<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_late_fee" id = "txt_late_fee" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['late_fee'] ?>"></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"  <?php if($row['constitution']=='Proprietary'){ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place" id="txt_address_of_business_place" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_of_business_place2'] ?>"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_of_business_place3'] ?>"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_of_business_place4'] ?>"></td></tr>
<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city'] ?>"></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state'] ?>"></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['pincode'] ?>"></td></tr>


<tr><td><label><b>Type Of Registration</b></label></td><td><input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="E.C"  <?php if($row['type_of_registration']=='E.C'){ ?> checked="checked" <?php } ?>/>E.C<input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="R.C"  <?php if($row['type_of_registration']=='R.C'){ ?> checked="checked" <?php } ?>/>R.C<input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Both"  <?php if($row['type_of_registration']=='Both'){ ?> checked="checked" <?php } ?>/>Both</td></tr>

<tr><td width="325"><b>PAN Card</b></td><td><input type="radio" name="rdb_pan_card_no" id="rdb_pan_card_no" value="Received"  <?php if($row['pan_card_no']=='Received')  
{ ?> checked="checked" <?php } ?> />Received<input type="radio" name="rdb_pan_card_no" id="rdb_pan_card_no" value="Not Received" <?php if($row['pan_card_no']=='Not Received')  
{ ?> checked="checked" <?php } ?>  />Not Received</td></tr>

<tr><td><b>Nature Of Business</b></td><td><input type="text" name="txt_nature_of_business" id="txt_nature_of_business" value="<?php echo $row['nature_of_business'] ?>"  /></td></tr>


<tr><td><b>No.Of Employee</b></td><td><input type="text" name="txt_no_of_employee" id="txt_no_of_employee"  value="<?php echo $row['no_of_employee'] ?>"   /></td></tr>

<tr id="where_for" ><td colspan="2"><center><input type="radio" name="rdb_company_then" value="Wheter of company" <?php if($row['company_then']=='Wheter of company')  
{ ?> checked="checked" <?php } ?> /><b>Whether for Company?</b><input type="radio" name="rdb_company_then" value="Wheter of director" <?php if($row['company_then']=='Wheter of director')  
{ ?> checked="checked" <?php } ?>  /><b>For Director?</b><input type="radio" name="rdb_company_then" value="For both" <?php if($row['company_then']=='For both')  
{ ?> checked="checked" <?php } ?> /><b>Or For Both?</b></center></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td><b>If Owned</b></td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"  <?php if($row['electricity_bill_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"  <?php if($row['muncipal_tax_reciept_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_b" id="passport_owned_b" value="yes"  <?php if($row['passport_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_b" id="driving_license_owned_b" value="yes"  <?php if($row['driving_license_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="election_card_owned_b" id="election_card_owned_b" value="yes"  <?php if($row['election_card_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card<br /><input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other<input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" value="<?php echo $row['txt_other_owned_b'] ?>" /></td></tr>


<tr><td><b>If Rented</b></td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"  <?php if($row['electricity_bill_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"  <?php if($row['muncipal_tax_reciept_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"  <?php if($row['certificate_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement Owners No Objection Certification<br />(Registered Or Notarized)<br /><input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other<input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" value="<?php echo $row['txt_other_rented_b'] ?>"/></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of Proprietor/All Partners/All Directors</b></td></tr>
<tr><td><b>If Owned</b></td><td><input type="checkbox" name="electricity_bill_owned_r" id="electricity_bill_owned_r" value="yes"  <?php if($row['electricity_bill_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_r" id="muncipal_tax_reciept_owned_r" value="yes"  <?php if($row['muncipal_tax_reciept_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_r" id="passport_owned_r" value="yes"  <?php if($row['passport_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_r" id="driving_license_owned_r" value="yes"  <?php if($row['driving_license_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="election_card_owned_r" id="election_card_owned_r" value="yes"  <?php if($row['election_card_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card <br /><input type="checkbox" name="other_owned_r" id="other_owned_r" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other<input type="text" name="txt_other_owned_r" id="txt_other_owned_r" size="20" value="<?php echo $row['txt_other_owned_r'] ?>"  /></td></tr>


<tr><td><b>If Rented</b></td><td><input type="checkbox" name="electricity_bill_rented_r" id="electricity_bill_rented_r" value="yes"  <?php if($row['electricity_bill_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_r" id="muncipal_tax_reciept_rented_r" value="yes"  <?php if($row['muncipal_tax_reciept_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_r" id="certificate_rented_r" value="yes"  <?php if($row['certificate_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement Owners No Objection Certification<br />(Registered Or Notarized)<br /><input type="checkbox" name="other_rented_r" id="other_rented_r" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other<input type="text" name="txt_other_rented_r" id="txt_other_rented_r" size="20" value="<?php echo $row['txt_other_rented_r'] ?>" /></td></tr>

<tr><td><label><b>Date Of Commencement of Business</b></label></td><td><input type="text" name="txt_date_of_commencement" id="txt_date_of_commencement" size="10" value="<?php echo dateconvert($row['date_of_commencement']) ?>" /></td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received" <?php if($row['shop_act_license']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received" <?php if($row['shop_act_license']=='Not Received')  { ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<tr><td><label><b>Grampanchayat No Objection Certificate</b></label></td><td><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Received" <?php if($row['grampanchayat_noc']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Not Received" <?php if($row['grampanchayat_noc']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>P A N of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="Received" <?php if($row['pan']=='Received'){ ?> checked="checked" <?php } ?> />Received<input type="radio" name="rd_pan" id ="rd_pan" value="Not Received" <?php if($row['pan']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<tr><td><label><b>Is there any additional Place of Business</b></label></td><td><input type="radio" name="rd_place_of_business" id ="rd_place_of_business" value="Yes" <?php if($row['place_of_business']=='Yes'){ ?> checked="checked" <?php } ?> onclick="display_business_branch_addrs()"/>Yes<input type="radio" name="rd_place_of_business" id ="rd_place_of_business" value="No" <?php if($row['place_of_business']=='No'){ ?> checked="checked" <?php } ?> onclick="display_business_branch_addrs()"/>No | Branch Address <input type="text" name="txt_place_of_business_branch_addrs" id="txt_place_of_business_branch_addrs" size="20" value="<?php echo $row['place_of_business_branch_addrs'] ?>"</td></tr>


<tr><td><b>Cancelled Cheque of Current Account</b></td>

<td><input type="radio" name="rd_cancelled_cheque_account" id ="rd_cancelled_cheque_account" value="Received" <?php if($row['cancelled_cheque_account']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_cancelled_cheque_account" id ="rd_cancelled_cheque_account" value="Not Received" <?php if($row['cancelled_cheque_account']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td>

</tr>

<tr><td><label><b>Name Of Bank</b></label></td><td><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>Branch</b></label></td><td><input type="text" name="txt_branch" id="txt_branch" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['branch'] ?>"></td></tr>
<tr><td><label><b>Account Number</b></label></td><td><input type="text" name="txt_account_number" id="txt_account_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>MICR code</b></label></td><td><input type="text" name="txt_micr_code" id="txt_micr_code" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['micr_code'] ?>"></td></tr>


<tr><td><label><b>If Partnership Firm : Partnership Deed</b></label></td><td><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="yes"   <?php if($row['partnership_deed']=='yes'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="no" <?php if($row['partnership_deed']=='no'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>If Private Limited Company :<br /> Memorandum and Articles of Association</b></label></td><td><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="yes" <?php if($row['memorandum_and_articles_of_association']=='yes'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="no" <?php if($row['memorandum_and_articles_of_association']=='no'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>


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
<td id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
</form>

<?php
include("generic_create_task.php"); 
?>
<?php
generic_create_task('profession_tax_registration','ptr_no','Form',$_POST['cmb_ptr_no']);
?>
</center>
</td></tr>
</table>





</body>
</html>