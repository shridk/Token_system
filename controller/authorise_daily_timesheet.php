<?php
include("../model/Model.php");
$dbconnect = new Model();

$timesheet_id = $_POST['timesheet_id'];
$emp_id = $_POST['emp_id'];
$total_auth_time = $_POST['total_auth_time'];

$sr_no = $_POST['sr_no'];
$client_id = $_POST['client_id'];
$dept_id = $_POST['dept_id'];
$task_id = $_POST['task_id'];
$actual_time = $_POST['actual_time'];
$app_hrs = $_POST['app_hrs'];
$auth_hrs = $_POST['auth_hrs'];
$auth_variance = $_POST['auth_variance'];
$total_variance = $_POST['total_variance'];
$remark = $_POST['remark'];

$dbconnect->authorise_daily_timesheet($timesheet_id, $emp_id, $total_auth_time, $client_id, $dept_id, $task_id, $actual_time, $app_hrs,$auth_hrs,$auth_variance, $remark, $sr_no, $total_variance);
//echo "Record inserted successfully";
?>