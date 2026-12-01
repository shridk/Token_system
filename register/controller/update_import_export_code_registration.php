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
$contitution = $_POST['contitution'];

$name_of_signatory= $_POST['name_of_signatory'];


$address1= $_POST['address1'];
$address2= $_POST['address2'];
$address3= $_POST['address3'];
$address4= $_POST['address4'];
$city= $_POST['city'];
$state= $_POST['state'];
$pin_code= $_POST['pin_code'];
$pan_no= $_POST['pan_no'];
$finacial_year= $_POST['finacial_year'];
$cust_code= $_POST['cust_code'];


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
$approved_by= $_POST['approved_by'];


$moa_aoa= $_POST['moa_aoa'];
$cretificate_of_incorporation= $_POST['cretificate_of_incorporation'];
$list_of_directors= $_POST['list_of_directors'];
$bank_certificate_private_ltd= $_POST['bank_certificate_private_ltd'];
$partnership_deed_proff= $_POST['partnership_deed_proff'];
$list_of_all_partners= $_POST['list_of_all_partners'];
$address_of_proff= $_POST['address_of_proff'];
$bank_certificate_partnership= $_POST['bank_certificate_partnership'];
$bank_certificate= $_POST['bank_certificate'];

$company_letter_head_dup= $_POST['company_letter_head_dup'];
$passport_size_photo= $_POST['passport_size_photo'];

$dbconnect->update_import_export_code_registration($str_no,$date, $nwr_no, $vn_no, $token_no, $firm_name, $penalty, $contitution, $name_of_signatory, $address1,$address2,$address3,$address4,$city,$state,$pin_code,$pan_no,$finacial_year,$cust_code, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented,
$date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by,$approved_by,$moa_aoa,$cretificate_of_incorporation,$list_of_directors,$bank_certificate_private_ltd,$partnership_deed_proff,$list_of_all_partners,$address_of_proff,$bank_certificate_partnership,$bank_certificate,$company_letter_head_dup,$passport_size_photo);
//echo "Record inserted successfully";

?>