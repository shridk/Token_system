<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pr_no=$_POST['pr_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name=$_POST['name'];
$name_of_father=$_POST['name_of_father'];

$date_of_birth=$_POST['date_of_birth'];

$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pincode'];
$pan_no=$_POST['pan_no'];
$financial_year=$_POST['financial_year'];
$cust_code=$_POST['cust_code'];
$address_of_communication=$_POST['address_of_communication'];


$ration_card=$_POST['ration_card'];
$election_card=$_POST['election_card'];
$passport=$_POST['passport'];
$bank_account_passbook=$_POST['bank_account_passbook'];
$main_page_transaction_page=$_POST['main_page_transaction_page'];
$photo=$_POST['photo'];
$proof_of_date_of_birth=$_POST['proof_of_date_of_birth'];
$deed_of_partnership=$_POST['deed_of_partnership'];
$certificate_of_incorporation=$_POST['certificate_of_incorporation'];
$trust=$_POST['trust'];
$trust_deed_and_registration_certificate=$_POST['trust_deed_and_registration_certificate'];
$society_registration_certificate=$_POST['society_registration_certificate'];
$deed_of_association_of_persons=$_POST['deed_of_association_of_persons'];
$estimated_charges=$_POST['estimated_charges'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];


$dbconnect->add_pan_register($pr_no,$date,$token_no,$name,$name_of_father,$date_of_birth,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$address_of_communication,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$photo,$proof_of_date_of_birth,$deed_of_partnership,$certificate_of_incorporation,$trust,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by);

?>
