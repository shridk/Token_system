<?php
include("../model/Model.php");
$dbconnect = new Model();

$task_id = $_POST['task_id'];
$input_type = $_POST['input_type'];
$input_id = $_POST['input_id'];
$year = $_POST['year'];
$task_desc = $_POST['task_desc'];
$task_remark = $_POST['task_remark'];
$target_end_date = $_POST['target_end_date'];
$start_date= $_POST['start_date'];
$actual_end_date= $_POST['actual_end_date'];
$assigned_to = $_POST['assigned_to'];
$assigned_remark = $_POST['assigned_remark'];
$task_status = $_POST['task_status'];
$created_by = $_POST['created_by'];
$created_date = $_POST['created_date'];
$client_name = $_POST['client_name'];
$task_id_from_tasks =$_POST['task_id_from_tasks'];

$dbconnect->add_task($task_id, $input_type, $input_id, $year, $task_desc, $task_remark, $target_end_date, $start_date, $actual_end_date, $assigned_to, $assigned_remark, $task_status, $created_by, $created_date, $client_name,$task_id_from_tasks);


?>