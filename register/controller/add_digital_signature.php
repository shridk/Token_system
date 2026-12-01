<?php
include("../model/Model_forms.php");
$dbconnect = new Model();


$ds_no=$_POST['ds_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name=$_POST['name'];
$name_father=$_POST['name_father'];
$date_birth=$_POST['date_birth'];
$address_1=$_POST['address_1'];
$address_2=$_POST['address_2'];
$address_3=$_POST['address_3'];
$address_4=$_POST['address_4'];
$city=$_POST['city'];
$pin_code=$_POST['pin_code'];
$state=$_POST['state'];
$election_card=$_POST['election_card'];
$latest_electricity_bill=$_POST['latest_electricity_bill'];
$passport=$_POST['passport'];
$bank_account_passport=$_POST['bank_account_passport'];
$main_page_transaction_page=$_POST['main_page_transaction_page'];
$other=$_POST['other'];
$txt_other=$_POST['txt_other'];
$radio_proof_id=$_POST['radio_proof_id'];
$radio_photographs_signatory=$_POST['radio_photographs_signatory'];
$estimated_charges=$_POST['estimated_charges'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$cust_code=$_POST['cust_code'];
$year=$_POST['year'];
$pan_number=$_POST['pan_number'];

$dbconnect->add_digital_signature($ds_no,$date,$token_no,$name,$name_father,$date_birth,$address_1,$address_2,$address_3,$address_4,$city,$pin_code,$state,$election_card,$latest_electricity_bill,$passport,$bank_account_passport,$main_page_transaction_page,$other,$txt_other,$radio_proof_id,$radio_photographs_signatory,$estimated_charges,$prepared_by,$work_done_by,$cust_code,$year,$pan_number);

?>
