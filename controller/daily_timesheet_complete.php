<?php
include("../model/Model.php");
$dbconnect = new Model();


$timesheet_id = $_POST['timesheet_id'];
$timesheet_line_no = $_POST['timesheet_line_no'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$remark = $_POST['remark'];


$dbconnect->daily_timesheet_complete($timesheet_id, $timesheet_line_no, $end_time,$start_time, $remark);
//echo "Record inserted successfully";
?>