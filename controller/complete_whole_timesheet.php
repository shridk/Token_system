<?php
include("../model/Model.php");
$dbconnect = new Model();

$emp_id = $_POST['emp_id'];
$date = $_POST['date'];

$logged_in_time = $_POST['logged_in_time'];
$expected_time = $_POST['expected_time'];
$timesheet_hrs = $_POST['timesheet_hrs'];
$correction_remark = $_POST['correction_remark'];

$dbconnect->complete_whole_timesheet($emp_id, $date, $logged_in_time, $expected_time, $timesheet_hrs, $correction_remark);
//echo "Record inserted successfully";
?>