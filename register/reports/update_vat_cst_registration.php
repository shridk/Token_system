
<?php include("../model/Model_forms.php"); ?>




<?php
$sq = mysql_query("select * from vat_cst_registration where vct_no='$_POST[txt_vct_no_for_print]'");
while($row = mysql_fetch_assoc($sq))
{
$code = $row['vct_no'];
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
<form name="frm_vat_cst_registration" action="#" method="post" id="frm_vat_cst_registration">
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>VAT & CST REGISTRATION</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VCT No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vct_no" id="txt_vct_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['vct_no'] ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y') ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px">
  <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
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

<tr><td> <b>Previous Token And Date</b></td><td>

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[vct_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".dateconvert($r_form_token_date['date']);
	  echo "</td></tr>";
	  }
	}
?>
</table></td></tr>
<tr><td><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" /></td></tr>

<tr><td><label><b>If Registration Is Late Then Penalty Of Rs.</label></td><td><input type="text" name="txt_penalty" id = "txt_penalty" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['penalty'] ?>"></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietory"  <?php if($row['constitution']=='Proprietory'){ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" value="<?php echo $row['address_of_business_place2'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" value="<?php echo $row['address_of_business_place3'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" value="<?php echo $row['address_of_business_place4'] ?>"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city'] ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state'] ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"value="<?php echo $row['pin_code'] ?>"></td></tr>
</table>
<table align="center" border="1" width="750">

<table align="center" border="1" width="750">

<tr><td width="380" rowspan="15"><b><br /><br /><br /><br /><br /><br />Type of Registration</b></td></tr>
<tr><td colspan="4"><input type="checkbox" name="chk_chnage_in_constitution" id="chk_chnage_in_constitution" value="chnage in constitution"  onchange="chk_enable_combo(this.id)"  <?php if($row['chnage_in_constitution']=='chnage in constitution')  
{ ?> checked="checked" <?php } ?>  />Change In Constitution</td></tr>
<tr><td >Change in Constitution From To</td><td><input type="text" name="txt_chnage_in_constitution" id="txt_chnage_in_constitution"  value="<?php echo $row['cmb_chnage_in_constitution']?>"/></td></tr>
<tr><td>With Effect From</td><td><input type="text" name="txt_chnage_in_constitution_with_effect_from" id="txt_chnage_in_constitution_with_effect_from"  value="<?php echo  $row['chnage_in_constitution_with_effect_from']?>"/></td></tr>
<tr><td>R.C. No.(Previous)</td><td><input type="text" name="txt_chnage_in_constitution_rc_no" id="txt_chnage_in_constitution_rc_no"  value="<?php echo $row['chnage_in_constitution_with_effect_from']?>"/></td></tr>

<tr><td colspan="4"><input type="checkbox" name="chk_part_transfer_of_business" id="chk_part_transfer_of_business" value="Part Transfer Of Business"  onchange="chk_enable_combo(this.id)" <?php if($row['part_transfer_of_business']=='Part Transfer Of Business')  
{ ?> checked="checked" <?php } ?>  />Part Transfer Of Business</td></tr>
<tr><td>Business Transferred From</td><td><input type="text" name="txt_part_transfer_of_business" id="txt_part_transfer_of_business"   value="<?php echo $row['cmb_part_transfer_of_business']?>"/></td></tr>
<tr><td>TIN</td><td><input type="text" name="txt_part_transfer_of_business_tin" id="txt_part_transfer_of_business_tin"  value="<?php echo $row['part_transfer_of_business_tin']?>"/></td></tr>
<tr><td>With Effect From</td><td><input type="text" name="txt_part_transfer_of_business_with_effect_from" id="txt_part_transfer_of_business_with_effect_from"   value="<?php echo $row['part_transfer_of_business_with_effect_from']?>"/></td></tr>

<tr><td colspan="4"><input type="checkbox" name="chk_full_transfer_of_business" id="chk_full_transfer_of_business" value="Full Transfer of Business" onchange="chk_enable_combo(this.id)" <?php if($row['full_transfer_of_business']=='Full Transfer of Business')  
{ ?> checked="checked" <?php } ?>  />Full Transfer Of Business</td></tr>
<tr><td>Business Transferred From</td><td><input type="text" name="txt_full_transfer_of_business" id="txt_full_transfer_of_business"   value="<?php echo $row['cmb_full_transfer_of_business'] ?>"></td></tr>
<tr><td>With Effect</td><td><input type="text" name="txt_full_transfer_of_business_with_effect" id="txt_full_transfer_of_business_with_effect"   value="<?php echo $row['full_transfer_of_business_with_effect'] ?>"></td></tr>
<tr><td>TIN</td><td><input type="text" name="txt_full_transfer_of_business_tin" id="txt_full_transfer_of_business_tin"  value="<?php echo $row['full_transfer_of_business_tin'] ?>"></td></tr>
<tr><td colspan="4">Voluntary Registration<input type="checkbox" name="chk_voluntary_registration" id="chk_voluntary_registration" value="Voluntary Registration" onchange="chk_enable_combo(this.id)"  /></td></tr>
</table>

<table width="750" align="center" border="1">
<tr><td><b>NAME OF THE INTRODUCING DEALER </b></td><td width="355"><input type="text" name="txt_name_of_introducing_dealer" id="txt_name_of_introducing_dealer" value="<?php echo  $row['name_of_introducing_dealer']; ?>" /></td></tr>

<tr><td><b>TIN OF INTRODUCING DEALER UNDER MVAT ACT 2002</b></td><td><input type="text" name="txt_tin_of_introducing_dealer_under_act" id="txt_tin_of_introducing_dealer_under_act" value="<?php echo  $row['tin_of_introducing_dealer_under_act']; ?>" /></td></tr>

<tr><td><b>DATE ON WHICH TURNOVER EXCEEDS THE LIMIT</b></td><td><input type="text" name="txt_date_of_effect_which" id="txt_date_of_effect_which" value="<?php echo  dateconvert($row['date_of_effect_which']); ?>" /></td></tr>

<tr><td><b>EXCEEDING TURNOVER LIMIT</b></td><td><input type="text" name="txt_exceeding_turnover_limit" id="txt_exceeding_turnover_limit" value="<?php echo  $row['exceeding_turnover_limit']; ?>" /></td></tr>

<tr><td><b>Type of Constitution</b></td><td><select name="txt_type_of_constitution" id="txt_type_of_constitution">

 <?php echo "<option value='$row[type_of_constitution]'> $row[type_of_constitution] </option>"; ?>
 
<option>PUBLIC  LTD</option><option>HUF</option><option>CO-OP</option><option>TRUST</option><option>JOINT VENTURE</option></select></td></tr>
<tr><td><b>Status Of Signatory</b></td><td><select name="txt_status_of_signatory" id="txt_status_of_signatory"

<?php echo "<option value='$row[status_of_signatory]'> $row[status_of_signatory] </option>"; ?><option>PROPRIETOR</option><option>PARTNER</option><option>KARTA</option><option>DIRECTOR</option><option>MANAGER</option><option>PRINCIPAL OFFICER</option><option>AUTHORISED PERSON</option></select></td></tr>

</table>

<table width="750" border="1" align="center">
<tr><td colspan="8"><b><center>Sales</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="60"><b><center>Sr.No</center></b></td><td width="140"><b><center>DATE OF SALE</center></b></td><td width="100"><b><center>BILL NO</center></b></td><td width="200"><b><center>NAME AND ADDRESS OF THE VENDOR</b></center></td><td width="100"><b><center>COMMODITY</center></b></td><td><b>AMOUNT (RS)</b></b></td></tr>
</table>
<?php 
$i=1;
$sql_sales = mysql_query("select * from vat_cst_sales where vct_no='$_POST[txt_vct_no_for_print]' order by sr_no");
while($row_sales = mysql_fetch_assoc($sql_sales))
{

?>

<table width="750" id="dataTable" border="1" align="center"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>"  /></td><td width="130"><input type="text" name="txt_date_of_sale" id="txt_date_of_sale" value="<?php echo $row_sales['date_of_sale']; ?>" size="10"/>
</td>
<td width="40"><input type="text" name="txt_bill_no" id="txt_bill_no" size="10" value="<?php echo $row_sales['bill_no']; ?>" /></td>
<td width="200"><input type="text" name="txt_name_and_address_of_vender" id="txt_name_and_address_of_vender" size="20" value="<?php echo $row_sales['name_and_address_of_the_vender']; ?>" /></td>
<td width="100"><input type="text" name="txt_commodity" id="txt_commodity" size="10" value="<?php echo $row_sales['commodity']; ?>" /></td>
<td width="100"><input type="text" name="txt_amount" id="txt_amount" size="10" value="<?php echo $row_sales['amount']; ?>" /></td>
<?php
$i = $i + 1;
 } ?>
</tr>
</table> 


<table width="750" border="1" align="center">
<tr><td colspan="8"><b><center> Purchases</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('dataTable1')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('dataTable1')" /></td></tr>
<tr><td width="70"><b><center>Sr.No</center></b></td><td width="120"><b><center>DATE OF PURCHASE</center></b></td><td width="100"><b><center>BILL NO</center></b></td><td width="180"><b><center>NAME AND ADDRESS OF THE VENDOR</b></center></td><td width="100"><b><center>R.C.No</center></b></td><td width="100"><b><center>COMMODITY</center></b></td><td width="80"><b>AMOUNT (RS)</b></b></td></tr>
</table>
<?php 
$i=1;
$sql_purchase = mysql_query("select * from vat_cst_purchase where vct_no='$_POST[txt_vct_no_for_print]' order by sr_no");
while($row_purchase = mysql_fetch_assoc($sql_purchase))
{

?>
<table width="750" id="dataTable1" border="1" align="center"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>"  /></td><td width="130"><input type="text" name="txt_date_of_sale" id="txt_date_of_sale" value="<?php echo $row_purchase['date_of_purchase']; ?>" size="10"/>
</td>
<td width="40"><input type="text" name="txt_bill_no" id="txt_bill_no" size="10" value="<?php echo $row_purchase['bill_no']; ?>" /></td>
<td width="200"><input type="text" name="txt_name_and_address_of_vender" id="txt_name_and_address_of_vender" size="20" value="<?php echo $row_purchase['name_and_address_of_vender']; ?>" /></td>
<td width="100"><input type="text" name="txt_rc_no" id="txt_rc_no" size="10" value="<?php echo $row_purchase['rc_no']; ?>"  /></td>
<td width="100"><input type="text" name="txt_commodity" id="txt_commodity" size="8" value="<?php echo $row_purchase['commodity']; ?>" /></td>
<td width="100"><input type="text" name="txt_amount" id="txt_amount" size="8" value="<?php echo $row_purchase['amount']; ?>" /></td>

</tr>
<?php
$i = $i + 1;
 } ?>

</table> 

<table align="center" border="1" width="750">

<tr><td colspan="5"><b><center>Nature Of Business</center></b></td></tr>
<tr><td width="300"><b>Main Nature</b></td><td><select name="txt_main_nature" id="txt_main_nature">
 <?php echo "<option value='$row[main_nature]'> $row[main_nature] </option>"; ?>

<option>RESELLER</option><option>MANUFACTURER</option><option>RETAILER</option><option>IMPORTER</option><option>EXPORTER</option></select>
</td></tr>


<tr><td><b>Part Nature</b></td><td><select name="txt_part_nature" id="txt_part_nature"><?php echo "<option value='$row[part_nature]'> $row[part_nature] </option>"; ?><option>RESELLER</option><option>MANUFACTURER</option><option>RETAILER</option><option>IMPORTER</option><option>EXPORTER</option></select>
</td></tr>

<tr><td><b>Do You Want To Opt For Composition Scheme In Lieu Of Sales Tax Payable?</b></td><td><b>Yes</b><input type="radio" name="rdb_comosition" id="rdb_comosition" value="Yes" <?php if($row['comosition']=='Yes')  
{ ?> checked="checked" <?php } ?> onclick="chkenable(this.id)" /><b>No</b><input type="radio" name="rdb_comosition" id="rdb_comosition" value="No" <?php if($row['comosition']=='No')  
{ ?> checked="checked" <?php } ?> onclick="chkenable(this.id)" /><select name="txt_comosition_payble" id="txt_comosition_payble" >
<?php echo "<option value='$row[comosition_payble]'> $row[comosition_payble] </option>"; ?>
<option>RETAILER</option><option>RESTAURANT/CATERER</option><option>BAKERY</option><option>SECOND HAND PASSENGER MOTOR VEHICAL DEALER</option><option>MANDADP DECORATOR</option></select></td></tr>

<table align="center" border="1" width="750">
<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"  <?php if($row['electricity_bill_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"  <?php if($row['muncipal_tax_reciept_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_b" id="passport_owned_b" value="yes"  <?php if($row['passport_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_b" id="driving_license_owned_b" value="yes"  <?php if($row['driving_license_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20"  value="<?php echo $row['txt_other_owned_b'] ?>"/></td></tr>

<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"  <?php if($row['electricity_bill_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"  <?php if($row['muncipal_tax_reciept_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"  <?php if($row['certificate_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement 

<br />
<input type="checkbox" name="chk_owner_no_objection_certificate_address_place" id="chk_owner_no_objection_certificate_address_place" value="yes" <?php if($row['owner_no_objection_certificate_address_place']=='yes')  
{ ?> checked="checked" <?php } ?>  />Owners No Objection Certification(Registered Or Notarized)<br />

<input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20"  value="<?php echo $row['txt_other_rented_b'] ?>"/></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of Proprietor/All Partners/All Directors</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_r" id="electricity_bill_owned_r" value="yes"  <?php if($row['electricity_bill_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_r" id="muncipal_tax_reciept_owned_r" value="yes"  <?php if($row['muncipal_tax_reciept_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_r" id="passport_owned_r" value="yes"  <?php if($row['passport_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_r" id="driving_license_owned_r" value="yes"  <?php if($row['driving_license_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="election_card_owned_r" id="election_card_owned_r" value="yes"  <?php if($row['election_card_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card<br /><input type="checkbox" name="other_owned_r" id="other_owned_r" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned_r" id="txt_other_owned_r" size="20"  value="<?php echo $row['txt_other_owned_r'] ?>" /></td></tr>

<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_r" id="electricity_bill_rented_r" value="yes"  <?php if($row['electricity_bill_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_r" id="muncipal_tax_reciept_rented_r" value="yes"  <?php if($row['muncipal_tax_reciept_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_r" id="certificate_rented_r" value="yes"  <?php if($row['certificate_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement <br />

<input type="checkbox" name="chk_owner_no_objection_certificate_address_place" id="chk_owner_no_objection_certificate_address_place" value="yes" <?php if($row['owner_no_objection_certificate_address_place']=='yes')  
{ ?> checked="checked" <?php } ?>  />Owners No Objection Certification(Registered Or Notarized)<br />


<input type="checkbox" name="other_rented_r" id="other_rented_r" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_rented_r" id="txt_other_rented_r" size="20"  value="<?php echo $row['txt_other_rented_r'] ?>"/></td></tr>

<tr><td><label><b>Date Of Commencement of Business</b></label></td><td><input type="text" name="txt_date_of_commencement" id="txt_date_of_commencement" size="10" value="<?php echo dateconvert($row['date_of_commencement']) ?>" /></td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received" <?php if($row['shop_act_license']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received" <?php if($row['shop_act_license']=='Not Received')  { ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Grampanchayat No Objection Certificate</b></label></td><td><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Received" <?php if($row['grampanchayat_noc']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Not Received" <?php if($row['grampanchayat_noc']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>P A N of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="Received" <?php if($row['pan']=='Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="Not Received" <?php if($row['pan']=='Not Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Not Received <br /><label><b>P A N Number</b></label> <input type="text" name="txt_pan_number" id="txt_pan_number" size="30"  value="<?php echo $row['pan_number'] ?>"/></td></tr>


<tr><td><label><b>PAN Of Premisis To Be Registered</b></label></td><td><input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="Received"  <?php if($row['pan_of_premisis']=='Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="Not Received"  <?php if($row['pan_of_premisis']=='Not Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Not Received<br /><label><b>P A N Number</b></label> <input type="text" name="txt_premisis_pan_number" id="txt_premisis_pan_number" size="30"  value="<?php echo $row['premisis_pan_number'] ?>"/></td></tr>

<tr><td><label><b>Is There Any Additional Place Of Business</b></label></td><td><input type="radio" name="rd_additional_place_of_business" id ="rd_additional_place_of_business" value="yes" <?php if($row['additional_place_of_business']=='yes'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Yes<input type="radio" name="rd_additional_place_of_business" id ="rd_additional_place_of_business" value="no" <?php if($row['additional_place_of_business']=='no'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>No<br /><label><b>Place Name</b></label> <input type="text" name="txt_place_name" id="txt_place_name" size="30"  value="<?php echo $row['place_name'] ?>"/></td></tr>


<tr><td colspan="2" align="center"><b>Cancelled Cheque of Current Account</b></td></tr>
<tr><td><label><b>Name Of Bank</b></label></td><td><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>Branch</b></label></td><td><input type="text" name="txt_branch" id="txt_branch" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['branch'] ?>"></td></tr>
<tr><td><label><b>Account Number</b></label></td><td><input type="text" name="txt_account_number" id="txt_account_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>MICR code</b></label></td><td><input type="text" name="txt_micr_code" id="txt_micr_code" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['micr_code'] ?>"></td></tr>

<tr style="display:none;"><td><label><b>Type Of Registration</b></label></td><td><input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Voluntary"   <?php if($row['type_of_registration']=='Voluntary'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Voluntary<input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Exceeding Turnover Limit"  <?php if($row['type_of_registration']=='Exceeding Turnover Limit'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Exceeding Turnover Limit<br /><label><b>Exceeding Turnover</b></label> <input type="text" name="txt_exceeding_turnover" id="txt_exceeding_turnover" size="30" onkeypress="display_text(this.id);" value="<?php echo $row['exceeding_turnover'] ?>"/> </td></tr>

<tr><td><label><b>Sales and Purchase Bill</b></label></td><td><input type="radio" name="rd_sale_purchase_bill" id ="rd_sale_purchase_bill" value="Received" <?php if($row['sale_purchase_bill']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_sale_purchase_bill" id ="rd_sale_purchase_bill" value="Not Received"   <?php if($row['sale_purchase_bill']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<tr><td><label><b>Two Pasport Size Color Photos</b></label></td><td><input type="radio" name="rd_photo" id ="rd_photo" value="Received" <?php if($row['photo']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_photo" id ="rd_photo" value="Not Received" <?php if($row['photo']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>If Partnership Firm : Partnership Deed</b></label></td><td><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Received"   <?php if($row['partnership_deed']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Not Received" <?php if($row['partnership_deed']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>If Private Limited Company :<br /> Memorandum and Articles of Association</b></label></td><td><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Received" <?php if($row['memorandum_and_articles_of_association']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Not Received" <?php if($row['memorandum_and_articles_of_association']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Profession Tax Numbers of Company/Directors</b></label></td><td><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['profession_tax_no'] ?>"></td></tr>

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


<!--<tr><td colspan="2">
<center><input type="button" name="btn_vat_cst_registration" id="btn_vat_cst_registration" value="Update" onclick="update_vat_cst_registration();button_enable();" /></center>
</td></tr>
</table> -->



</table>



<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

	  </form>
<?php } ?>
