<?php
include("../model/Model.php");
$dbconnect = new Model();

$token_no = $_POST['token_no'];
$date =$_POST['date'];
$visitors_name = $_POST['visitors_name'];
$client_name = $_POST['client_name'];
$company = $_POST['company'];
$contact_no = $_POST['contact_no'];
$intime = $_POST['intime'];
$outtime = $_POST['outtime'];
$email= $_POST['email'];
$client_reply= $_POST['client_reply'];
$status= $_POST['status'];
$department= $_POST['department'];
$visitor_remark= $_POST['visitor_remark'];
$office_remark= $_POST['office_remark'];
$attended_by= $_POST['attended_by'];
$mobile_no= $_POST['mobile_no'];

$tan_reg= $_POST['tan_reg'];
$pan_reg= $_POST['pan_reg'];
$shopact_reg= $_POST['shopact_reg'];
$shopact_renewal= $_POST['shopact_renewal'];
$shopact_cancellation= $_POST['shopact_cancellation'];
$income_tax_return= $_POST['income_tax_return'];
$vat_reg= $_POST['vat_reg'];
$type_of_ct= $_POST['type_of_ct'];
$form_name= $_POST['form_name'];
$year= $_POST['financial_year'];


$dbconnect->addclient($token_no, $date, $client_name, $visitors_name, $company, $contact_no, $intime, $outtime, $email, $client_reply,$status,$department,$visitor_remark, $office_remark, $attended_by,$tan_reg,$pan_reg,$shopact_reg, $shopact_renewal,$shopact_cancellation,$income_tax_return,$vat_reg, $type_of_ct,$mobile_no,$form_name,$year);
//echo "Record inserted successfully";
?>