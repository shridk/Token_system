<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$str_no = $_POST['str_no'];
$date=$_POST['date'];
$nwr_no =$_POST['nwr_no'];
$vn_no = $_POST['vn_no'];
$token_no = $_POST['token_no'];
$firm_name = $_POST['firm_name'];
$penalty = $_POST['penalty'];
$constitution = $_POST['constitution'];
$name_of_signatory= $_POST['name_of_signatory'];
$add_of_place= $_POST['add_of_place'];
$electricity_owned= $_POST['electricity_owned'];
$municipal_tax_receipt_owned= $_POST['municipal_tax_receipt_owned'];
$passport_owned= $_POST['passport_owned'];
$drive_license_owned= $_POST['drive_license_owned'];
$electricity_bill_rented= $_POST['electricity_bill_rented'];
$municipal_tax_receipt_rented = $_POST['municipal_tax_receipt_rented'];
$certificate_rented= $_POST['certificate_rented'];
$electricity_bill_address_owned= $_POST['electricity_bill_address_owned'];
$municipal_tax_receipt_address_owned= $_POST['municipal_tax_receipt_address_owned'];
$passport_address_owned= $_POST['passport_address_owned'];
$drive_license_address_owned= $_POST['drive_license_address_owned'];
$election_card_address_owned= $_POST['election_card_address_owned'];
$electricity_bill_address_rented= $_POST['electricity_bill_address_rented'];
$municipal_tax_receipt_address_rented= $_POST['municipal_tax_receipt_address_rented'];
$objection_certificate_address_rented= $_POST['objection_certificate_address_rented'];
$date_of_business = $_POST['date_of_business'];
$estimated_charges =$_POST['estimated_charges'];
$shop_act_license = $_POST['shop_act_license'];
$grampanchayat_objection_certificate = $_POST['grampanchayat_objection_certificate'];
$pan_of_proprietor = $_POST['pan_of_proprietor'];
$partnership1 = $_POST['partnership1'];
$pvt_ltd1 = $_POST['pvt_ltd1'];
$directors = $_POST['directors'];
$nature= $_POST['nature'];
$business_branch= $_POST['business_branch'];
$bank_name= $_POST['bank_name'];
$bank_branch= $_POST['bank_branch'];
$acc_no= $_POST['acc_no'];
$micr_code= $_POST['micr_code'];
$partnership_firm= $_POST['partnership_firm'];
$memorandum= $_POST['memorandum'];
$profession_tax= $_POST['profession_tax'];
$prepared_by= $_POST['prepared_by'];
$work_done_by= $_POST['work_done_by'];
$memorandum= $_POST['memorandum'];
$profession_tax= $_POST['profession_tax'];
$prepared_by= $_POST['prepared_by'];
$work_done_by= $_POST['work_done_by'];


$rent_agreement= $_POST['rent_agreement'];
$rent_agreement1= $_POST['rent_agreement1'];
$other1= $_POST['other1'];
$other1_desc= $_POST['other1_desc'];
$other2= $_POST['other2'];
$other2_desc= $_POST['other2_desc'];


$amt_received= $_POST['amt_received'];
$amount=$_POST['amount'];
$amt_by= $_POST['amt_by'];
$cheque_bank= $_POST['cheque_bank'];
$cheque_bank_branch= $_POST['cheque_bank_branch'];
$cheque_no= $_POST['cheque_no'];
$cheque_date= $_POST['cheque_date'];

$approved_by_client= $_POST['approved_by_client'];
$sanctioned_by= $_POST['sanctioned_by'];
$pan_no=$_POST['pan_no'];
$cust_code=$_POST['cust_code'];
$year=$_POST['year'];


$dbconnect->service_tax_reg($str_no,$date, $nwr_no, $vn_no, $token_no, $firm_name, $penalty,  $constitution, $name_of_signatory, $add_of_place, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented,
$date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by, $rent_agreement, $rent_agreement1, $other1, $other1_desc, $other2, $other2_desc, $amt_received,$amount, $amt_by, $cheque_bank, $cheque_bank_branch, $cheque_no, $cheque_date, $approved_by_client, $sanctioned_by,$pan_no,$cust_code,$year);
//echo "Record inserted successfully";

?>