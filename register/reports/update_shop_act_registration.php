<?php include("../model/Model_forms.php"); ?>

<form name="frm_shop_act_regi" action="../reports/update_shop_act_registration.php"  target="_blank" method="post" id="frm_shop_act_regi">

<?php
$sql = mysql_query("select * from shop_act_registration where sar_no='$_POST[txt_sar_no_for_print]'");
while($row = mysql_fetch_assoc($sql))
{

$code = $row['sar_no'];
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
<table align="center" border="1" width="750">
<tr><td colspan="4"><h3><center>Shop Act Registration</center></h3></td></tr>
<input type="text" name="txt_sar_no_for_print" id = "txt_sar_no_for_print" size="50" value="<?php echo $_POST['txt_sar_no_for_print']; ?>" style="display:none">
<tr><td colspan="2" align="center"><label><b>SAR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_sar_no" id="txt_sar_no" size="10"  value="<?php echo $row['sar_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
    <option value="select">Select</option>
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
<tr style="display:none"><td> <b>Previous Token And Date</b></td><td>

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[sar_no]'");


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
<tr><td><label><b>Name Of The Firm</b></label></td><td><input type="text" name="txt_name_of_firm" id = "txt_name_of_firm" size="50" value="<?php echo $row['name_of_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><b>PAN Number.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_number']?>" ></td></tr>

<tr><td><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" value="<?php echo $row['year']?>" /></td></tr>

<tr><td><label><b>If Registration is late then Penalty of Rs.</b></label></td><td><input type="text" name="txt_penalty" id = "txt_penalty" size="50" value="<?php echo $row['penalty']; ?>" /></td></tr>
<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="radio_constitution" id ="radio_constitution" value="Proprietary" <?php if($row['radio_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="radio_constitution" id ="radio_constitution" value="Partnership" <?php if($row['radio_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="radio_constitution" id = "radio_constitution" value="Private Limited" <?php if($row['radio_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td>
</tr>
<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="50" value="<?php echo $row['name_of_authorised_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td rowspan="4"><b>Address Of Business Place</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php echo $row['address1']?>" /></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php echo $row['address2']?>"  /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" value="<?php echo $row['address3']?>" /></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php echo $row['address4']?>"  /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['city']?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode"  value="<?php echo $row['pin_code']?>" /></td></tr>




<tr><td><b>Nature of Business</b></td><td><input type="text" name="txt_nature_of_business" id="txt_nature_of_business" value="<?php echo $row['nature_of_business']?>" /></td></tr>

<tr><td><label><b>P A N of Proprietor/Partnership/<br />Private Limited Company</b></label></td><td><input type="text" name="txt_pan_of_company" id="txt_pan_of_company" size="50" value="<?php echo $row['pan_of_company']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>

<tr><td align="center" colspan="2"><b>Proof Of Business Address</b></td></tr>

<tr><td><b>If Owned</b></td><td><input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes" <?php if($row['electricity_bill_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned" id="muncipal_tax_reciept_owned" value="yes" <?php if($row['muncipal_tax_reciept_owned']=='yes')  
{ ?> checked="checked" <?php } ?>/>  Municipal Tax Receipt<br /><input type="checkbox" name="chk_index_2" id="chk_index_2" value="Index_2" <?php if($row['index_2']!=''){ ?> checked="checked" <?php } ?> />Index 2 <br /><input type="checkbox" name="other_owned_proff" id="other_owned_proff" value="yes" <?php if($row['other_owned_proof']!=''){ ?> checked="checked" <?php } ?>  onclick="displayownedother()"/>Other<input type="text" name="txt_other_owned_proof" id="txt_other_owned_proof" value="<?php echo $row['other_owned_proof']; ?>" /></td></tr>

<tr><td><b>If Rented</b></td><td><input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes" <?php if($row['electricity_bill_rented']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill<br /> <input type="checkbox" name="muncipal_tax_reciept_rented" id="muncipal_tax_reciept_rented" value="yes" <?php if($row['muncipal_tax_reciept_rented']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes" <?php if($row['certificate_rented']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement Owners No Objection<br /> Certificate On Rs.100/- Stamp Paper<br />

<input type="checkbox" name="chk_rent_agreement" id="chk_rent_agreement" value="Rent Agreement" <?php if($row['rent_agreement']!='')  
{ ?> checked="checked" <?php } ?> />Rent Agreement<br>
<input type="checkbox" name="chk_noc" id="chk_noc" value="Noc" <?php if($row['noc']!='')  
{ ?> checked="checked" <?php } ?>  />NOC<br>

<input type="checkbox" name="other_rented_proff" id="other_rented_proff" <?php if($row['other_rented_proof']!=''){ ?> checked="checked" <?php } ?>  value="yes" onclick="displayrentedother()" />Other<input type="text" name="txt_other_rented_proof" id="txt_other_rented_proof" value="<?php echo $row['other_rented_proof']; ?>" /></td></tr>

<tr><td><br /><br /><br /><b>Whether Futher Documents Recived ?</b></td><td>
<input type="checkbox" name="chk_partnership_deed" id="chk_partnership_deed" value="partnership deed" <?php if($row['partnership_deed_doc']!=''){ ?> checked="checked" <?php } ?> />Partnership Deed<br />
<input type="checkbox" name="chk_all_partners_address_proff" id="chk_all_partners_address_proff" value="All Partners address Address proff" <?php if($row['all_partners_address_proff']!=''){ ?> checked="checked" <?php } ?> />All Partners Address Proof<br />
<input type="checkbox" name="chk_moa_and_aoa" id="chk_moa_and_aoa" value="Moa and Aoa" <?php if($row['moa_and_aoa']!=''){ ?> checked="checked" <?php } ?> />Moa & Aoa<br />
<input type="checkbox" name="chk_certificate_of_incorporation" id="chk_certificate_of_incorporation" value="Certificate Of Incorporation" <?php if($row['certificate_of_incorporation']!=''){ ?> checked="checked" <?php } ?> />Certificate Of Incorporation<br />
<input type="checkbox" name="chk_pan_copies" id="chk_pan_copies" value="Pan Copies" <?php if($row['pan_copies']!=''){ ?> checked="checked" <?php } ?> />Pan Copies<br />


<tr><td><label><b>Number Of Employees</b></label></td><td><input type="text" name="txt_number_of_employees" id="txt_number_of_employees" size="50" value="<?php echo $row['number_of_employees']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="10"></td></tr>



<tr><td><label><b>Date Of Commencement Of Business</b></label></td><td><input type="text" name="txt_date_of_commencement_of_business" id="txt_date_of_commencement_of_business" size="30" value="<?php echo dateconvert($row['date_of_commencement_of_business']); ?>" /></td>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>P A N of Owner Of Premises</b></label></td><td><input type="text" name="txt_pan_of_owner_of_premisis" id="txt_pan_of_owner_of_premisis" size="50" value="<?php echo $row['pan_of_owner_of_premisis']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>

<tr><td><label><b>Is there any Additional Place of Business or Branch</b></label></td><td><input type="radio" name="rdb_business_branch" id="rdb_business_branch" value="Yes" onclick="dispalyadditionaladdress()" <?php if($row['business_branch']!=''){ ?> checked="checked" <?php } ?>  />Yes<input type="radio" name="rdb_business_branch" id="rdb_business_branch" value="No" onclick="dispalyadditionaladdress()" <?php if($row['business_branch']==''){ ?> checked="checked" <?php } ?>  />No<input type="text" name="txt_business_branch" id="txt_business_branch" size="50" value="<?php echo $row['business_branch']; ?>" onkeyup="validatetxtbox(this.id);" <?php if($row['business_branch']!=''){ ?>  <?php } else { ?> disabled="disabled" <?php } ?> maxlength ="100"></td></tr>

<tr><td><label><b>If Partnership Firm :- Partnership Deed</label></b></td><td>
<input type="radio" name="rdb_partnership_deed" id="rdb_partnership_deed" value="Yes" <?php if($row['partnership_deed']=='Yes') { ?>  checked="checked" <?php  }?> />Yes<input type="radio" name="rdb_partnership_deed" id="rdb_partnership_deed" value="No" <?php if($row['partnership_deed']=='No') { ?>  checked="checked" <?php  }?>  />No
</td></tr>

<tr><td><label><b>If private limites - Memorandum and Articles of association</label></b></td><td>
<input type="radio" name="rdb_private_limited" id="rdb_private_limited" value="Yes" <?php if($row['private_limited']=='Yes') { ?>  checked="checked" <?php  }?>/>Yes<input type="radio" name="rdb_partnership_deed" id="rdb_partnership_deed"  <?php if($row['private_limited']=='No') { ?>  checked="checked" <?php  }?> value="No" />No
</td></tr>
<tr><td colspan="2"><label><b>Bill No </b></label><input type="text" name="txt_amount_recieved" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11">&nbsp;&nbsp;&nbsp;<label><b>Date</b></label><input type="text" name="txt_bill_date" id="txt_bill_date" size="30" value="<?php echo dateconvert($row['bill_date']); ?>"/></td></tr>



<tr><td><label><b>Amount Received</b></label></td><td><input type="text" name="txt_amount_recieved" id="txt_amount_recieved" size="20" value="<?php echo $row['amount_recieved']; ?>"></td></tr>
<tr><td><label><b>Certificate Received On </b></label></td><td><input type="text" name="txt_certificate_recieved_on" id="txt_certificate_recieved_on" size="30" value="<?php echo dateconvert($row['certificate_recieved_on']); ?>" /></td></tr>

<tr><td><label><b>Shop Act Registration No</b></label></td><td><input type="text" name="txt_shop_act_registration_no" id="txt_shop_act_registration_no" value="<?php echo $row['shop_act_registration_no'];?>" size="20" maxlength="20"/></td></tr>
<td><label><b>Other</label></b></td><td><input type="text" name="txt_other" id="txt_other" size="50" value="<?php echo $row['other']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>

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
while($row_work_done = mysql_fetch_array($result)) 
{
echo "<option value='$row_work_done[emp_no]'>$row_work_done[emp_name]</option>";
}

?>
</select></td></tr>
<tr style="display:none"><td><label><b>Approved By</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php

$sq7 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq7))
{

  echo "<option value='$row[emp_no]' selected='selected'>$r[emp_name]</option>";
 
}

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_aprrove_by = mysql_fetch_array($result)) 
{
echo "<option value='$row_aprrove_by[emp_no]'>$row_aprrove_by[emp_name]</option>";
}

?>

</select>
</td></tr>


</table>


<?php
}
?>

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>

</form>

