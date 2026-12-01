<?php

include("../model/Model_forms.php");
$dbconnect = new Model();


$vcac_no=$_POST['vcac_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$constitution=$_POST['constitution'];
$name_of_authorized_signatory=$_POST['name_of_authorized_signatory'];
$old_address_of_business_place1=$_POST['old_address_of_business_place1'];
$old_address_of_business_place2=$_POST['old_address_of_business_place2'];
$old_address_of_business_place3=$_POST['old_address_of_business_place3'];
$old_address_of_business_place4=$_POST['old_address_of_business_place4'];
$old_city=$_POST['old_city'];
$old_pincode=$_POST['old_pincode'];
$old_state=$_POST['old_state'];
$new_address_of_business_place1=$_POST['new_address_of_business_place1'];
$new_address_of_business_place2=$_POST['new_address_of_business_place2'];
$new_address_of_business_place3=$_POST['new_address_of_business_place3'];
$new_address_of_business_place4=$_POST['new_address_of_business_place4'];
$new_city=$_POST['new_city'];
$new_pincode=$_POST['new_pincode'];
$new_state=$_POST['new_state'];
$electricity_bill_owned_b=$_POST['electricity_bill_owned_b'];
$muncipal_tax_reciept_owned_b=$_POST['muncipal_tax_reciept_owned_b'];
$other_owned_b=$_POST['other_owned_b'];
$txt_other_owned_b=$_POST['txt_other_owned_b'];

$electricity_bill_rented_b=$_POST['electricity_bill_rented_b'];
$muncipal_tax_reciept_rented_b=$_POST['muncipal_tax_reciept_rented_b'];
$certificate_rented_b=$_POST['certificate_rented_b'];
$other_rented_b=$_POST['other_rented_b'];
$txt_other_rented_b=$_POST['txt_other_rented_b'];

$pan=$_POST['pan'];
$pan_number=$_POST['pan_number'];
$shop_act_license=$_POST['shop_act_license'];
$letter=$_POST['letter'];
$estimated_charges=$_POST['estimated_charges'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$pan_no=$_POST['pan_no'];
$financial_year=$_POST['financial_year'];
$cust_code=$_POST['cust_code'];
$vat_tin=$_POST['vat_tin'];
$amount_recived=$_POST['amount_recived'];
$balance_amount=$_POST['balance_amount'];
$remaining_amount=$_POST['remaining_amount'];
$shop_act_lic=$_POST['shop_act_lic'];
$noc=$_POST['noc'];

$dbconnect->update_vat_cst_address_change($vcac_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$old_address_of_business_place1,$old_address_of_business_place2,$old_address_of_business_place3,$old_address_of_business_place4,$old_city,$old_pincode,$old_state,$new_address_of_business_place1,$new_address_of_business_place2,$new_address_of_business_place3,$new_address_of_business_place4,$new_city,$new_pincode,$new_state,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$pan,$pan_number,$shop_act_license,$letter,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code,$vat_tin,$amount_recived,$balance_amount,$remaining_amount,$shop_act_lic,$noc);

?>
