<?php
include("../model/Model.php");
$dbconnect = new Model();

$timesheet_id = $_POST['timesheet_id'];
$emp_id = $_POST['emp_id'];
$total_time_req = $_POST['total_time_req'];


$client_id = $_POST['client_id'];
$dept_id = $_POST['dept_id'];
$task_id = $_POST['task_id'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$elapsed_time = $_POST['elapsed_time'];


$dbconnect->complete_daily_timesheet($timesheet_id, $emp_id, $total_time_req, $client_id, $dept_id, $task_id, $start_time, $end_time, $elapsed_time);
//echo "Record inserted successfully";
?>