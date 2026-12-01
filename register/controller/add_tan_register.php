<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$tr_no=$_POST['tr_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name=$_POST['name'];
$name_of_partner_director_proprietor=$_POST['name_of_partner_director_proprietor'];
$date_of_incorporation=$_POST['date_of_incorporation'];
$address1=$_POST['address1'];
$address2=$_POST['address2'];
$address3=$_POST['address3'];
$address4=$_POST['address4'];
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
$other=$_POST['other'];
$pan_card_xerox=$_POST['pan_card_xerox'];
$deed_of_partnership=$_POST['deed_of_partnership'];
$certificate_of_incorporation=$_POST['certificate_of_incorporation'];
$trust=$_POST['trust'];
$trust_deed_and_registration_certificate=$_POST['trust_deed_and_registration_certificate'];
$society_registration_certificate=$_POST['society_registration_certificate'];
$deed_of_association_of_persons=$_POST['deed_of_association_of_persons'];
$estimated_charges=$_POST['estimated_charges'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];


$dbconnect->add_tan_register($tr_no,$date,$token_no,$name,$name_of_partner_director_proprietor,$date_of_incorporation,$address1,$address2,$address3,$address4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$address_of_communication,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$other,$pan_card_xerox,$deed_of_partnership,$certificate_of_incorporation,$trust,$trust,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by);

?>
