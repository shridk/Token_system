
<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$itr_no= $_POST['itr_no'];
$token_no =$_POST['token_no'];
$date = $_POST['date'];
$name_of_frim = $_POST['name_of_frim'];
$contitution = $_POST['contitution'];
$name_of_authorised_signatory = $_POST['name_of_authorised_signatory'];

$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pincode'];

$nature_of_business = $_POST['nature_of_business'];
$account_maintained = $_POST['account_maintained'];
$lic_ppf= $_POST['lic_ppf'];
$ulip_mutul_funds= $_POST['ulip_mutul_funds'];
$education_fees= $_POST['education_fees'];
$housing_loan= $_POST['housing_loan'];
$mediclaim= $_POST['mediclaim'];
$donations= $_POST['donations'];
$rent_paid= $_POST['rent_paid'];
$physically_handicapped = $_POST['physically_handicapped'];
$details_of_investment_during_year= $_POST['details_of_investment_during_year'];
$details_of_assets_addition_during_year= $_POST['details_of_assets_addition_during_year'];
$explanation_of_bank_accounts= $_POST['explanation_of_bank_accounts'];
$estimated_charges= $_POST['estimated_charges'];
$details_of_bank_accounts= $_POST['details_of_bank_accounts'];
$details_of_cash_deposited= $_POST['details_of_cash_deposited'];
$check_26_statment= $_POST['check_26_statment'];
$details_of_bank_accounts= $_POST['details_of_bank_accounts'];
$details_of_cash_deposited= $_POST['details_of_cash_deposited'];
$check_26_statment= $_POST['check_26_statment'];
$check_advance_tax_and_tds_details= $_POST['check_advance_tax_and_tds_details'];
$details_of_receipts_and_payments= $_POST['details_of_receipts_and_payments'];
$details_of_abnormal_transactions= $_POST['details_of_abnormal_transactions'];
$details_of_payment_of_statutory_dues= $_POST['details_of_payment_of_statutory_dues'];
$housing_loan_other_loan_statements= $_POST['housing_loan_other_loan_statements'];
$form_no_16= $_POST['form_no_16'];
$if_capital_asset_sold_purchase_details= $_POST['if_capital_asset_sold_purchase_details'];
$if_nri_get_passport_copy= $_POST['if_nri_get_passport_copy'];
$bill_no= $_POST['bill_no'];
$bill_date= $_POST['bill_date'];
$amount= $_POST['amount'];
$prepared_by= $_POST['prepared_by'];
$work_done_by= $_POST['work_done_by'];
$approved_by= $_POST['approved_by'];
$itr_category= $_POST['itr_category'];

//$cust_code = $_POST['cust_code'];
$year=$_POST['year'];
$pan_number=$_POST['pan_number'];

//echo "itr_category".$itr_category;

$sq_table_name = mysql_query("select table_name from tasks where task_name='$itr_category'");
$row_table_name = mysql_fetch_assoc($sq_table_name);	
$itr_table_name = $row_table_name['table_name'];

$itr_table_name =$_POST['table_name'];

$details_of_investment_during_year=$_POST['details_of_investment_during_year'];
$pan_no_for_donation=$_POST['pan_no_for_donation'];
$name_of_foundation=$_POST['name_of_foundation'];
$donation_amount=$_POST['donation_amount'];
$housing_loan_statements=$_POST['housing_loan_statements'];
$housing_loan_interest_amount=$_POST['housing_loan_interest_amount'];
$housing_loan_principal_amount=$_POST['housing_loan_principal_amount'];
$housing_other_loan_statements=$_POST['housing_other_loan_statements'];
$drawings_amount=$_POST['drawings_amount'];
$shares_sale_purchase_ledger=$_POST['shares_sale_purchase_ledger'];
$sale_purchase_property_index2=$_POST['sale_purchase_property_index2'];
$income_from_other_interest=$_POST['income_from_other_interest'];

$dividend=$_POST['dividend'];
$other_income=$_POST['other_income'];
$housing_loan_statements_other=$_POST['housing_loan_statements_other'];
$housing_property=$_POST['housing_property'];
$housing_property_amount=$_POST['housing_property_amount'];
$interest_on_housing_loan_amount=$_POST['interest_on_housing_loan_amount'];
$municipal_tax_paid_amount=$_POST['municipal_tax_paid_amount'];
$other_expeness_amount=$_POST['other_expeness_amount'];
$agricultural_income=$_POST['agricultural_income'];
$exempt_income=$_POST['exempt_income'];
$if_nri_stay_182_days=$_POST['if_nri_stay_182_days'];

$txt_chk_lic_ppf=$_POST['txt_chk_lic_ppf'];
$txt_chk_ulip_mutul_funds=$_POST['txt_chk_ulip_mutul_funds'];
$txt_chk_education_fees=$_POST['txt_chk_education_fees'];
$txt_chk_housing_loan=$_POST['txt_chk_housing_loan'];
$txt_chk_mediclaim=$_POST['txt_chk_mediclaim'];
$txt_chk_rent_paid=$_POST['txt_chk_rent_paid'];
$txt_chk_physically_handicapped=$_POST['txt_chk_physically_handicapped'];


$dbconnect->update_income_tax_return($itr_no, $token_no, $date, $name_of_frim, $contitution, $name_of_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,  $nature_of_business,  $account_maintained, $lic_ppf, $ulip_mutul_funds, $education_fees, $housing_loan, $mediclaim, $donations , $rent_paid, $physically_handicapped, $details_of_investment_during_year, $details_of_assets_addition_during_year, $explanation_of_bank_accounts, $estimated_charges, $details_of_bank_accounts, $details_of_cash_deposited, $check_26_statment,$check_advance_tax_and_tds_details,$details_of_receipts_and_payments,$details_of_abnormal_transactions,$details_of_payment_of_statutory_dues,$housing_loan_other_loan_statements,$form_no_16,$if_capital_asset_sold_purchase_details,$if_nri_get_passport_copy,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by, $approved_by,$itr_table_name,
$details_of_investment_during_year,$pan_no_for_donation,$name_of_foundation,$donation_amount,$housing_loan_statements,$housing_loan_interest_amount,$housing_loan_principal_amount,$housing_other_loan_statements,$drawings_amount,$shares_sale_purchase_ledger,$sale_purchase_property_index2,$income_from_other_interest,$dividend,$other_income,$housing_loan_statements_other,$housing_property,$housing_property_amount,$interest_on_housing_loan_amount,$municipal_tax_paid_amount,$other_expeness_amount,$agricultural_income,$exempt_income,$if_nri_stay_182_days,$txt_chk_lic_ppf,$txt_chk_ulip_mutul_funds,$txt_chk_education_fees,$txt_chk_housing_loan,$txt_chk_mediclaim,$txt_chk_rent_paid,$txt_chk_physically_handicapped);

?>