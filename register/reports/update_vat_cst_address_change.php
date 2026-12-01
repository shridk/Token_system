
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>VAT CST ADDRESS CHANGE </title>



  
<?php
$vcac_no = $_POST['cmb_vcac_no'];
$sq = mysql_query("select * from vat_cst_address_change where vcac_no='$vcac_no'");
$row = mysql_fetch_assoc($sq);
//print_r($row);
?>
<form name="frm_vat_cst_address_change" action="#" method="post" id="frm_vat_cst_address_change">
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>VAT CST ADDRESS CHANGE</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VCAC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vcac_no" id="txt_vcac_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['vcac_no'] ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $row['date'] ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
 <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
	
	</select>
	
</td>
</tr>
<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>
<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor"  <?php if($row['constitution']=='Proprietor'){ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>


<tr><td align="center" colspan="2"><b>Old Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_address_of_business_place1" id="txt_old_address_of_business_place1" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place2" id="txt_old_address_of_business_place2" size="30" maxlength ="30" value="<?php echo $row['old_address_of_business_place2'] ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place3" id="txt_old_address_of_business_place3" size="30" maxlength ="30" value="<?php echo $row['old_address_of_business_place3'] ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place4" id="txt_old_address_of_business_place4" size="30" maxlength ="30" value="<?php echo $row['old_address_of_business_place4'] ?>"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_city" id="txt_old_city" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_city'] ?>"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_pincode" id="txt_old_pincode" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_pincode'] ?>"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_state" id="txt_old_state" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_state'] ?>"></td></tr>

<tr><td><label><b>PAN No<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" size="30" value="<?php echo $row['pan_no'] ?>"  maxlength ="30"  ></td></tr>

<tr><td><label><b>Financial Year<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" size="30" value="<?php echo $row['year'] ?>"  maxlength ="30"   /></td></tr>

<tr style="display:none;"><td><label><b>Cust code<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" size="30"    maxlength ="30" value="<?php echo $row['cust_code'] ?>" ></td></tr>


<tr><td><b>CHANGED SHOP ACT LICENSE</b></td><td><input type="radio" name="rdb_shop_act_lic" id="rdb_shop_act_lic" value="Recived" <?php if($row['shop_act_lic']=='Recived')  
{ ?> checked="checked" <?php } ?>  />Recived<input type="radio" name="rdb_shop_act_lic" id="rdb_shop_act_lic" value="Not Recived" <?php if($row['shop_act_lic']=='Not Recived')  
{ ?> checked="checked" <?php } ?>  />Not Recived</td></tr>


<tr><td><b>VAT TIN NO</b></td><td><input type="text" name="txt_vat_tin" id="txt_vat_tin"  value="<?php echo $row['vat_tin'] ?>" /></td></tr>

<tr><td><b>AMOUNT RECEIVED</b></td><td><input type="text" name="txt_amount_recived" id="txt_amount_recived" value="<?php echo $row['amount_recived'] ?>"  /></td></tr>
<tr><td><b>BALANCE AMOUNT</b></td><td><input type="text" name="txt_balance_amount" id="txt_balance_amount"  value="<?php echo $row['balance_amount'] ?>" /></td></tr>
<tr><td><b>REMAINING AMOUNT</b></td><td><input type="text" name="txt_remaining_amount" id="txt_remaining_amount"  value="<?php echo $row['remaining_amount'] ?>" /></td></tr>

<tr><td align="center" colspan="2"><b>New Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_address_of_business_place1" id="txt_new_address_of_business_place1" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place2" id="txt_new_address_of_business_place2" size="30" maxlength ="30" value="<?php echo $row['new_address_of_business_place2'] ?>"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place3" id="txt_new_address_of_business_place3" size="30" maxlength ="30" value="<?php echo $row['new_address_of_business_place3'] ?>"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place4" id="txt_new_address_of_business_place4" size="30" maxlength ="30" value="<?php echo $row['new_address_of_business_place4'] ?>"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_city" id="txt_new_city" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_city'] ?>"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_pincode" id="txt_new_pincode" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_pincode'] ?>"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_state" id="txt_new_state" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_state'] ?>"></td></tr>



<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"  <?php if($row['electricity_bill_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"  <?php if($row['muncipal_tax_reciept_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br />
<input type="checkbox" name="chk_noc" id="chk_noc" value="Noc" <?php if($row['noc']=='Noc')  
{ ?> checked="checked" <?php } ?>  />NOC <br>
<input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" value="<?php echo $row['txt_other_owned_b'] ?>"/><tr><td>

If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"  <?php if($row['electricity_bill_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"  <?php if($row['muncipal_tax_reciept_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"  <?php if($row['certificate_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement <br />Owners No Objection CertificationOn Rs.100 /- Stamp Paper<br /><input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" value="<?php echo $row['txt_other_rented_b'] ?>"/></td></tr>

<tr><td><label><b>&nbsp;P A N of <br />(Proprietor/Partnership/Private Limited Company)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="Received" <?php if($row['pan']=='Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="Not Received" <?php if($row['pan']=='Not Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Not Received <br /><label><b>P A N Number</b></label> <input type="text" name="txt_pan_number" id="txt_pan_number" size="30" value="<?php echo $row['pan_number'] ?>"/></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received" <?php if($row['shop_act_license']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received" <?php if($row['shop_act_license']=='Not Received')  { ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Letterhead with Stamp and Sign</b></label></td><td><input type="radio" name="rd_letter" id ="rd_letter" value="Received" <?php if($row['letter']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_letter" id ="rd_letter" value="Not Received" <?php if($row['letter']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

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

</form>


</body>
</html>
