<?php
include("../model/Model.php");
$dbconnect = new Model();

$gd_no = $_POST['gd_no'];
$token_no =$_POST['token_no'];
$date = $_POST['date'];
$name_of_the_person_giving_gift = $_POST['name_of_the_person_giving_gift'];
$name_of_beneficiaries = $_POST['name_of_beneficiaries'];
$age_of_person = $_POST['age_of_person'];
$residential_address = $_POST['residential_address'];
$reason_for_gift = $_POST['reason_for_gift'];
$relation_with_person = $_POST['relation_with_person'];
$ownership_and_possession= $_POST['ownership_and_possession'];
$stamp_paper= $_POST['stamp_paper'];
$witness= $_POST['witness'];
$witness1= $_POST['witness1'];
$gift_registered= $_POST['gift_registered'];
$estimated_charges= $_POST['estimated_charges'];
$bill_no= $_POST['bill_no'];
$bill_date= $_POST['bill_date'];
$amount= $_POST['amount'];
$prepared_by = $_POST['prepared_by'];
$work_done_by =$_POST['work_done_by'];
$approved_by = $_POST['approved_by'];
$status = $_POST['status'];



$dbconnect->update_gift_deed($gd_no, $token_no, $date, $name_of_the_person_giving_gift, $name_of_beneficiaries, $age_of_person, $residential_address, $reason_for_gift, $relation_with_person, $ownership_and_possession, $stamp_paper, $witness, $witness1, $gift_registered, $estimated_charges,$bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by, $status);
//echo "Record inserted successfully";

?>