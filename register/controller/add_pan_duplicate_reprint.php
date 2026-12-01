<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pr_no=$_POST['pr_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name=$_POST['name'];
$name_of_father=$_POST['name_of_father'];
$date_of_birth=$_POST['date_of_birth'];
$address1=$_POST['address1'];
$address2=$_POST['address2'];
$address3=$_POST['address3'];
$address4=$_POST['address4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pin_code=$_POST['pin_code'];
$pan_no=$_POST['pan_no'];
$year=$_POST['year'];
$cust_code=$_POST['cust_code'];
$ration_card=$_POST['ration_card'];
$election_card=$_POST['election_card'];
$passport=$_POST['passport'];
$bank_account_passbook=$_POST['bank_account_passbook'];
$main_page_transaction_page=$_POST['main_page_transaction_page'];
$photo=$_POST['photo'];
$copy_of_pan=$_POST['copy_of_pan'];
$copy_of_pan=$_POST['copy_of_pan'];
$certificate_of_incorporation=$_POST['certificate_of_incorporation'];
$trust_deed_and_registration_certificate=$_POST['trust_deed_and_registration_certificate'];
$society_registration_certificate=$_POST['society_registration_certificate'];
$deed_of_association_of_persons=$_POST['deed_of_association_of_persons'];
$estimated_charges=$_POST['estimated_charges'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];


$dbconnect->add_pan_duplicate_reprint($pr_no,$date,$token_no,$name,$name_of_father,$date_of_birth,$address1,$address2,$address3,$address4,$city,$state,$pin_code,$pan_no,$year,$cust_code,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$photo,$copy_of_pan,$copy_of_pan,$certificate_of_incorporation,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by);

?>
