<?php
include("../model/Model.php");
$dbconnect = new Model();

$timesheet_id = $_POST['timesheet_id'];
$emp_id = $_POST['emp_id'];
$total_appr_time = $_POST['total_appr_time'];

$sr_no = $_POST['sr_no'];
$client_id = $_POST['client_id'];
$dept_id = $_POST['dept_id'];
$task_id = $_POST['task_id'];
$actual_time = $_POST['actual_time'];
$app_hrs = $_POST['app_hrs'];
$variance = $_POST['variance'];
$total_variance = $_POST['total_variance'];
$remark = $_POST['remark'];
$appremark = $_POST['appremark'];

$dbconnect->update_daily_timesheet($timesheet_id, $emp_id, $total_appr_time, $client_id, $dept_id, $task_id, $actual_time, $app_hrs, $variance, $remark, $sr_no, $appremark, $total_variance);
//echo "Record inserted successfully";
?>