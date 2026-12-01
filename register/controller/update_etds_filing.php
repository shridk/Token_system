<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$etf_no = $_POST['etf_no'];
$token_no =$_POST['token_no'];
$date = $_POST['date'];
$name_of_frim = $_POST['name_of_frim'];
$tan_number = $_POST['tan_number'];
//$name = $_POST['name'];
$address1 = $_POST['address1'];
$address2 = $_POST['address2'];
$address3 = $_POST['address3'];
$address4= $_POST['address4'];
$city= $_POST['city'];
$state= $_POST['state'];
$pincode= $_POST['pincode'];
$pan_no= $_POST['pan_no'];
$financial_year= $_POST['financial_year'];
$cust_code= $_POST['cust_code'];

$type_of_return = $_POST['type_of_return'];
$information_about_return= $_POST['information_about_return'];

$rate_of_tds_contractors= $_POST['rate_of_tds_contractors'];
$amount_paid_contractors= $_POST['amount_paid_contractors'];
$amount_deducted_as_tds_contractors= $_POST['amount_deducted_as_tds_contractors'];

$rate_of_tds_interest= $_POST['rate_of_tds_interest'];
$amount_paid_interest= $_POST['amount_paid_interest'];
$amount_deducted_as_tds_interest= $_POST['amount_deducted_as_tds_interest'];

$rate_of_tds_commission_brokerage= $_POST['rate_of_tds_commission_brokerage'];
$amount_paid_commission_brokerage= $_POST['amount_paid_commission_brokerage'];
$amount_deducted_as_tds_commission_brokerage= $_POST['amount_deducted_as_tds_commission_brokerage'];

$rate_of_tds_professional_fess= $_POST['rate_of_tds_professional_fess'];
$amount_paid_professional_fess= $_POST['amount_paid_professional_fess'];
$amount_deducted_as_tds_professional_fess= $_POST['amount_deducted_as_tds_professional_fess'];

$rate_of_tds_rent= $_POST['rate_of_tds_rent'];
$amount_paid_rent= $_POST['amount_paid_rent'];
$amount_deducted_as_tds_rent= $_POST['amount_deducted_as_tds_rent'];

$rate_of_tds_salary= $_POST['rate_of_tds_salary'];
$amount_paid_salary= $_POST['amount_paid_salary'];
$amount_deducted_as_tds_salary= $_POST['amount_deducted_as_tds_salary'];

$rate_of_tds_other= $_POST['rate_of_tds_other'];
$amount_paid_other= $_POST['amount_paid_other'];
$amount_deducted_as_tds_other= $_POST['amount_deducted_as_tds_other'];

$details_of_tds_payment_made= $_POST['details_of_tds_payment_made'];

$bank_name= $_POST['bank_name'];
$account_no= $_POST['account_no'];

/*$compile_all_data= $_POST['compile_all_data'];
$validate_the_e_tds= $_POST['validate_the_e_tds'];
$prepare_cd_and_submit= $_POST['prepare_cd_and_submit'];
*/
$estimated_charges= $_POST['estimated_charges'];
$bill_no= $_POST['bill_no'];
$bill_date= $_POST['bill_date'];
$amount= $_POST['amount'];
$prepared_by = $_POST['prepared_by'];
$work_done_by =$_POST['work_done_by'];
$approved_by = $_POST['approved_by'];

$total_rate_of_tds =$_POST['total_rate_of_tds'];
$total_amount_paid = $_POST['total_amount_paid'];
$total_amount_deducted_as_tds =$_POST['total_amount_deducted_as_tds'];
$branch_of_bank = $_POST['branch_of_bank'];
$amount_of_cheque = $_POST['amount_of_cheque'];




$dbconnect->update_etds_filing($etf_no, $token_no, $date, $name_of_frim, $tan_number, $address1,$address2,$address3,$address4,$city,$state,$pincode,$pan_no,$financial_year, $cust_code,$type_of_return, $information_about_return, $rate_of_tds_contractors,$amount_paid_contractors,$amount_deducted_as_tds_contractors,$rate_of_tds_interest,$amount_paid_interest,$amount_deducted_as_tds_interest,$rate_of_tds_commission_brokerage,$amount_paid_commission_brokerage,$amount_deducted_as_tds_commission_brokerage,$rate_of_tds_professional_fess,$amount_paid_professional_fess,$amount_deducted_as_tds_professional_fess,$rate_of_tds_rent,$amount_paid_rent,$amount_deducted_as_tds_rent, $rate_of_tds_salary,$amount_paid_salary,$amount_deducted_as_tds_salary,$rate_of_tds_other,$amount_paid_other,$amount_deducted_as_tds_other,$details_of_tds_payment_made,$bank_name,$account_no/*,$compile_all_data, $validate_the_e_tds, $prepare_cd_and_submit*/,$estimated_charges, $bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by,$total_rate_of_tds,$total_amount_paid,$total_amount_deducted_as_tds,$branch_of_bank,$amount_of_cheque);
//echo "Record inserted successfully";

?>