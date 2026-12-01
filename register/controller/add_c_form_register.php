<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$cfr_no=$_POST['cfr_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$rd_constitution=$_POST['rd_constitution'];
$name_of_authorized_signatory=$_POST['name_of_authorized_signatory'];
$address_of_business_place1 = $_POST['address_of_business_place1'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];
$pan_no=$_POST['pan_no'];
$financial_year=$_POST['financial_year'];
$cust_code=$_POST['cust_code'];
$cms_purchases_bill=$_POST['cms_purchases_bill'];
$shown_vat_return_Not_revised_return=$_POST['shown_vat_return_Not_revised_return'];
$vat_challan_paid=$_POST['vat_challan_paid'];

$estimated_charges=$_POST['estimated_charges'];

$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];
///////////////////////////////////////////////////////
$cfr_no_for_cms = $_POST['cfr_no_for_cms'];
$name_of_issuing_dealer = $_POST['name_of_issuing_dealer'];
$email = $_POST['email'];
$cst_tin = $_POST['cst_tin'];
$location_of_main_pob = $_POST['location_of_main_pob'];
$date_of_application = $_POST['date_of_application'];
$mobile_no = $_POST['mobile_no'];

$sr_no = $_POST['sr_no'];
$form_type = $_POST['form_type'];
$name_of_the_form_accepting_dealer = $_POST['name_of_the_form_accepting_dealer'];
$cst_rc = $_POST['cst_rc'];
$period_of_transaction_from = $_POST['period_of_transaction_from'];
$period_of_transaction_to = $_POST['period_of_transaction_to'];
$total_no_transaction = $_POST['total_no_transaction'];
$total_value_of_transaction_including_tax = $_POST['total_value_of_transaction_including_tax'];

$description_of_goods = $_POST['description_of_goods'];
$email_id = $_POST['email_id'];
$mob_no = $_POST['mob_no'];



$dbconnect->add_c_form_register($cfr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$cms_purchases_bill,$shown_vat_return_Not_revised_return,$vat_challan_paid,$estimated_charges,$prepared_by,$work_done_by,$cfr_no_for_cms,$name_of_issuing_dealer,$email,$cst_tin,$location_of_main_pob,$date_of_application,$mobile_no,$sr_no,$form_type,$name_of_the_form_accepting_dealer,$cst_rc,$period_of_transaction_from,$period_of_transaction_to,$total_no_transaction,$total_value_of_transaction_including_tax,$description_of_goods,$email_id,$mob_no);

?>