<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pr_no = $_POST['pr'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_part_firm = $_POST['name_part_firm'];
$regi_part_firm = $_POST['regi_part_firm'];

$part1_name = $_POST['part1_name'];
$part1_address = $_POST['part1_address'];
$part1_age = $_POST['part1_age'];
$part1_occu = $_POST['part1_occu'];

$part2_name = $_POST['part2_name'];
$part2_address = $_POST['part2_address'];
$part2_age = $_POST['part2_age'];
$part2_occu = $_POST['part2_occu'];

$part3_name = $_POST['part3_name'];
$part3_address = $_POST['part3_address'];
$part3_age = $_POST['part3_age'];
$part3_occu = $_POST['part3_occu'];

$part4_name = $_POST['part4_name'];
$part4_address = $_POST['part4_address'];
$part4_age = $_POST['part4_age'];
$part4_occu = $_POST['part4_occu'];

$nature_business = $_POST['nature_business'];
$amount_capital = $_POST['amount_capital'];
$stamp_reg_rs = $_POST['stamp_reg_rs'];
$address_firm = $_POST['address_firm'];
$remuneration_part = $_POST['remuneration_part'];
$intrest_capital = $_POST['intrest_capital'];
$profit_sharing = $_POST['profit_sharing'];
$rdb_bank_account_oper = $_POST['rdb_bank_account_oper'];
$rdb_duration_of_partnership = $_POST['rdb_duration_of_partnership'];
$estimat_charges = $_POST['estimat_charges'];
$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];

$bank_account_operation = $_POST['bank_account_operation'];
$duration_of_partnership = $_POST['duration_of_partnership'];
$pan_number = $_POST['pan_number'];
$cust_code = $_POST['cust_code'];
$year = $_POST['year'];

$dbconnect->add_partnership_reg($pr_no , $date , $token_no , $name_part_firm , $regi_part_firm  , 
$part1_name , $part1_address , $part1_age , $part1_occu , $part2_name , $part2_address , $part2_age , $part2_occu , 
$part3_name , $part3_address , $part3_age , $part3_occu , $part4_name , $part4_address , $part4_age , $part4_occu ,
$nature_business ,$amount_capital ,  $stamp_reg_rs , $address_firm , $remuneration_part , $intrest_capital , $profit_sharing , $rdb_bank_account_oper, 
 $rdb_duration_of_partnership , $estimat_charges , $prepared_by , $work_done_by,$bank_account_operation,$duration_of_partnership,$pan_number,$cust_code,$year);

?>
