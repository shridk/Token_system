<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$plcr_no = $_POST['plcr_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$proposed_name_of_company = $_POST['proposed_name_of_company'];
$alternative_name_company1 = $_POST['alternative_name_company1'];
$alternative_name_company2 = $_POST['alternative_name_company2'];
$alternative_name_company3 = $_POST['alternative_name_company3'];
$alternative_name_company4 = $_POST['alternative_name_company4'];
$alternative_name_company5 = $_POST['alternative_name_company5'];

$number_of_directors = $_POST['number_of_directors'];

$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pin_code=$_POST['pin_code'];
$pan_no=$_POST['pan_no'];

$near_police_station_address1=$_POST['near_police_station_address1'];
$near_police_station_address2=$_POST['near_police_station_address2'];
$near_police_station_address3=$_POST['near_police_station_address3'];
$near_police_station_address4=$_POST['near_police_station_address4'];
$near_police_station_city=$_POST['near_police_station_city'];
$near_police_station_state=$_POST['near_police_station_state'];
$near_police_station_pin_code=$_POST['near_police_station_pin_code'];

$main_obj_pro_company = $_POST['main_obj_pro_company'];

$electricity_bill_owned = $_POST['electricity_bill_owned'];
$muncipal_tax_reciept_owned = $_POST['muncipal_tax_reciept_owned'];
$passport_owned = $_POST['passport_owned'];
$driving_license_owned = $_POST['driving_license_owned'];
$election_card_owned = $_POST['election_card_owned'];

$other_owned = $_POST['other_owned'];
$txt_other_owned = $_POST['txt_other_owned'];

$electricity_bill_rented = $_POST['electricity_bill_rented'];
$muncipal_tax_reciept_rented = $_POST['muncipal_tax_reciept_rented'];
$certificate_rented = $_POST['certificate_rented'];

$other_rented = $_POST['other_rented'];
$txt_other_rented = $_POST['txt_other_rented'];

$nature_of_bussiness = $_POST['nature_of_bussiness'];
$estimated_charges = $_POST['estimated_charges'];
$pro_autho_capital = $_POST['pro_autho_capital'];
$pan_of_all_directors = $_POST['pan_of_all_directors'];
$radio_photographs_directors = $_POST['radio_photographs_directors'];
$director_share = $_POST['director_share'];

$director_share_text = $_POST['director_share_text'];

$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];

$cust_code=$_POST['cust_code'];
$year=$_POST['year'];

//////

//$reason_for_selecting_the_above_name=$_POST['reason_for_selecting_the_above_name'];
$type_of_company=$_POST['type_of_company'];
$public_private=$_POST['public_private'];
$category_of_company=$_POST['category_of_company'];
$sub_category_of_company=$_POST['sub_category_of_company'];
$other_objects_of_the_businiess=$_POST['other_objects_of_the_businiess'];
$paid_up_capital_of_company=$_POST['paid_up_capital_of_company'];
$face_value_per_share=$_POST['face_value_per_share'];
$noc_by_directors=$_POST['noc_by_directors'];
$owner_no_objection_certificate=$_POST['owner_no_objection_certificate'];
/////////////////////////////New 6 may changes //////////////////////////////
$alternative_name_company1_reason=$_POST['alternative_name_company1_reason'];
$alternative_name_company2_reason=$_POST['alternative_name_company2_reason'];
$alternative_name_company3_reason=$_POST['alternative_name_company3_reason'];
$alternative_name_company4_reason=$_POST['alternative_name_company4_reason'];
$alternative_name_company5_reason=$_POST['alternative_name_company5_reason'];

$dbconnect->add_private_limited_company_regi($plcr_no,$date,$token_no,$proposed_name_of_company,$alternative_name_company1,$alternative_name_company2,$alternative_name_company3,$alternative_name_company4,$alternative_name_company5,$number_of_directors,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$pan_no,$near_police_station_address1,$near_police_station_address2,$near_police_station_address3,$near_police_station_address4,$near_police_station_city,$near_police_station_state,$near_police_station_pin_code,$main_obj_pro_company,$electricity_bill_owned,$muncipal_tax_reciept_owned,$passport_owned,$driving_license_owned,$election_card_owned,$other_owned,$txt_other_owned,$electricity_bill_rented,$muncipal_tax_reciept_rented,$certificate_rented,$other_rented,$txt_other_rented,$nature_of_bussiness,$estimated_charges,$pro_autho_capital,$pan_of_all_directors,$radio_photographs_directors,$director_share,$director_share_text,$prepared_by,$work_done_by,$cust_code,$year,$type_of_company,$public_private,$category_of_company,$sub_category_of_company,$other_objects_of_the_businiess,$paid_up_capital_of_company,$face_value_per_share,$noc_by_directors,$owner_no_objection_certificate,$alternative_name_company1_reason,$alternative_name_company2_reason,$alternative_name_company3_reason,$alternative_name_company4_reason,$alternative_name_company5_reason);

?>
