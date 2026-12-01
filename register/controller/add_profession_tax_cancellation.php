<?php
include("../model/Model_forms.php");
$dbconnect = new Model();


$ptc_no=$_POST['ptc_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_firm=$_POST['name_firm'];
$late_cancellation_interst=$_POST['late_cancellation_interst'];
$radio_constitution=$_POST['radio_constitution'];
$name_authorised_signatory=$_POST['name_authorised_signatory'];
$address_of_business_place1 = $_POST['address_of_business_place1'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];

$pan_no = $_POST['pan_no'];
$prof_tax_reg_no = $_POST['prof_tax_reg_no'];
$closure_of_shop_act = $_POST['closure_of_shop_act'];

$cross_65_year_age=$_POST['cross_65_year_age'];
$close_bussiness_activity=$_POST['close_bussiness_activity'];
$any_other_reasion=$_POST['any_other_reasion'];
$other_reson_details=$_POST['other_reson_details'];
$original_registration=$_POST['original_registration'];
$estimated_charges=$_POST['estimated_charges'];
$reasion_cancellation_of_registration=$_POST['reasion_cancellation_of_registration'];
$radio_type_registration=$_POST['radio_type_registration'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$cust_code = $_POST['cust_code'];
$year=$_POST['year'];
$rd_reasion_cancellation_of_registration=$_POST['rd_reasion_cancellation_of_registration'];

$dbconnect->add_profession_tax_cancellation(
$ptc_no,$date,$token_no,$name_firm,$late_cancellation_interst,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$prof_tax_reg_no,$closure_of_shop_act,$cross_65_year_age,$close_bussiness_activity,$any_other_reasion,$other_reson_details,$original_registration,$estimated_charges,$reasion_cancellation_of_registration,$radio_type_registration,$prepared_by,$work_done_by,$cust_code,$year,$rd_reasion_cancellation_of_registration);

?>
