<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$regi_no = $_POST['regi_no'];
$date = $_POST['rg_date'];
$token_no = $_POST['token_no'];
$rg_name = $_POST['rg_name'];
$ay = $_POST['ay'];
$cpc_no = $_POST['cpc_no'];
$date_order = $_POST['date_order'];
//$resion_notice = $_POST['resion_notice'];
$incom_tax = $_POST['incom_tax'];

$total_tax = $_POST['total_tax'];
$contact_no = $_POST['contact_no'];
$estimated_charges = $_POST['estimated_charges'];
$client_reply = $_POST['client_reply'];
$bill_date = $_POST['bill_date'];
$bill_amount = $_POST['bill_amount'];
$reference_number = $_POST['reference_number'];
$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];
$cust_code = $_POST['cust_code'];
$year = $_POST['year'];
$pan_number=$_POST['pan_number'];



$address1=$_POST['address1'];
$address2=$_POST['address2'];
$address3=$_POST['address3'];
$address4=$_POST['address4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pincode'];
$date_of_birth=$_POST['date_of_birth'];
$type_of_notice=$_POST['type_of_notice'];

$depreciation=$_POST['depreciation'];

$tds_credit=$_POST['tds_credit'];
$self_assessment_tax_credit=$_POST['self_assessment_tax_credit'];
$difference_in_chapter_via=$_POST['difference_in_chapter_via'];
$non_issuance_of_refund=$_POST['non_issuance_of_refund'];
$difference_in_interest_calculation=$_POST['difference_in_interest_calculation'];
$fbt=$_POST['fbt'];
$difference_in_various_heads_of_income=$_POST['difference_in_various_heads_of_income'];
$refund_of_current_year=$_POST['refund_of_current_year'];
$other=$_POST['other'];
$date_of_receipt_of_the_notice=$_POST['date_of_receipt_of_the_notice'];
$due_date_for_replying_to_the_notice=$_POST['due_date_for_replying_to_the_notice'];
$gorss_total_income=$_POST['gorss_total_income'];
$details_of_original_return=$_POST['details_of_original_return'];
$type_of_itr=$_POST['type_of_itr'];
$rectification_done_for_rejected=$_POST['rectification_done_for_rejected'];
$tax_audit_applicable=$_POST['tax_audit_applicable'];
 

$dbconnect->add_rectification($regi_no,$date ,$token_no,$rg_name, $ay ,$cpc_no, $date_order , $incom_tax , $total_tax , $contact_no , $estimated_charges , 
 $client_reply ,$bill_date,$bill_amount,$reference_number, $prepared_by , $work_done_by, $cust_code, $year,$pan_number,$address1,$address2,$address3,$address4,$city,$state,$pincode,$date_of_birth,$type_of_notice,$depreciation,$tds_credit,$self_assessment_tax_credit,$difference_in_chapter_via,$non_issuance_of_refund,$difference_in_interest_calculation,$fbt,$difference_in_various_heads_of_income,$refund_of_current_year,$other,$date_of_receipt_of_the_notice,$due_date_for_replying_to_the_notice,$gorss_total_income,$details_of_original_return,$type_of_itr,$rectification_done_for_rejected,$tax_audit_applicable);

?>
