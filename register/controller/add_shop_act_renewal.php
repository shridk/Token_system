<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pr_no = $_POST['pr_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_of_firm = $_POST['name_of_firm'];
$late_fee = $_POST['late_fee'];
$rdb_constitution = $_POST['rdb_constitution'];

$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pin_code=$_POST['pin_code'];

$period_of_renewa1=$_POST['period_of_renewa1'];
$period_of_renewa2=$_POST['period_of_renewa2'];
$shop_act_registration_no=$_POST['shop_act_registration_no'];

$original_shop_act_license = $_POST['original_shop_act_license'];
$estimated_charges = $_POST['estimated_charges'];
$pan_of_company = $_POST['pan_of_company'];
$pan_of_owner_of_premisis = $_POST['pan_of_owner_of_premisis'];
$number_of_employees = $_POST['number_of_employees'];

$change_in_number_of_employees = $_POST['change_in_number_of_employees'];
$rd_change_in_number_of_employees = $_POST['rd_change_in_number_of_employees'];

$change_of_address = $_POST['change_of_address'];
$rd_change_of_address = $_POST['rd_change_of_address'];

$business_branch = $_POST['business_branch'];
$rd_business_branch = $_POST['rd_business_branch'];


$amount_recieved = $_POST['amount_recieved'];
$amount_recieved_date = $_POST['amount_recieved_date'];
$certificate_recieved_on = $_POST['certificate_recieved_on'];
$other = $_POST['other'];
$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];

$pan_no = $_POST['pan_no'];
$finacial_year = $_POST['finacial_year'];
$cust_code = $_POST['cust_code'];
$whether_renewal_or_change = $_POST['whether_renewal_or_change'];
$change_in_ownership = $_POST['change_in_ownership'];
$change_in_business = $_POST['change_in_business'];
$change_in_ownership_info = $_POST['change_in_ownership_info'];
$change_in_business_info = $_POST['change_in_business_info'];
$new_address_of_electricity_bill = $_POST['new_address_of_electricity_bill'];
$new_address_index_2 = $_POST['new_address_index_2'];
$new_address_rent_agreement = $_POST['new_address_rent_agreement'];
$new_address_noc = $_POST['new_address_noc'];
$new_pan_of_copy = $_POST['new_pan_of_copy'];
$address_of_proff_change_person = $_POST['address_of_proff_change_person'];



$dbconnect->add_shop_act_renewal($pr_no,$date,$token_no,$name_of_firm,$late_fee,$rdb_constitution,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$original_shop_act_license,$period_of_renewa1,$period_of_renewa2,$shop_act_registration_no,$estimated_charges,$pan_of_company,$pan_of_owner_of_premisis,$number_of_employees,$change_in_number_of_employees,$rd_change_in_number_of_employees,$change_of_address,$rd_change_of_address,$business_branch,$rd_business_branch,$amount_recieved,$amount_recieved_date,$certificate_recieved_on,$other,$prepared_by,$work_done_by,$pan_no,$finacial_year,$cust_code,$whether_renewal_or_change,$change_in_ownership,$change_in_business,$change_in_ownership_info,$change_in_business_info,$new_address_of_electricity_bill,$new_address_index_2,$new_address_rent_agreement,$new_address_noc,$new_pan_of_copy,$address_of_proff_change_person);


?>

