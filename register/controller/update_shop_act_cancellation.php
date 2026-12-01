<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$sac_no = $_POST['sac_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_of_firm = $_POST['name_of_firm'];
$penalty = $_POST['penalty'];
$rdb_constitution = $_POST['rdb_constitution'];
$name_of_authorised_signatory = $_POST['name_of_authorised_signatory'];
$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pin_code=$_POST['pin_code'];
$renewal_validity1=$_POST['renewal_validity1'];
$renewal_validity2=$_POST['renewal_validity2'];
$original_shop_act_license = $_POST['original_shop_act_license'];
$shop_act_registration_no = $_POST['shop_act_registration_no'];

$estimated_charges = $_POST['estimated_charges'];
$since_when_cancellation_to_be_done = $_POST['since_when_cancellation_to_be_done'];
$any_shop_act_dues_upto_cancellation_date = $_POST['any_shop_act_dues_upto_cancellation_date'];
$amount_recieved = $_POST['amount_recieved'];
$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];


$pan_no = $_POST['pan_no'];
$finacial_year = $_POST['finacial_year'];
$cust_code = $_POST['cust_code'];
$application_in_writing_for_cancellation = $_POST['application_in_writing_for_cancellation'];


$dbconnect->update_shop_act_cancellation($sac_no ,$date , $token_no , $name_of_firm , $penalty , $rdb_constitution , $name_of_authorised_signatory , $address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code ,$renewal_validity1,$renewal_validity2,$original_shop_act_license ,$shop_act_registration_no, $estimated_charges , $since_when_cancellation_to_be_done , $any_shop_act_dues_upto_cancellation_date , $amount_recieved , $prepared_by , $work_done_by,$pan_no, $finacial_year, $cust_code,$application_in_writing_for_cancellation);

?>
