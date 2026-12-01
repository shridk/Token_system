<?php
include("../model/Model_forms.php");
$dbconnect = new Model();


$vcc_no=$_POST['vcc_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_firm=$_POST['name_firm'];
$radio_constitution=$_POST['radio_constitution'];

$name_authorised_signatory=$_POST['name_authorised_signatory'];

$address_of_business_place1 = $_POST['address_of_business_place1'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];

$letterhead_stamp=$_POST['letterhead_stamp'];
$cancellation_shop_license=$_POST['cancellation_shop_license'];
$original_vat_cst_certi=$_POST['original_vat_cst_certi'];
$diss_partnership_firm=$_POST['diss_partnership_firm'];
$last_return_challan=$_POST['last_return_challan'];
$form103=$_POST['form103'];
$estimated_charges=$_POST['estimated_charges'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$dbconnect->update_vat_cst_cancellation(
$vcc_no,$date,$token_no,$name_firm,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$letterhead_stamp,$cancellation_shop_license,$original_vat_cst_certi,$diss_partnership_firm,$last_return_challan,$form103,$estimated_charges,$prepared_by,$work_done_by);

?>
