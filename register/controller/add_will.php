<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$will_no = $_POST['will_no'];
$token_no =$_POST['token_no'];
$date = $_POST['date'];
$name_of_person = $_POST['name_of_person'];
//$beneficiaries_name = $_POST['beneficiaries_name'];
$person_age = $_POST['person_age'];

$residential_address = $_POST['residential_address'];
$residential_address2 = $_POST['residential_address2'];
$residential_address3 = $_POST['residential_address3'];
$residential_address4 = $_POST['residential_address4'];

$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];

$reason_for_making_will = $_POST['reason_for_making_will'];
//$details_of_fixed_assets = $_POST['details_of_fixed_assets'];
//$details_of_fixed_investment= $_POST['details_of_fixed_investment'];
$details_of_loan= $_POST['details_of_loan'];
$nomination_made= $_POST['nomination_made'];
$nomination_name= $_POST['nomination_name'];
$medical_certificate= $_POST['medical_certificate'];
$estimated_charges= $_POST['estimated_charges'];
//$details_of_all_bank_accounts= $_POST['details_of_all_bank_accounts'];
$details_of_cash_in_hand = $_POST['details_of_cash_in_hand'];
//$relationship_with_beneficiaries= $_POST['relationship_with_beneficiaries'];
$previous_will= $_POST['previous_will'];
$why_changes_required= $_POST['why_changes_required'];
$executor_of_will= $_POST['executor_of_will'];
$custody_of_will= $_POST['custody_of_will'];
//$witness= $_POST['witness'];
$bill_no= $_POST['bill_no'];
$bill_date= $_POST['bill_date'];
$amount= $_POST['amount'];
$prepared_by = $_POST['prepared_by'];
$work_done_by =$_POST['work_done_by'];
$approved_by = $_POST['approved_by'];

$client_code = $_POST['client_code'];
$year =$_POST['year'];
$pan_number = $_POST['pan_number'];

$sr_no = $_POST['sr_no'];
$name_of_bank = $_POST['name_of_bank'];
$bank_account_no = $_POST['bank_account_no'];
$amount = $_POST['amount'];
$nominee = $_POST['nominee'];

$sir_no1 = $_POST['sir_no1'];
$name_of_assets1 = $_POST['name_of_assets1'];
$closing_book_value1 = $_POST['closing_book_value1'];
$market_value1 = $_POST['market_value1'];
$name_of_nominee1 = $_POST['name_of_nominee1'];
$benficiery_transferred1 = $_POST['benficiery_transferred1'];
$relation_with_benficiery1 = $_POST['relation_with_benficiery1'];

$sir_no2 = $_POST['sir_no2'];
$name_of_liability2 = $_POST['name_of_liability2'];
$closing_book_value2 = $_POST['closing_book_value2'];
$market_value2 = $_POST['market_value2'];
$name_of_nominee2 = $_POST['name_of_nominee2'];
$benficiery_transferred2 = $_POST['benficiery_transferred2'];
$relation_with_benficiery2 = $_POST['relation_with_benficiery2'];

$dbconnect->add_will($will_no, $token_no, $date, $name_of_person, $person_age, $residential_address,$residential_address2,$residential_address3,$residential_address4,$city,$state,$pincode,  $reason_for_making_will, $details_of_loan, $nomination_made, $nomination_name, $medical_certificate, $estimated_charges , $details_of_cash_in_hand, $previous_will, $why_changes_required, $executor_of_will, $custody_of_will, $bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by, $client_code, $year, $pan_number,$sr_no,$name_of_bank,$bank_account_no,$amount,$nominee,$sir_no1,$name_of_assets1,$closing_book_value1,$market_value1,$name_of_nominee1,$benficiery_transferred1,$relation_with_benficiery1,$sir_no2,$name_of_liability2,$closing_book_value2,$market_value2,$name_of_nominee2,$benficiery_transferred2,$relation_with_benficiery2);

?>