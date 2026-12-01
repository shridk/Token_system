<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>


</head>
<body>
								<form action="../../report/income_tax_return.php" name="frm_income_tax_return"  method="post" target="_blank">
<table class="table" width="770" align="center" border="2">
<tr><td colspan="7"><center><h2>INCOME TAX RETURN</h2></center></td></tr>
<?php
//print_r($_POST);
//echo "table name".$_POST['txt_itr_table_name'];
//echo "form id".$_POST['txt_id'];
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

if ($_POST['txt_origin'] == 'client_token')
{
	$itr_table_name = $_POST['txt_itr_table_name'];
	$itr_form_code = $_POST['txt_id'];
	$sq = mysql_query("select * from $_POST[txt_itr_table_name] where itr_no='$_POST[txt_id]'");
	
	$sq_table_name = mysql_query("select task_name from tasks where table_name='$itr_table_name'");
	$row_task_name = mysql_fetch_assoc($sq_table_name);	
	$itr_category = $row_task_name['task_name'];
}
else if($_POST['txt_origin'] == 'from_find_client')
{
	$itr_table_name = $_POST['cmb_itr_category_for_print'];
	$itr_form_code = $_POST['txt_itr_no'];
	$sq_table_name = mysql_query("select task_name from tasks where table_name='$itr_table_name'");
	$row_task_name = mysql_fetch_assoc($sq_table_name);	
	$itr_category = $row_task_name['task_name'];
	$sq = mysql_query("select * from $itr_table_name where itr_no='$itr_form_code'");
	//echo "**".$sq;

}
else if($_POST['txt_origin'] == 'direct_update_forms')
{   
    $table_name=$_POST['txt_table_name'];
    $itr_table_name = $_POST['cmb_itr_category'];
	$itr_form_code = $_POST['txt_itr_no'];
	//$itr_table_name = $_POST['cmb_itr_category'];
	//$itr_category = $_POST['txt_form_name'];
		$sq_table_name = mysql_query("select task_name from tasks where table_name='$itr_table_name'");
		$row_task_name = mysql_fetch_assoc($sq_table_name);	
		$itr_category = $row_task_name['task_name'];
    $sq = mysql_query("select * from $table_name where itr_no='$itr_form_code'");
}
while($row = mysql_fetch_assoc($sq))
{
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>

<tr><td><b>ITR CATEGORY</b></td><td colspan="6"><input type="text" name="cmb_itr_category" id="cmb_itr_category" value="<?php echo $_POST['cmb_itr_category']; ?>"/></td></tr><tr><td><label><b>ITR No.<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_itr_no" id="txt_itr_no" size="10" value="<?php echo $row['itr_no']; ?>"  /><input type="text" name="txt_itr_no" id="txt_itr_no" size="10" value="<?php echo $row['itr_no']; ?>" style="display:none;" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td>
<td><b>TOKEN No.<font color="#FF0000">*</font></b></td>
<td><select name="cmb_token_no" id="cmb_token_no" style="width:90px" >
	<?php
	
	if ($_POST['txt_origin'] == 'client_token' || $_POST['txt_origin'] == 'from_find_client')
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
</td><td><b>DATE</b></td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y') ?>" size="8"/>
</tr>
<tr><td width="320"><label><b>NAME OF THE FIRM<font color="#FF0000">*</font></b></label></td><td colspan="7"><input type="text" name="txt_name_of_frim" id="txt_name_of_frim" size="50" value="<?php echo $row['name_of_the_firm'] ?>" />
</td>
</tr>

<tr><td><b>Finacial Year</b></td><td colspan="7"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" /></td></tr>

<tr><td><b>PAN Number</b></td><td colspan="7"><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>" /></td></tr>


<tr><td><label><b>CONSTITUTION<font color="#FF0000">*</font></b></label></td><td colspan="6"><input type="radio" name="chk_contitution" id ="chk_contitution" value="Proprietory"<?php 
{ if($row['constitution']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> /><b>Proprietor</b><input type="radio" name="chk_contitution" id ="chk_contitution" value="Partnership" <?php 
{ if($row['constitution']=='Partnership')  
{ ?> checked="checked" <?php } } ?>/><b>Partnership</b><input type="radio" name="chk_contitution" id ="chk_contitution" value="Private Limited" <?php { if($row['constitution']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/><b>Private Limited</b>

<input type="radio" name="chk_contitution" id ="chk_contitution" value="Salary" <?php { if($row['constitution']=='Salary')  
{ ?> checked="checked" <?php } }?> /><b>SALARY</b>
<input type="radio" name="chk_contitution" id ="chk_contitution" value="Other Income" <?php { if($row['constitution']=='Other Income')  
{ ?> checked="checked" <?php } }?> /><b>OTHER INCOME</b>
<input type="radio" name="chk_contitution" id ="chk_contitution" value="Partner" <?php { if($row['constitution']=='Partner')  
{ ?> checked="checked" <?php } }?> /><b>PARTNER</b>
</td></tr>


<tr><td><b>NAME OF AUTHORISED SIGNATORY</b></td><td colspan="6"><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="40" 
value="<?php echo $row['name_of_authorised_signatory'] ?>" /></td></tr>

<tr><td rowspan="4"><b>ADDRESS OF BUSINESS PLACE</b><font color="#FF0000">*</font></td><td colspan="6"><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value = "<?php {echo $row['address_of_business_place1']; }?>"/></td>
<tr><td colspan="6"><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  value = "<?php {echo $row['address_of_business_place2']; }?>"/></td></tr>
<tr><td colspan="6" ><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50"  value = "<?php {echo $row['address_of_business_place3']; }?>"/></td></tr>
<tr><td colspan="6"><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  value = "<?php {echo $row['address_of_business_place4']; }?>"/></td></tr>

<tr><td><b>CITY</b></td><td colspan="6"><input type="text" name="txt_city" id="txt_city"  value = "<?php {echo $row['city']; }?>"/></td></tr>
<tr><td><b>STATE</b></td><td colspan="6"><input type="text" name="txt_state" id="txt_state"  value = "<?php {echo $row['state']; }?>"/></td></tr>
<tr><td><b>PIN CODE</b></td><td colspan="6"><input type="text" name="txt_pincode" id="txt_pincode"  value = "<?php {echo $row['pincode']; }?>"/></td></tr>

<tr><td><b>NATURE OF BUSINESS</b></td><td colspan="6"><input type="text" name="txt_nature_of_business" id="txt_nature_of_business" size="40" value="<?php echo $row['nature_of_business'] ?>" /></td></tr>

<tr><td width="400"><b>WHETHER ACCOUNTS MAINTAINED BY US OR BY CLIENT</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_account_maintained" id="rdb_account_maintained" value="Yes" <?php { if($row['account_maintained_by']=='Yes')  
{ ?> checked="checked" <?php } }?>  /><b>No</b><input type="radio" name="rdb_account_maintained" id="rdb_account_maintained" value="No" <?php { if($row['account_maintained_by']=='No')  
{ ?> checked="checked" <?php } }?> /></td></tr>



<tr><td rowspan="5"><b>GET DETAILS OF INVESTMENTS MADE FOR THE PURPOSE OF SECTION 80 C</b></td></tr>

<!--NEW CHAGES -->
<tr><td colspan="5"><input type="checkbox" name="chk_lic_ppf" id="chk_lic_ppf" value="Lic Ppf" onchange="display_other_text(this.id)" <?php if($row['lic_ppf']!='')
{ ?> checked="checked" <?php }?> /><b>LIC PPF</b>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="text" name="txt_chk_lic_ppf" id="txt_chk_lic_ppf" size="50" value="<?php echo $row['txt_chk_lic_ppf'] ?>"/>
</td></tr>


<tr><td colspan="5"><input type="checkbox" name="chk_ulip_mutul_funds" id="chk_ulip_mutul_funds" onchange="display_other_text(this.id)" value="Ulip Mutul Funds" <?php if($row['ulip_mutual_funds']!='')
{ ?> checked="checked" <?php }?> /><b>ULIP MUTUL FUNDS</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="text" name="txt_chk_ulip_mutul_funds" id="txt_chk_ulip_mutul_funds" size="50"  value="<?php echo $row['txt_chk_ulip_mutul_funds'] ?>"/>
</td></tr>


<tr><td colspan="5"><input type="checkbox" name="chk_education_fees" id="chk_education_fees" onchange="display_other_text(this.id)" value="Education Fees" <?php if($row['educational_fees']!='')
{ ?> checked="checked" <?php }?> /><b>EDUCATIONAL FEES</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="text" name="txt_chk_education_fees" id="txt_chk_education_fees" size="50"  value="<?php echo $row['txt_chk_education_fees'] ?>"/>

</td></tr>


<tr><td colspan="6"><input type="checkbox" name="chk_housing_loan" id="chk_housing_loan" onchange="display_other_text(this.id)" value="Housing Loan" <?php if($row['housing_loan']!='')
{ ?> checked="checked" <?php }?> /><b>HOUSING LOAN</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="text" name="txt_chk_housing_loan" id="txt_chk_housing_loan" size="50"  value="<?php echo $row['txt_chk_housing_loan'] ?>"/>

</td></tr>



<tr><td rowspan="4"><b>GET DETAILS OF INVESTMENTS AND PAYMENTS FOR THE PURPOSE OF CHAPTER VI A</b></td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_mediclaim" id="chk_mediclaim" onchange="display_other_text(this.id)" value="Mediclaim" <?php if($row['mediclaim']!='')
{ ?> checked="checked" <?php }?> /><b>MEDICLAIM</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="text" name="txt_chk_mediclaim" id="txt_chk_mediclaim" size="50"  value="<?php echo $row['txt_chk_mediclaim'] ?>"/>

</td></tr>


<tr style="display:none"><td colspan="6"><input type="checkbox" name="chk_donations" id="chk_donations"  value="Donations" <?php if($row['donations']!='')
{ ?> checked="checked" <?php }?> /><b>DONATIONS</b></td></tr>



<tr><td colspan="6"><input type="checkbox" name="chk_rent_paid" id="chk_rent_paid" value="Rent Paid" onchange="display_other_text(this.id)" <?php if($row['rent_paid']!='')
{ ?> checked="checked" <?php }?> /><b>RENT PAID</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txt_chk_rent_paid" id="txt_chk_rent_paid" size="20"  value="<?php echo $row['txt_chk_rent_paid'] ?>"/>

</td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_physically_handicapped" id="chk_physically_handicapped"  onchange="display_other_text(this.id)" value="Physically Handicapped"  <?php if($row['physically_handicapped']!=''){ ?> checked="checked" <?php }?> /><b>PHYSICALLY HANDICAPPED</b>
<input type="text" align="left" name="txt_chk_physically_handicapped" id="txt_chk_physically_handicapped" size="17" 
value="<?php echo $row['txt_chk_physically_handicapped'] ?>" />


</td></tr>



<tr><td colspan="6"><b><center>DONATION</center></b></td></tr>

<tr><td><b>DONATION RECIEPT DETAILS</b></td><td colspan="6"><input type="text" name="txt_donation_recipt_details" id="txt_donation_recipt_details" size="20" value="<?php echo $row['details_of_investment_during_year_one'] ?>" /></td></tr>

<tr><td><b>PAN NUMBER OF THE PERSON TO WHOM DONATION IS GIVEN </b></td><td colspan="6"><input type="text" name="txt_pan_no_for_donation" id="txt_pan_no_for_donation" size="20" value="<?php echo $row['pan_no_for_donation'] ?>" /></td></tr>

<tr><td><b>NAME OF FOUNDATION</b></td><td colspan="6"><input type="text" name="txt_name_of_foundation" id="txt_name_of_foundation" size="20" value="<?php echo $row['name_of_foundation'] ?>" /></td></tr>

<tr><td><b>AMOUNT</b></td><td colspan="6"><input type="text" name="txt_donation_amount" id="txt_donation_amount" size="20" value="<?php echo $row['donation_amount'] ?>" /></td></tr>



<tr><td><b>GET DETAILS OF INVESTMENT MADE(OTHER THAN IN CLAUSE 7 & 8)DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_investment_during_year" id="txt_details_of_investment_during_year" size="40" value="<?php echo $row['details_of_investment_during_year'] ?>" /></td></tr>

<tr><td><b>GET DETAILS OF ASSETS ADDITION DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_assets_addition_during_year" id="txt_details_of_assets_addition_during_year" size="40" value="<?php echo $row['details_of_assets_addition_during_year'] ?>" /></td></tr>

<tr><td><b>GET EXPLANATION OF BANK ACCOUNTS ENTRIES BOTH DEBIT AND CREDIT</b></td><td colspan="5"><input type="text" name="txt_explanation_of_bank_accounts" id="txt_explanation_of_bank_accounts" size="40" value="<?php echo $row['explanation_of_bank_accounts'] ?>" /></td></tr>

<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FEES)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges'] ?>"  /></td></tr>

<tr><td><b>DETAILS OF ALL BANK ACCOUNTS WITH XEROX COPIES</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_details_of_bank_accounts" id="rdb_details_of_bank_accounts" value="RECEIVED" <?php if($row['details_of_bank_accounts']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="rdb_details_of_bank_accounts" id="rdb_details_of_bank_accounts" value="NOT RECEIVED" <?php if($row['details_of_bank_accounts']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>



<tr><td><b>DETAILS OF CASH DEPSITED DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_cash_deposited" id="txt_details_of_cash_deposited" size="40" value="<?php echo $row['details_of_cash_deposited'] ?>" /></td></tr>

<tr style="display:none;"><td><b>CHECK 26 AS STATMENT ON INCOME TAX DETAILS</b></td><td colspan="5"><input type="text" name="txt_check_26_statment" id="txt_check_26_statment" size="40"  
value="<?php echo $row['check26'] ?>" /></td></tr>

<tr style="display:none;"><td><b>CHECK ADVANCE TAX AND TDS DETAILS</b></td><td colspan="5"><input type="text" name="txt_check_advance_tax_and_tds_details" id="txt_check_advance_tax_and_tds_details" size="40"  value="<?php echo $row['chk_advance_tax_and_tds_details'] ?>" /></td></tr>

<tr style="display:none;"><td><b>RECEIPTS & PAYMENTS ABOVE Rs.20,000/- IN CASH -GET DETAILS</b></td><td colspan="5"><input type="text" name="txt_details_of_receipts_and_payments" id="txt_details_of_receipts_and_payments" size="40"  value="<?php echo $row['details_of_receipts_and_payments'] ?>" /></td></tr>

<tr><td><b>GET INFORMATION ABOUT ABNORMAL TRASACTION MADE DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_abnormal_transactions" id="txt_details_of_abnormal_transactions" size="40"  value="<?php echo $row['details_of_abnormal_transactions'] ?>" /></td></tr>

<tr><td><b>DETAILS OF PAYMENTS OF STATUTORY DUES LIKE VAT ,SERVICE TAX, EXCISE ,PROFWSSION TAX ETC. </b></td><td colspan="5"><input type="text" name="txt_details_of_payment_of_statutory_dues" id="txt_details_of_payment_of_statutory_dues" size="40"  value="<?php echo $row['details_of_payment_of_statutory_dues'] ?>" /></td></tr>

<!-----------------------------------------------------------------New Chnages---------------------->
<tr style="display:none"><td><b>GET HOUSING LOAN AND OTHER LOAN STATEMENTS</b></td><td colspan="5"><input type="text" name="txt_housing_loan_other_loan_statements" id="txt_housing_loan_other_loan_statements" size="40" /></td></tr>


<tr><td colspan="6"><b><center>HOUSING LOAN</center></b></td></tr>

<tr><td><b>LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_loan_statements" id="rdb_housing_loan_statements" value="RECEIVED" <?php if($row['housing_loan_statements']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="rdb_housing_loan_statements" id="rdb_housing_loan_statements" value="NOT RECEIVED" <?php if($row['housing_loan_statements']=='NOT RECEIVED'){ ?> checked="checked" <?php }?>   /></td></tr>

<tr><td><b>INTEREST AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_loan_interest_amount" id="txt_housing_loan_interest_amount" size="20" value="<?php echo $row['housing_loan_interest_amount'] ?>" /></td></tr>

<tr><td><b>PRINCIPAL AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_loan_principal_amount" id="txt_housing_loan_principal_amount" size="20" value="<?php echo $row['housing_loan_principal_amount'] ?>" /></td></tr>

<tr><td><b>OTHER LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_other_loan_statements" id="rdb_housing_other_loan_statements" value="RECEIVED" <?php if($row['housing_other_loan_statements_other']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="rdb_housing_other_loan_statements" id="rdb_housing_other_loan_statements" value="NOT RECEIVED" <?php if($row['housing_other_loan_statements_other']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>DRAWINGS AMOUNT </b></td><td colspan="5"><input type="text" name="txt_drawings_amount" id="txt_drawings_amount" size="20" value="<?php echo $row['drawings_amount'] ?>" /></td></tr>

<tr><td colspan="6"><center><b>CAPITAL ACCOUNT</b></center></td></tr>
<tr><td><b>SHARES SALE/ PURCHASE LEDGER</b></td><td colspan="6"><b>RECEIVED</b><input type="radio"  name="rdb_shares_sale_purchase_ledger" id="rdb_shares_sale_purchase_ledger" value="RECEIVED"  <?php if($row['shares_sale_purchase_ledger']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio"  name="rdb_shares_sale_purchase_ledger" id="rdb_shares_sale_purchase_ledger" value="NOT RECEIVED"  <?php if($row['shares_sale_purchase_ledger']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>IF SALE PURCHASE OF PROPERTY INDEX 2</b></td><td colspan="6"><b>RECEIVED</b><input type="radio"  name="rdb_sale_purchase_property_index2" id="rdb_sale_purchase_property_index2" value="RECEIVED" <?php if($row['sale_purchase_property_index2']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio"  name="rdb_sale_purchase_property_index2" id="rdb_sale_purchase_property_index2" value="NOT RECEIVED" <?php if($row['sale_purchase_property_index2']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td colspan="6"><b><center>INCOME FORM OTHER SOURCES</center></b></td></tr>

<tr><td><b>INTEREST</b></td><td colspan="5"><input type="text" name="txt_income_from_other_interest" id="txt_income_from_other_interest" size="20" value="<?php echo $row['income_from_other_interest'] ?>" /></td></tr>

<tr><td><b>DIVIDEND</b></td><td colspan="5"><input type="text" name="txt_dividend" id="txt_dividend" size="20" value="<?php echo $row['dividend'] ?>" /></td></tr>


<tr><td><b>OTHER INCOME </b></td><td colspan="5"><input type="text" name="txt_other_income" id="txt_other_income" size="20" value="<?php echo $row['other_income'] ?>" /></td></tr>

<tr style="display:none"><td><b>LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_loan_statements_other_source" id="rdb_housing_loan_statements_other_source" value="RECEIVED" <?php if($row['housing_loan_statements_other']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT   RECEIVED</b><input type="radio" name="rdb_housing_loan_statements_other_source" id="rdb_housing_loan_statements_other_source" value="NOT RECEIVED" <?php if($row['housing_loan_statements_other']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td colspan="6"><b><center>HOUSE PROPERTY</center></b></td></tr>

<tr><td><b>HOUSE PROPERTY</b></td><td colspan="5"><b>RENTED</b><input type="radio" name="rdb_housing_property" id="rdb_housing_property" value="RENTED" <?php if($row['housing_property']=='RENTED'){ ?> checked="checked" <?php }?> /><b>SELF OCCUPIED</b><input type="radio" name="rdb_housing_property" id="rdb_housing_property" value="SELF OCCUPIED" <?php if($row['housing_property']=='SELF OCCUPIED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_property_amount" id="txt_housing_property_amount" size="20" value="<?php echo $row['housing_property_amount'] ?>" /></td></tr>

<tr><td><b>INTEREST ON HOUSING LOAN AMOUNT</b></td><td colspan="5"><input type="text" name="txt_interest_on_housing_loan_amount" id="txt_interest_on_housing_loan_amount" size="20" value="<?php echo $row['interest_on_housing_loan_amount'] ?>"  /></td></tr>

<tr><td><b>MUNICIPAL TAX PAID AMOUNT</b></td><td colspan="5"><input type="text" name="txt_municipal_tax_paid_amount" id="txt_municipal_tax_paid_amount" size="20" value="<?php echo $row['municipal_tax_paid_amount'] ?>" /></td></tr>

<tr><td><b>OTHER EXPENSES AMOUNT</b></td><td colspan="5"><input type="text" name="txt_other_expeness_amount" id="txt_other_expeness_amount" size="20" value="<?php echo $row['other_expeness_amount'] ?>" /></td></tr>

<!---------------------------------------------------------------------------------------------------------------------->

<tr><td colspan="6"><center><b>OTHER</b></center></td></tr>

<tr><td><b>GET FORM NO 16 IN CASE OF SALARIED PERSONS</b></td><td colspan="5"><input type="text" name="txt_form_no_16" id="txt_form_no_16" size="40"  value="<?php echo $row['form_no_16'] ?>" /></td></tr>

<tr><td><b>IF ANY CAPITAL ASSET IS SOLD, GET PURCHASE AND SALE AGREEMENTS AND EXPENSES INCURRED COPIES</b></td><td colspan="5">
<b>RECEIVED</b><input type="radio" name="txt_if_capital_asset_sold_purchase_details" id="txt_if_capital_asset_sold_purchase_details" value="RECEIVED" <?php if($row['if_capital_asset_sold_purchase_details']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="txt_if_capital_asset_sold_purchase_details" id="txt_if_capital_asset_sold_purchase_details" value="NOT RECEIVED" <?php if($row['if_capital_asset_sold_purchase_details']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td>
</td></tr>

<!-----------------------------------New chnages------------------------------------------------------------------------>
<tr><td><b>AGRICULTURAL INCOME</b></td><td colspan="5"><input type="text" name="txt_agricultural_income" id="txt_agricultural_income" size="20" value="<?php echo $row['agricultural_income'] ?>" /></td></tr>

<tr><td><b>EXEMPT INCOME</b></td><td colspan="5"><input type="text" name="txt_exempt_income" id="txt_exempt_income" size="20" value="<?php echo $row['exempt_income'] ?>" /></td></tr>



<tr><td><b>IF NRI ASK IF STAY WAS FOR 182 DAYS OR NOT?</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_if_nri_stay_182_days" id="rdb_if_nri_stay_182_days" value="Yes"  <?php if($row['if_nri_stay_182_days']=='Yes'){ ?> checked="checked" <?php }?> /><b>No</b><input type="radio" name="rdb_if_nri_stay_182_days" id="rdb_if_nri_stay_182_days" value="No"  <?php if($row['if_nri_stay_182_days']=='No'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>WHETHER PASSPORT OF NRI RECEIVED OR NOT?</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_if_nri_get_passport_copy" id="rdb_if_nri_get_passport_copy" value="Yes"  <?php if($row['if_nri_get_passport_copy']=='Yes'){ ?> checked="checked" <?php }?> /><b>No</b><input type="radio" name="rdb_if_nri_get_passport_copy" id="rdb_if_nri_get_passport_copy" value="No"  <?php if($row['if_nri_get_passport_copy']=='No'){ ?> checked="checked" <?php }?> /></td></tr>
<!------------------------------------------------------------------------------------------------------------------------>


<tr><td colspan="7"><center><b>BILL NO</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no'] ?>" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" value="<?php echo dateconvert($row['bill_date']);?>" /><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" value="<?php echo $row['amount'] ?>" /></center></tr>


<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]'>$r1[emp_name]</option>";
}
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row11 = mysql_fetch_array($result1)) 
{
if($row11['emp_no'] != $row['prepared_by'])
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}
}

?>
</select>
</td></tr>


<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}
$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['work_done_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}

?>
</select>
</td></tr>
<tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row333 = mysql_fetch_array($result)) 
{
echo "<option value='$row333[emp_no]'>$row333[emp_name]</option>";
}

?>

</select>
</td></tr></table>

<?php } ?>
</body>
</html>
