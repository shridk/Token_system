<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$str_no = $_POST['str_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_of_the_firm = $_POST['name_of_the_firm'];
$rd_constitution = $_POST['rd_constitution'];
$name_of_authorized_signatory = $_POST['name_of_authorized_signatory'];
$address_of_business_place1 = $_POST['address_of_business_place1'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$pin_code = $_POST['pin_code'];
$state = $_POST['state'];
$return_type = $_POST['return_type'];

$nature_of_service = $_POST['nature_of_service'];
$service_tax_number = $_POST['service_tax_number'];
$period_service_tax_return = $_POST['period_service_tax_return'];
$period_service_tax_return_to = $_POST['period_service_tax_return_to'];
$period_quarter_q3_q1 = $_POST['period_quarter_q3_q1'];
$billing_done = $_POST['billing_done'];
$billing_done_remark = $_POST['billing_done_remark'];
$bill_no = $_POST['bill_no'];
$amount = $_POST['amount'];
$amount_received = $_POST['amount_received'];
$amount_received_remark = $_POST['amount_received_remark'];
$service_tax_paid = $_POST['service_tax_paid'];
$service_tax_paid_remark = $_POST['service_tax_paid_remark'];
$set_off = $_POST['set_off'];
$set_off_remark = $_POST['set_off_remark'];
$rd_advance_service_tax_paid = $_POST['rd_advance_service_tax_paid'];
$advance_service_tax_paid_yes = $_POST['advance_service_tax_paid_yes'];
$rd_previous_set_off_balance = $_POST['rd_previous_set_off_balance'];
$previous_set_off_balance_yes = $_POST['previous_set_off_balance_yes'];
$any_other_information = $_POST['any_other_information'];
$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];

$cust_code = $_POST['cust_code'];
$year=$_POST['year'];
$pan_number=$_POST['pan_number'];
$upload_file= $_POST['upload_file'];
if($upload_file!='')
{
$file = $_SESSION['file_form'];

}
else
{
$file='';
}

$dbconnect->add_service_tax_return($str_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$pin_code,$state,$return_type,$nature_of_service,$service_tax_number,$period_service_tax_return,$period_service_tax_return_to,$period_quarter_q3_q1,$billing_done,$billing_done_remark,$bill_no,$amount,$amount_received,$amount_received_remark,$service_tax_paid,$service_tax_paid_remark,$set_off,$set_off_remark,$rd_advance_service_tax_paid,$advance_service_tax_paid_yes,$rd_previous_set_off_balance,$previous_set_off_balance_yes,$any_other_information,$prepared_by,$work_done_by,$cust_code,$year,$file,$pan_number);
?>
