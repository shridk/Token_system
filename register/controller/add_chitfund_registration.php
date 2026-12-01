<?php

include("../model/Model_forms.php");
$dbconnect = new Model();

$cr_no=$_POST['cr_no'];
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
$pan_of_owner_premisis=$_POST['pan_of_owner_premisis'];

$place_of_business=$_POST['place_of_business'];
$place_of_business_text=$_POST['place_of_business_text'];
$name_of_bank=$_POST['name_of_bank'];
$branch=$_POST['branch'];
$account_number=$_POST['account_number'];
$micr_code=$_POST['micr_code'];
$profession_tax_certificates=$_POST['profession_tax_certificates'];
$company_letter_heads=$_POST['company_letter_heads'];

$photo=$_POST['photo'];
$profession_tax_no=$_POST['profession_tax_no'];
$partnership_deed=$_POST['partnership_deed'];
$memorandum_and_articles_of_association=$_POST['memorandum_and_articles_of_association'];
$covering_letter=$_POST['covering_letter'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$pan_number=$_POST['pan_number'];
$cust_code=$_POST['cust_code'];
$finacial_year=$_POST['finacial_year'];

$dbconnect->add_chitfund_registration($cr_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_of_owner_premisis,$place_of_business,$place_of_business_text,$name_of_bank,$branch,$account_number,$micr_code,$profession_tax_certificates,$company_letter_heads,$photo,$profession_tax_no,$partnership_deed,$memorandum_and_articles_of_association,$covering_letter,$prepared_by,$work_done_by,$cust_code,$finacial_year,$pan_number);

?>
