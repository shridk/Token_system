<?php

include("../model/Model_forms.php");
$dbconnect = new Model();

$ssic_no=$_POST['ssic_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$penalty=$_POST['penalty'];
$rd_constitution=$_POST['rd_constitution'];
$name_of_authorized_signatory=$_POST['name_of_authorized_signatory'];

$address_of_business_place1 = $_POST['address_of_business_place1'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];
$pan_no=$_POST['pan_no'];
$financial_year=$_POST['financial_year'];
$cust_code=$_POST['cust_code'];

$closing_down_of_business_activity=$_POST['closing_down_of_business_activity'];
$any_other_reason=$_POST['any_other_reason'];
$other_reason=$_POST['other_reason'];
$original_certificate_of_registration=$_POST['original_certificate_of_registration'];
$estimated_charges=$_POST['estimated_charges'];
$proof_showing_reason_for_cancellation=$_POST['proof_showing_reason_for_cancellation'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];


$dbconnect->update_ssi_cancellation($ssic_no,$date,$token_no,$name_of_the_firm,$penalty,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$closing_down_of_business_activity,$any_other_reason,$other_reason,$original_certificate_of_registration,$estimated_charges,$proof_showing_reason_for_cancellation,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code);

?>
