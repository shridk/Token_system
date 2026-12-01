<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$stc_no = $_POST['stc_no'];
$token_no =$_POST['token_no'];
$date = $_POST['date'];
$name_of_frim = $_POST['name_of_frim'];
$penalty_of_rs = $_POST['penalty_of_rs'];
$constitution = $_POST['constitution'];
$name_of_authorised_signatory = $_POST['name_of_authorised_signatory'];
//$address_of_business_place= $_POST['address_of_business_place'];

$address_of_business_place = $_POST['address_of_business_place'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pin_code = $_POST['pin_code'];


$reason_for_cancellation= $_POST['reason_for_cancellation'];
$reason_name= $_POST['reason_name'];
$origanal_certificate_of_registration= $_POST['origanal_certificate_of_registration'];
$estimated_charges= $_POST['estimated_charges'];
$proof_for_cancellation_or_registration= $_POST['proof_for_cancellation_or_registration'];
$prepared_by = $_POST['prepared_by'];
$work_done_by =$_POST['work_done_by'];
$approved_by = $_POST['approved_by'];

$pan_no=$_POST['pan_no'];
$cust_code=$_POST['cust_code'];
$year=$_POST['year'];


$dbconnect->add_service_tax_cancellation($stc_no, $token_no, $date, $name_of_frim, $penalty_of_rs, $constitution, $name_of_authorised_signatory, $address_of_business_place,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code, $reason_for_cancellation,$reason_name,$origanal_certificate_of_registration,$estimated_charges,$proof_for_cancellation_or_registration,$prepared_by, $work_done_by,$approved_by,$pan_no,$cust_code,$year);

?>