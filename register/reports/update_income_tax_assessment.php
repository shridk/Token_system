<?php include("../model/Model_forms.php"); ?>



<form name="frm_update_income_tax_assessment" action="#" method="post" id="frm_update_income_tax_assessment">


<table border="1" align="center"><center>
<tr><td colspan="2"><h2><center>INCOME TAX ASSESSMENT</center></h2></td></tr>

<?php

$sql = mysql_query("select * from income_tax_assessment where ita='$_POST[txt_ita_no_report]'");
while($row = mysql_fetch_assoc($sql))
{

$client_code = $row['cust_code'];
$financial_year  = $row['year'];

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

?>

<tr><td colspan="2" align="center"><label><b>I.T.A No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ita_no" id="txt_ita_no" size="10"  value="<?php echo $row['ita']; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" />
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



<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" /></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>" /></td></tr>

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['name_firm']; ?>"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor"  <?php if($row['radio_constitution']=='Proprietor')  
{ ?> checked="checked" <?php } ?> /><b>Proprietor</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['radio_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['radio_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50"value="<?php echo $row['name_authorised_signatory']; ?>"/></td></tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>"/></td></tr>

<tr><td width="380"><label><b>Get Qutioniare From Income Tax Officer</b></label></td><td><input type="radio" name="rd_get_qutioniare_income_tax" id ="rd_get_qutioniare_income_tax" value="recived" <?php if($row['rd_get_qutioniare_income_tax']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_get_qutioniare_income_tax" id ="rd_get_qutioniare_income_tax" value="not recived" <?php if($row['rd_get_qutioniare_income_tax']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>


<tr><td><label><b>Copy Of Balance Sheet,Profit And <br />Loss Account,Income Tax Acknowledgement And Computation</b></label></td><td><input type="radio" name="rd_copy_balace_sheet_profit_loss" id ="rd_copy_balace_sheet_profit_loss" value="recived" <?php if($row['rd_copy_balace_sheet_profit_loss']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_balace_sheet_profit_loss" id ="rd_copy_balace_sheet_profit_loss" value="not recived" <?php if($row['rd_copy_balace_sheet_profit_loss']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>


<tr><td><label><b>Get Details Of Invesments Made During The Year</b></label></td><td><input type="radio" name="rd_get_details_invesment" id ="rd_get_details_invesment" value="yes" onclick="display_text(this.id)" <?php if($row['rd_get_details_invesment']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_get_details_invesment" id ="rd_get_details_invesment" value="no" onclick="display_text(this.id)" <?php if($row['rd_get_details_invesment']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_get_details_invesment_text" id="txt_get_details_invesment_text" size="20" value="<?php echo $row['get_details_invesment_text']; ?>"  /></td></tr>

<tr><td><label><b>Get Details Of Assets Addtion During The Year</b></label></td><td><input type="radio" name="rd_get_details_assets" id ="rd_get_details_assets" value="yes" onclick="display_text(this.id)" <?php if($row['rd_get_details_assets']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_get_details_assets" id ="rd_get_details_assets" value="no" onclick="display_text(this.id)"  <?php if($row['rd_get_details_assets']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_get_details_assets_text" id="txt_get_details_assets_text" size="20" value="<?php echo $row['get_details_assets_text']; ?>"  /></td></tr>


<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>Details Of All Bank Accounts with Xerox Copies </b></label></td><td><input type="radio" name="rd_details_bank_accounts" id ="rd_details_bank_accounts" value="recived" <?php if($row['rd_details_bank_accounts']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_details_bank_accounts" id ="rd_details_bank_accounts" value="not recived" <?php if($row['rd_details_bank_accounts']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Details of Cash Deposit During The Year<br /> (Uppend Text With) Ladgers Account</b></label></td><td><input type="radio" name="rd_details_cash_details" id ="rd_details_cash_details" value="recived" onclick="display_text(this.id)" <?php if($row['rd_details_cash_details']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_details_cash_details" id ="rd_details_cash_details" value="not recived" onclick="display_text(this.id)" <?php if($row['rd_details_cash_details']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b>&nbsp;&nbsp;<input type="text" name="txt_arrange_supporting_bill_text" id="txt_arrange_supporting_bill_text" size="20" value="<?php echo $row['arrange_supporting_bill_text']; ?>"/></td></tr>

<tr><td><label><b>Check 26 As Statement On Income Tax Website</b></label></td><td><input type="radio" name="rd_check_26_statement" id ="rd_check_26_statement" value="yes" onclick="display_text(this.id)" <?php if($row['rd_check_26_statement']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_check_26_statement" id ="rd_check_26_statement" value="no" onclick="display_text(this.id)" <?php if($row['rd_check_26_statement']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_check_26_statement_text" id="txt_check_26_statement_text" size="20" value="<?php echo $row['check_26_statement_text']; ?>"  /></td></tr>


<tr><td><label><b>Any Other Information</b></label></td><td><input type="text" name="txt_any_other_information" id="txt_any_other_information" size="50" value="<?php echo $row['any_other_information']; ?>"></td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="25" value="<?php echo dateconvert($row['bill_date']); ?>"/></td></tr>

<tr><td><label><b>Amount</b></label></td><td><input type="text" name="txt_amount" id="txt_amount" size="50" value="<?php echo $row['amount']; ?>"></td></tr>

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
echo "<option value = '$row[work_done_by]' selected = 'selected'>$row42[emp_name]</option>";

while($row_emp_work_done_by = mysql_fetch_array($result)) 
{
echo "<option value='$row_emp_work_done_by[emp_no]'>$row_emp_work_done_by[emp_name]</option>";
}

?>
</select></td></tr>


</table>


<?php
}      //end of featch value from db
?>


</html>
