<?php
include("../model/Model.php");
$dbconnect = new Model();

$emp_id = $_POST['emp_id'];
$date = $_POST['date'];

$client_id = $_POST['client_id'];
$dept_id = $_POST['dept_id'];
$task_id = $_POST['task_id'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$elapsed_time = $_POST['elapsed_time'];
$year = $_POST['year'];
$priod = $_POST['priod'];
$remark = $_POST['remark'];

$dbconnect->daily_timesheet($emp_id, $date, $client_id, $dept_id, $task_id, $start_time, $end_time, $elapsed_time,$year,$priod,$remark);
//echo "Record inserted successfully";
?>