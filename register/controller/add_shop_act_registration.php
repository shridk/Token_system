<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$sar_no = $_POST['sar_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_of_firm = $_POST['name_of_firm'];
$radio_constitution = $_POST['radio_constitution'];
$name_of_authorised_signatory = $_POST['name_of_authorised_signatory'];
$address1 = $_POST['address1'];
$address2 = $_POST['address2'];
$address3 = $_POST['address3'];
$address4 = $_POST['address4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pin_code = $_POST['pin_code'];
$nature_of_business = $_POST['nature_of_business'];
$pan_of_company = $_POST['pan_of_company'];
$penalty = $_POST['penalty'];
$electricity_bill_owned = $_POST['electricity_bill_owned'];
$muncipal_tax_reciept_owned = $_POST['muncipal_tax_reciept_owned'];

$index_2 = $_POST['index_2'];

$other_owned_proof= $_POST['other_owned_proof'];
$electricity_bill_rented = $_POST['electricity_bill_rented'];
$muncipal_tax_reciept_rented = $_POST['muncipal_tax_reciept_rented'];
$certificate_rented = $_POST['certificate_rented'];

$rent_agreement = $_POST['rent_agreement'];
$noc = $_POST['noc'];

$other_rented_proof= $_POST['other_rented_proof'];
$number_of_employees = $_POST['number_of_employees'];
$date_of_commencement_of_business = $_POST['date_of_commencement_of_business'];
$estimated_charges = $_POST['estimated_charges'];
$pan_of_owner_of_premisis = $_POST['pan_of_owner_of_premisis'];
$business_branch = $_POST['business_branch'];
$partnership_deed = $_POST['partnership_deed'];
$private_limited= $_POST['private_limited'];
$bill_no = $_POST['bill_no'];
$bill_date = $_POST['bill_date'];
$amount_recieved = $_POST['amount_recieved'];
$certificate_recieved_on = $_POST['certificate_recieved_on'];
$shop_act_registration_no =$_POST['shop_act_registration_no'];
$other = $_POST['other'];
$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];
$approved_by = $_POST['approved_by'];

$finacial_year = $_POST['finacial_year'];
$partnership_deed_doc = $_POST['partnership_deed_doc'];
$all_partners_address_proff = $_POST['all_partners_address_proff'];
$moa_and_aoa = $_POST['moa_and_aoa'];
$certificate_of_incorporation = $_POST['certificate_of_incorporation'];
$pan_copies = $_POST['pan_copies'];
$cust_code = $_POST['cust_code'];
$pan_number = $_POST['pan_number'];
$dbconnect->add_shop_act_registration($sar_no ,$date,$token_no,$name_of_firm,$radio_constitution ,$name_of_authorised_signatory , $address1,$address2,$address3,$address4,$city,$state,$pin_code,$nature_of_business,$pan_of_company,$penalty,
$electricity_bill_owned ,$muncipal_tax_reciept_owned,$index_2,$other_owned_proof,$electricity_bill_rented ,$muncipal_tax_reciept_rented ,$certificate_rented,$rent_agreement,$noc,$other_rented_proof, $number_of_employees,$date_of_commencement_of_business,$estimated_charges,$pan_of_owner_of_premisis,$business_branch,$partnership_deed,$private_limited,$bill_no,$bill_date,$amount_recieved,$certificate_recieved_on,$shop_act_registration_no,$other, $prepared_by,$work_done_by,$approved_by,$partnership_deed_doc,$all_partners_address_proff,$moa_and_aoa,$certificate_of_incorporation,$pan_copies,$cust_code,$finacial_year,$pan_number);

?>
