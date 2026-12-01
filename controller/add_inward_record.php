<?php
include("../model/Model.php");
$dbconnect = new Model();

$inward_no = $_POST['inward_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$cust_code = $_POST['cust_code'];
$c_b_no = $_POST['c_b_no'];
$receiver = $_POST['receiver'];

$sales_book_file_qty = $_POST['sales_book_file_qty'];
$sales_flat_file_qty = $_POST['sales_flat_file_qty'];
$sales_box_file_qty = $_POST['sales_box_file_qty'];

$sales_book_file_period = $_POST['sales_book_file_period'];
$sales_flat_file_period = $_POST['sales_flat_file_period'];
$sales_box_file_period = $_POST['sales_box_file_period'];

$sales_book_file_remark = $_POST['sales_book_file_remark'];
$sales_flat_file_remark = $_POST['sales_flat_file_remark'];
$sales_box_file_remark = $_POST['sales_box_file_remark'];

$purchase_flat_file_qty= $_POST['purchase_flat_file_qty'];
$purchase_box_file_qty= $_POST['purchase_box_file_qty'];

$purchase_flat_file_period= $_POST['purchase_flat_file_period'];
$purchase_box_file_period= $_POST['purchase_box_file_period'];

$purchase_flat_file_remark= $_POST['purchase_flat_file_remark'];
$purchase_box_file_remark= $_POST['purchase_box_file_remark'];

$bank_statment_folder_qty= $_POST['bank_statment_folder_qty'];
$bank_statment_pass_book_qty= $_POST['bank_statment_pass_book_qty'];
$bank_statment_flat_file_qty= $_POST['bank_statment_flat_file_qty'];

$bank_statment_folder_period= $_POST['bank_statment_folder_period'];
$bank_statment_pass_book_period= $_POST['bank_statment_pass_book_period'];
$bank_statment_flat_file_period= $_POST['bank_statment_flat_file_period'];

$bank_statment_folder_remark= $_POST['bank_statment_folder_remark'];
$bank_statment_pass_book_remark= $_POST['bank_statment_pass_book_remark'];
$bank_statment_flat_file_remark= $_POST['bank_statment_flat_file_remark'];

$loan_statment_folder_qty= $_POST['loan_statment_folder_qty'];
$loan_statment_flat_file_qty= $_POST['loan_statment_flat_file_qty'];

$loan_statment_folder_period= $_POST['loan_statment_folder_period'];
$loan_statment_flat_file_period= $_POST['loan_statment_flat_file_period'];

$loan_statment_folder_remark= $_POST['loan_statment_folder_remark'];
$loan_statment_flat_file_remark= $_POST['loan_statment_flat_file_remark'];

$expenses_flat_file_qty= $_POST['expenses_flat_file_qty'];
$expenses_box_file_qty= $_POST['expenses_box_file_qty'];

$expenses_flat_file_period= $_POST['expenses_flat_file_period'];
$expenses_box_file_period= $_POST['expenses_box_file_period'];

$expenses_flat_file_remark= $_POST['expenses_flat_file_remark'];
$expenses_box_file_remark= $_POST['expenses_box_file_remark'];

$other_file_name1= $_POST['other_file_name1'];
$other_file_qty1= $_POST['other_file_qty1'];

$other_file_period1= $_POST['other_file_period1'];
$other_file_remark1= $_POST['other_file_remark1'];

$other_file_name2= $_POST['other_file_name2'];
$other_file_qty2= $_POST['other_file_qty2'];

$other_file_period2= $_POST['other_file_period2'];
$other_file_remark2= $_POST['other_file_remark2'];

$other_file_name3= $_POST['other_file_name3'];
$other_file_qty3= $_POST['other_file_qty3'];

$other_file_name4= $_POST['other_file_name4'];
$other_file_qty4= $_POST['other_file_qty4'];

$other_file_name5= $_POST['other_file_name5'];
$other_file_qty5= $_POST['other_file_qty5'];

$other_file_name6= $_POST['other_file_name6'];
$other_file_qty6= $_POST['other_file_qty6'];

$other_file_period3= $_POST['other_file_period3'];
$other_file_remark3= $_POST['other_file_remark3'];

$other_file_period4= $_POST['other_file_period4'];
$other_file_remark4= $_POST['other_file_remark4'];

$other_file_period5= $_POST['other_file_period5'];
$other_file_remark5= $_POST['other_file_remark5'];

$other_file_period6= $_POST['other_file_period6'];
$other_file_remark6= $_POST['other_file_remark6'];


$total_qty= $_POST['total_qty'];
$cupboard_location= $_POST['cupboard_location'];
$in_time= $_POST['in_time'];


$dbconnect->add_inward_record($inward_no, $date, $token_no,$cust_code, $c_b_no, $receiver, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_file_name1, $other_file_qty1,$other_file_name2,$other_file_qty2,$other_file_name3, $other_file_qty3,$total_qty,$cupboard_location, $sales_book_file_period, $sales_flat_file_period, $sales_box_file_period, $sales_book_file_remark, $sales_flat_file_remark, $sales_box_file_remark, $purchase_flat_file_period , $purchase_box_file_period , $purchase_flat_file_remark, $purchase_box_file_remark, $bank_statment_folder_period , $bank_statment_pass_book_period , $bank_statment_flat_file_period, $bank_statment_folder_remark, $bank_statment_pass_book_remark, $bank_statment_flat_file_remark, $loan_statment_folder_period, $loan_statment_flat_file_period, $loan_statment_folder_remark, $loan_statment_flat_file_remark, $expenses_flat_file_period, $expenses_box_file_period, $expenses_flat_file_remark, $expenses_box_file_remark, $other_file_period1, $other_file_remark1, $other_file_period2, $other_file_remark2, $other_file_period3, $other_file_remark3, $other_file_name4, $other_file_qty4, $other_file_name5, $other_file_qty5, $other_file_name6, $other_file_qty6, $other_file_period4, $other_file_remark4, $other_file_period5, $other_file_remark5, $other_file_period6, $other_file_remark6,$in_time);
//echo "Record inserted successfully";
?>