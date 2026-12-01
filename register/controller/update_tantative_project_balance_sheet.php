<?php
include("../model/Model_forms.php");
$dbconnect = new Model();


$tpbs_no = $_POST['tpbs_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_of_the_firm = $_POST['name_of_the_firm'];
$rd_constitution = $_POST['rd_constitution'];
$name_of_authorized_signatory = $_POST['name_of_authorized_signatory'];
$address_of_business_place1 = $_POST['address_of_business_place1'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];

$completion_date_stated=$_POST['completion_date_stated'];
$latest_balance_sheet_date=$_POST['latest_balance_sheet_date'];
$tentative_balance_sheet_to_be_submitted=$_POST['tentative_balance_sheet_to_be_submitted'];

$period1 = $_POST['period1'];
$period2 = $_POST['period2'];

$rd_requirment = $_POST['rd_requirment'];
$requirment_other = $_POST['requirment_other'];
$rd_asset_purchase_quotation = $_POST['rd_asset_purchase_quotation'];
$margin = $_POST['margin'];
$rate_of_interest = $_POST['rate_of_interest'];
$stock_in_hand = $_POST['stock_in_hand'];
$sundry_debtors = $_POST['sundry_debtors'];
$sundry_creditors = $_POST['sundry_creditors'];
$existing_turnover = $_POST['existing_turnover'];
$proposed_turnover = $_POST['proposed_turnover'];
$bill_number = $_POST['bill_number'];
$bill_date = $_POST['bill_date'];
$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];

$pan_no = $_POST['pan_no'];
$financial_year = $_POST['financial_year'];
$cust_code = $_POST['cust_code'];


$dbconnect->update_tantative_project_balance_sheet($tpbs_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$completion_date_stated,$latest_balance_sheet_date,$tentative_balance_sheet_to_be_submitted,$period1,$period2,$rd_requirment,$requirment_other,$rd_asset_purchase_quotation,$margin,$rate_of_interest,$stock_in_hand,$sundry_debtors,$sundry_creditors,$existing_turnover,$proposed_turnover,$bill_number,$bill_date,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code);

?>
