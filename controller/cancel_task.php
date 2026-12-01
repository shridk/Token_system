<?php
include("../model/Model.php");
$dbconnect = new Model();

$task_id = $_POST['task_id'];
$cancel_remarks = $_POST['cancel_remarks'];

$dbconnect->cancel_task($task_id,$cancel_remarks);

?>
