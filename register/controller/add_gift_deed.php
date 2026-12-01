<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$gd_no = $_POST['gd_no'];
$token_no =$_POST['token_no'];
$date = $_POST['date'];
$name_of_the_person_giving_gift = $_POST['name_of_the_person_giving_gift'];
$age_of_person = $_POST['age_of_person'];
$residential_address = $_POST['residential_address'];
$residential_address2 = $_POST['residential_address2'];
$residential_address3 = $_POST['residential_address3'];
$residential_address4 = $_POST['residential_address4'];

$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];

$reason_for_gift = $_POST['reason_for_gift'];
$ownership_and_possession= $_POST['ownership_and_possession'];
$stamp_paper= $_POST['stamp_paper'];
$witness= $_POST['witness'];
$witness1= $_POST['witness1'];
$gift_registered= $_POST['gift_registered'];
$estimated_charges= $_POST['estimated_charges'];
$bill_no= $_POST['bill_no'];
$bill_date= $_POST['bill_date'];
$amount= $_POST['amount'];
$prepared_by = $_POST['prepared_by'];
$work_done_by =$_POST['work_done_by'];
$approved_by = $_POST['approved_by'];

$client_code = $_POST['client_code'];
$year =$_POST['year'];
$pan_number = $_POST['pan_number'];
$ownership_and_possession_gift = $_POST['ownership_and_possession_gift'];

$sr_no = $_POST['sr_no'];
$gift_to_be_given = $_POST['gift_to_be_given'];
$details = $_POST['details'];
$movable_inmovable = $_POST['movable_inmovable'];
$category = $_POST['category'];
$approx_value = $_POST['approx_value'];
$valued_by = $_POST['valued_by'];
$beneficiery_to_whom_gift_is_given = $_POST['beneficiery_to_whom_gift_is_given'];
$relation_with_beneficiery = $_POST['relation_with_beneficiery'];

$dbconnect->add_gift_deed($gd_no, $token_no, $date, $name_of_the_person_giving_gift, $age_of_person, $residential_address,$residential_address2,$residential_address3,$residential_address4,$city,$state,$pincode, $reason_for_gift, $ownership_and_possession, $stamp_paper, $witness, $witness1, $gift_registered, $estimated_charges,$bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by, $client_code, $year, $pan_number,$ownership_and_possession_gift,$sr_no,$gift_to_be_given,$details,$movable_inmovable,$category,$approx_value,$valued_by,$beneficiery_to_whom_gift_is_given,$relation_with_beneficiery);


?>