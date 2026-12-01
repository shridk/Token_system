<?php

include("../model/Model_forms.php");
$dbconnect = new Model();

$vct_no=$_POST['vct_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$penalty=$_POST['penalty'];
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
$pan_number=$_POST['pan_number'];
$pan_of_premisis=$_POST['pan_of_premisis'];
$premisis_pan_number=$_POST['premisis_pan_number'];
$additional_place_of_business=$_POST['additional_place_of_business'];
$place_name=$_POST['place_name'];
$name_of_bank=$_POST['name_of_bank'];
$branch=$_POST['branch'];
$account_number=$_POST['account_number'];
$micr_code=$_POST['micr_code'];
$type_of_registration=$_POST['type_of_registration'];
$exceeding_turnover=$_POST['exceeding_turnover'];
$sale_purchase_bill=$_POST['sale_purchase_bill'];
$photo=$_POST['photo'];
$partnership_deed=$_POST['partnership_deed'];
$memorandum_and_articles_of_association=$_POST['memorandum_and_articles_of_association'];
$profession_tax_no=$_POST['profession_tax_no'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$type_of_constitution=$_POST['type_of_constitution'];
$status_of_signatory=$_POST['status_of_signatory'];
$sr_no=$_POST['sr_no'];
$date_of_sale=$_POST['date_of_sale'];
$bill_no=$_POST['bill_no'];
$name_and_address_of_vender=$_POST['name_and_address_of_vender'];
$commodity=$_POST['commodity'];
$amount=$_POST['amount'];
$sr_number=$_POST['sr_number'];
$date_of_purchase=$_POST['date_of_purchase'];
$bill_number=$_POST['bill_number'];
$name_and_address_of_vender_purchase=$_POST['name_and_address_of_vender_purchase'];
$rc_no=$_POST['rc_no'];
$commodity_purchase=$_POST['commodity_purchase'];
$amount_purchase=$_POST['amount_purchase'];


$comosition=$_POST['comosition'];
$comosition_payble=$_POST['comosition_payble'];

$chnage_in_constitution=$_POST['chnage_in_constitution'];
$cmb_chnage_in_constitution=$_POST['cmb_chnage_in_constitution'];
$part_transfer_of_business=$_POST['part_transfer_of_business'];
$cmb_part_transfer_of_business=$_POST['cmb_part_transfer_of_business'];
$full_transfer_of_business=$_POST['full_transfer_of_business'];
$cmb_full_transfer_of_business=$_POST['cmb_full_transfer_of_business'];
$voluntary_registration=$_POST['voluntary_registration'];
$name_of_introducing_dealer=$_POST['name_of_introducing_dealer'];
$tin_of_introducing_dealer_under_act=$_POST['tin_of_introducing_dealer_under_act'];
$date_of_effect_which=$_POST['date_of_effect_which'];
$exceeding_turnover_limit=$_POST['exceeding_turnover_limit'];

$main_nature=$_POST['main_nature'];
//$sub_nature=$_POST['sub_nature'];
$part_nature=$_POST['part_nature'];
//$part_sub_nature=$_POST['part_sub_nature'];
//$part_nature=$_POST['part_nature'];
//$part_sub_nature=$_POST['part_sub_nature'];
$cust_code=$_POST['cust_code'];
$year=$_POST['year'];

$owner_no_objection_certificate_business_place=$_POST['owner_no_objection_certificate_business_place'];
$owner_no_objection_certificate_address_place=$_POST['owner_no_objection_certificate_address_place'];

$chnage_in_constitution_with_effect_from=$_POST['chnage_in_constitution_with_effect_from'];
$chnage_in_constitution_rc_no=$_POST['chnage_in_constitution_rc_no'];
$part_transfer_of_business_tin=$_POST['part_transfer_of_business_tin'];
$part_transfer_of_business_with_effect_from=$_POST['part_transfer_of_business_with_effect_from'];
$full_transfer_of_business_with_effect=$_POST['full_transfer_of_business_with_effect'];
$full_transfer_of_business_tin=$_POST['full_transfer_of_business_tin'];


$dbconnect->add_vat_cst_registration($vct_no,$date,$token_no,$name_of_the_firm,$penalty,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_number,$pan_of_premisis,$premisis_pan_number,$additional_place_of_business,$place_name,$name_of_bank,$branch,$account_number,$micr_code,$type_of_registration,$exceeding_turnover,$sale_purchase_bill,$photo,$partnership_deed,$memorandum_and_articles_of_association,$profession_tax_no,$prepared_by,$work_done_by,$type_of_constitution,$status_of_signatory,$sr_no,$date_of_sale,$bill_no,$name_and_address_of_vender,$commodity,$amount,$sr_number,$date_of_purchase,$bill_number,$name_and_address_of_vender_purchase,$rc_no,$commodity_purchase,$comosition,$amount_purchase,$comosition_payble,$chnage_in_constitution,$cmb_chnage_in_constitution,$part_transfer_of_business,$cmb_part_transfer_of_business,$full_transfer_of_business,$cmb_full_transfer_of_business,$voluntary_registration,$name_of_introducing_dealer,$tin_of_introducing_dealer_under_act,$date_of_effect_which,$exceeding_turnover_limit,$main_nature,$part_nature,$cust_code,$year,$owner_no_objection_certificate_business_place,$owner_no_objection_certificate_address_place,$chnage_in_constitution_with_effect_from,$chnage_in_constitution_rc_no,$part_transfer_of_business_tin,$part_transfer_of_business_with_effect_from,$full_transfer_of_business_with_effect,$full_transfer_of_business_tin);

?>
