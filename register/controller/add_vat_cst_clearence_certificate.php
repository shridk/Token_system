<?php

include("../model/Model_forms.php");
$dbconnect = new Model();
$vccc_no=$_POST['vccc_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$constitution=$_POST['constitution'];
$name_of_authorized_signatory=$_POST['name_of_authorized_signatory'];

$period_clearance_certi_start=$_POST['period_clearance_certi_start'];
$period_clearance_certi_end=$_POST['period_clearance_certi_end'];
$vat_cst_return_challan=$_POST['vat_cst_return_challan'];

$vat_paid_challan=$_POST['vat_paid_challan'];

$profession_tax_challan=$_POST['profession_tax_challan'];
$vast_clearance_certificate=$_POST['vast_clearance_certificate'];

$txt_vast_clearance_certificate=$_POST['txt_vast_clearance_certificate'];

$estimated_charges=$_POST['estimated_charges'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$pan_no=$_POST['pan_no'];
$financial_year=$_POST['financial_year'];
$cust_code=$_POST['cust_code'];
$amount_recived=$_POST['amount_recived'];
$balance_amount=$_POST['balance_amount'];
$remaining_amount=$_POST['remaining_amount'];
$fess=$_POST['fess'];
//echo "add_vat_cst_clearence_certificate($vccc_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$period_clearance_certi_start,$period_clearance_certi_end,$vat_cst_return_challan,$vat_paid_challan,$profession_tax_challan,$vast_clearance_certificate,$txt_vast_clearance_certificate,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code,$amount_recived,$balance_amount,$remaining_amount,$fess);";
$dbconnect->add_vat_cst_clearence_certificate($vccc_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$period_clearance_certi_start,$period_clearance_certi_end,$vat_cst_return_challan,$vat_paid_challan,$profession_tax_challan,$vast_clearance_certificate,$txt_vast_clearance_certificate,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code,$amount_recived,$balance_amount,$remaining_amount,$fess);

?>
