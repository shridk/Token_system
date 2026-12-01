<?php

include("../model/Model_forms.php");
$dbconnect = new Model();

$ssir_no=$_POST['ssir_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$constitution=$_POST['constitution'];
$name_of_authorized_signatory=$_POST['name_of_authorized_signatory'];

$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pin_code=$_POST['pin_code'];

$electricity_bill_owned_b=$_POST['electricity_bill_owned_b'];
$muncipal_tax_reciept_owned_b=$_POST['muncipal_tax_reciept_owned_b'];
$passport_owned_b=$_POST['passport_owned_b'];
$driving_license_owned_b=$_POST['driving_license_owned_b'];
$election_card_owned_b=$_POST['election_card_owned_b'];

$other_owned_b=$_POST['other_owned_b'];
$txt_other_owned_b=$_POST['txt_other_owned_b'];


$electricity_bill_rented_b=$_POST['electricity_bill_rented_b'];
$muncipal_tax_reciept_rented_b=$_POST['muncipal_tax_reciept_rented_b'];
$certificate_rented_b=$_POST['certificate_rented_b'];

$other_rented_b=$_POST['other_rented_b'];
$txt_other_rented_b=$_POST['txt_other_rented_b'];

$electricity_bill_owned_r=$_POST['electricity_bill_owned_r'];

$muncipal_tax_reciept_owned_r=$_POST['muncipal_tax_reciept_owned_r'];
$passport_owned_r=$_POST['passport_owned_r'];
$driving_license_owned_r=$_POST['driving_license_owned_r'];
$election_card_owned_r=$_POST['election_card_owned_r'];

$other_owned_r=$_POST['other_owned_r'];
$txt_other_owned_r=$_POST['txt_other_owned_r'];


$electricity_bill_rented_r=$_POST['electricity_bill_rented_r'];
$muncipal_tax_reciept_rented_r=$_POST['muncipal_tax_reciept_rented_r'];
$certificate_rented_r=$_POST['certificate_rented_r'];

$other_rented_r=$_POST['other_rented_r'];
$txt_other_rented_r=$_POST['txt_other_rented_r'];


$date_of_commencement=$_POST['date_of_commencement'];
$estimated_charges=$_POST['estimated_charges'];
$shop_act_license=$_POST['shop_act_license'];
$grampanchayat_noc=$_POST['grampanchayat_noc'];
$pan=$_POST['pan'];
$pan_text=$_POST['pan_text'];


$details_of_plant_and_machinary_owned=$_POST['details_of_plant_and_machinary_owned'];
$place_of_business=$_POST['place_of_business'];

$place_of_business_text=$_POST['place_of_business_text'];


$name_of_bank=$_POST['name_of_bank'];
$branch=$_POST['branch'];
$account_number=$_POST['account_number'];
$micr_code=$_POST['micr_code'];
$request_letter=$_POST['request_letter'];
$electricity_load_in_factory=$_POST['electricity_load_in_factory'];
$partnership_deed=$_POST['partnership_deed'];
$memorandum_and_articles_of_association=$_POST['memorandum_and_articles_of_association'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$cust_code=$_POST['cust_code'];
$year=$_POST['year'];
$pan_number=$_POST['pan_number'];
/////////////New Chnages ///////////////////////
$area_of_location=$_POST['area_of_location'];
$nature_of_activity=$_POST['nature_of_activity'];
$land=$_POST['land'];
$building=$_POST['building'];
$plant_and_machinery=$_POST['plant_and_machinery'];
$other_fixed_asset=$_POST['other_fixed_asset'];
$total=$_POST['total'];
$investment_in_plant_and_machinery=$_POST['investment_in_plant_and_machinery'];
$total_value=$_POST['total_value'];
$hp=$_POST['hp'];
$kw=$_POST['kw'];
$managerial_and_officer_staff=$_POST['managerial_and_officer_staff'];
$supervisory_and_workers=$_POST['supervisory_and_workers'];
$whether_reg_under_factories_act=$_POST['whether_reg_under_factories_act'];
$sr_no=$_POST['sr_no'];
$name=$_POST['name'];
$item_code=$_POST['item_code'];
$imported_indigenous=$_POST['imported_indigenous'];
$annual_consumption_value=$_POST['annual_consumption_value'];
////////////////////////New chnages 6 May ///////////////////////
$nature_of_operation=$_POST['nature_of_operation'];
$commodity_dealt_in=$_POST['commodity_dealt_in'];
$category_of_business=$_POST['category_of_business'];
$annual_turn_over=$_POST['annual_turn_over'];
$annual_production=$_POST['annual_production'];
$annual_production_in_units=$_POST['annual_production_in_units'];
$date_of_intallation_machinery=$_POST['date_of_intallation_machinery'];
$stamp_and_signature_on_form=$_POST['stamp_and_signature_on_form'];

$owner_no_objection_certificate_if_rented_business_place=$_POST['owner_no_objection_certificate_if_rented_business_place'];
$owner_no_objection_certificate_if_rented=$_POST['owner_no_objection_certificate_if_rented'];


$dbconnect->add_ssi_registration($ssir_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$electricity_bill_rented_r,$other_owned_r,$txt_other_owned_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_text,$details_of_plant_and_machinary_owned,$place_of_business,$place_of_business_text,$name_of_bank,$branch,$account_number,$micr_code,$request_letter,$electricity_load_in_factory,$partnership_deed,$memorandum_and_articles_of_association,$prepared_by,$work_done_by,$cust_code,$year,$pan_number,$area_of_location,$nature_of_activity,$land,$building,$plant_and_machinery,$other_fixed_asset,$total,$investment_in_plant_and_machinery,$total_value,$hp,$kw,$managerial_and_officer_staff,$supervisory_and_workers,$whether_reg_under_factories_act,$sr_no,$name,$item_code,$imported_indigenous,$annual_consumption_value,$nature_of_operation,$commodity_dealt_in,$category_of_business,$annual_turn_over,$annual_production,$annual_production_in_units,$date_of_intallation_machinery,$stamp_and_signature_on_form,$owner_no_objection_certificate_if_rented_business_place,$owner_no_objection_certificate_if_rented);

?>
