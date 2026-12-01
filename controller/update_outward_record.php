<?php
include("../model/Model.php");
$dbconnect = new Model();

$outward_no = $_POST['outward_no'];
$date =$_POST['date'];
$token_no = $_POST['token_no'];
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

/*$other_file_name1= $_POST['other_file_name1'];
$other_file_qty1= $_POST['other_file_qty1'];

$other_file_name2= $_POST['other_file_name2'];
$other_file_qty2= $_POST['other_file_qty2'];

$other_file_name3= $_POST['other_file_name3'];
$other_file_qty3= $_POST['other_file_qty3'];*/

$other_file_qty= $_POST['other_file_qty'];
$other_file_name= $_POST['other_file_name'];

$total_qty= $_POST['total_qty'];
$cupboard_location= $_POST['cupboard_location'];


$dbconnect->update_outward_record($outward_no, $date, $token_no, $c_b_no, $giver, $visitor, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty, $other_file_name, $other_file_qty, $total_qty,$cupboard_location);
//echo "Record inserted successfully";
?>