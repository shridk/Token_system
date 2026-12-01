<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pcr_no=$_POST['pcr_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$rd_constitution=$_POST['rd_constitution'];
$name_of_authorized_signatory=$_POST['name_of_authorized_signatory'];
$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$pin_code=$_POST['pin_code'];
$state=$_POST['state'];
$pan_no=$_POST['pan_no'];

$requirement_term_loan=$_POST['requirement_term_loan'];
$name_of_the_bank_term_loan=$_POST['name_of_the_bank_term_loan'];
$branch_term_loan=$_POST['branch_term_loan'];
$amount_term_loan=$_POST['amount_term_loan'];

$requirement_cash_credit=$_POST['requirement_cash_credit'];
$name_of_the_bank_cash_credit=$_POST['name_of_the_bank_cash_credit'];
$branch_cash_credit=$_POST['branch_cash_credit'];
$amount_cash_credit=$_POST['amount_cash_credit'];

$requirement_bank_guarantee=$_POST['requirement_bank_guarantee'];
$name_of_the_bank_guarantee=$_POST['name_of_the_bank_guarantee'];
$branch_guarantee=$_POST['branch_guarantee'];
$amount_guarantee=$_POST['amount_guarantee'];

$asset_purchase_quotation=$_POST['asset_purchase_quotation'];
$margin=$_POST['margin'];
$rate_of_interest=$_POST['rate_of_interest'];
$moratorium_period=$_POST['moratorium_period'];
$number_employee=$_POST['number_employee'];
$rd_registered_under_ssi=$_POST['rd_registered_under_ssi'];
$estimated_charges=$_POST['estimated_charges'];
$rd_pan_proprietor=$_POST['rd_pan_proprietor'];
$rd_biodata_proprietor=$_POST['rd_biodata_proprietor'];
$rd_if_partnership_firm_deed=$_POST['rd_if_partnership_firm_deed'];
$rd_if_private_lmt_comp_memo_artical=$_POST['rd_if_private_lmt_comp_memo_artical'];
$profession_tax_number=$_POST['profession_tax_number'];
$installed_capacity=$_POST['installed_capacity'];
$proposed_capacity=$_POST['proposed_capacity'];
$electricity_load=$_POST['electricity_load'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$year=$_POST['year'];
$cust_code=$_POST['cust_code'];

$dbconnect->add_project_report($pcr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$pin_code,$state,$pan_no,$requirement_term_loan,$name_of_the_bank_term_loan,$branch_term_loan,$amount_term_loan,$requirement_cash_credit,
$name_of_the_bank_cash_credit,$branch_cash_credit,$amount_cash_credit,$requirement_bank_guarantee,
$name_of_the_bank_guarantee,$branch_guarantee,$amount_guarantee,$asset_purchase_quotation,$margin,$rate_of_interest,$moratorium_period,$number_employee,$rd_registered_under_ssi,$estimated_charges,$rd_pan_proprietor,$rd_biodata_proprietor,$rd_if_partnership_firm_deed,$rd_if_private_lmt_comp_memo_artical,$profession_tax_number,$installed_capacity,$proposed_capacity,$electricity_load,$prepared_by,$work_done_by,$year,$cust_code);

?>