<?php
include("../model/Model.php");
$dbconnect = new Model();

$task_id = $_POST['task_id'];
$commitment_date = $_POST['commitment_date'];
$remark = $_POST['remark'];

$dbconnect->update_task($task_id, $commitment_date, $remark);

?>
