<?php
include("../model/Model.php");
$dbconnection = new Model();
$reassigned_to = $_POST['reassigned_to'];
$task_id= $_POST['task_id'];

$dbconnection->reassign_task_to($reassigned_to,$task_id);

?>