<?php
include("../model/Model_forms.php");
$dbconnect = new Model();


$tpr_no=$_POST['tpr_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$payment_details=$_POST['payment_details'];
$cin_no=$_POST['cin_no'];

$period=$_POST['period'];
$period_to=$_POST['period_to'];

$name_client=$_POST['name_client'];
$company=$_POST['company'];
$income_tax=$_POST['income_tax'];
$vat=$_POST['vat'];
$service_tax=$_POST['service_tax'];
$tds=$_POST['tds'];
$prof_tax=$_POST['prof_tax'];
$interest=$_POST['interest'];
$e_payment_charges=$_POST['e_payment_charges'];
$fees_other=$_POST['fees_other'];
$total=$_POST['total'];
$cheque_number=$_POST['cheque_number'];
$cheque_date=$_POST['cheque_date'];
$bank=$_POST['bank'];
$branch=$_POST['branch'];
$receiver=$_POST['receiver'];
$attended_by=$_POST['attended_by'];
$authorised_by=$_POST['authorised_by'];

$cust_code = $_POST['cust_code'];
$year=$_POST['year'];
$pan_number=$_POST['pan_number'];
//$upload_file= $_POST['upload_file'];
/*if($upload_file!='')
{
$file = $_SESSION['file_form'];

}
else
{
$file='';
}*/
////////new chnages///////////////
$grand_total=$_POST['grand_total'];

$sr_no=$_POST['sr_no'];
$task_name=$_POST['task_name'];
$period_from_reciept=$_POST['period_from_reciept'];
$period_to_reciept=$_POST['period_to_reciept'];
$task_amount=$_POST['task_amount'];
$interst_amount = $_POST['interst_amount'];
$e_payment = $_POST['e_payment'];
$fees = $_POST['fees'];
$misc = $_POST['misc'];
$total = $_POST['total'];

$sr_no1 = $_POST['sr_no1'];
$task_name1 = $_POST['task_name1'];
$from_period_payment = $_POST['from_period_payment'];
$to_period_payment = $_POST['to_period_payment'];
$payment_amount = $_POST['payment_amount'];
$payment_interest_amount = $_POST['payment_interest_amount'];
$total_payment_amount = $_POST['total_payment_amount'];
$payment_date = $_POST['payment_date'];
$cin_number = $_POST['cin_number'];
$payment_total = $_POST['payment_total'];
$net_amount = $_POST['net_amount'];


$dbconnect->add_tax_payment_register($tpr_no,$date,$token_no,$payment_details,$cin_no,$period,$period_to,$name_client,$company,$pan_number,$year,$cust_code,$income_tax,$vat,$service_tax,$tds,$prof_tax,$interest,$e_payment_charges,$fees_other,$total,$cheque_number,$cheque_date,$bank,$branch,$receiver,$attended_by,$authorised_by,$grand_total,$sr_no,$task_name,$period_from_reciept,$period_to_reciept,$task_amount,$interst_amount,$e_payment,$fees,$misc,$total,$sr_no1,$task_name1,$from_period_payment,$to_period_payment,$payment_amount,$payment_interest_amount,$total_payment_amount,$payment_date,$cin_number,$payment_total,$net_amount);

?>
