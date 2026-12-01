<?php
include("../model/Model.php");
$dbconnect = new Model();

$outward_no = $_POST['outward_no'];
//$inward_no = $_POST['inward_no'];
$date =$_POST['date'];
//$token_no = $_POST['token_no'];
$cust_code = $_POST['cust_code'];
$c_b_no = $_POST['c_b_no'];
$giver = $_POST['giver'];
$visitor = $_POST['visitor'];

$sales_book_file_qty = $_POST['sales_book_file_qty'];
$sales_flat_file_qty = $_POST['sales_flat_file_qty'];
$sales_box_file_qty = $_POST['sales_box_file_qty'];

$purchase_flat_file_qty= $_POST['purchase_flat_file_qty'];
$purchase_box_file_qty= $_POST['purchase_box_file_qty'];

$bank_statment_folder_qty= $_POST['bank_statment_folder_qty'];
$bank_statment_pass_book_qty= $_POST['bank_statment_pass_book_qty'];
$bank_statment_flat_file_qty= $_POST['bank_statment_flat_file_qty'];

$loan_statment_folder_qty= $_POST['loan_statment_folder_qty'];
$loan_statment_flat_file_qty= $_POST['loan_statment_flat_file_qty'];

$expenses_flat_file_qty= $_POST['expenses_flat_file_qty'];
$expenses_box_file_qty= $_POST['expenses_box_file_qty'];


$other_file_qty= $_POST['other_file_qty'];
$other_file_name= $_POST['other_file_name'];
$discre= $_POST['discre'];

/*$other_file_name1= $_POST['other_file_name1'];
$other_file_qty1= $_POST['other_file_qty1'];

$other_file_name2= $_POST['other_file_name2'];
$other_file_qty2= $_POST['other_file_qty2'];

$other_file_name3= $_POST['other_file_name3'];
$other_file_qty3= $_POST['other_file_qty3'];*/

$total_qty= $_POST['total_qty'];
$cupboard_location= $_POST['cupboard_location'];
$in_time= $_POST['in_time'];

$dbconnect->add_outward_record($outward_no, $date,$cust_code, $c_b_no, $giver, $visitor, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty, $other_file_name, $other_file_qty, $total_qty, $cupboard_location, $discre,$in_time);
//echo "Record inserted successfully";
?>