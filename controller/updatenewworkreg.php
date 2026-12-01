<?php
include("../model/Model.php");
$dbconnect = new Model();

$nwr_no = $_POST['nwr_no'];
$date =$_POST['date'];
$name_of_client = $_POST['name_of_client'];
$company = $_POST['company'];
$department = $_POST['department'];
$transfet_to = $_POST['transfet_to'];
$tally_vno = $_POST['tally_vno'];
$tally_entry_date= $_POST['tally_entry_date'];
$work= $_POST['work'];
$attended_by= $_POST['attended_by'];


$dbconnect->updatenewworkreg($nwr_no, $date, $name_of_client, $company, $department, $transfet_to, $tally_vno, $tally_entry_date, $work,$attended_by);
//echo "Record inserted successfully";
?>