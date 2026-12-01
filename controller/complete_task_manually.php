<?php
include("../model/Model.php");
$dbconnect = new Model();

$task_id = $_POST['task_id'];
$dbconnect->complete_task_manually($task_id);

?>
