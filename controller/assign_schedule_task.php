<?php
include("../model/Model.php");
$dbconnection = new Model();
$seltask = $_POST['seltask'];
$emp = $_POST['emp'];
$remarks = $_POST['remarks'];
$target_end_date = $_POST['target_end_date'];

$dbconnection->assign_schedule_task($seltask,$emp,$remarks,$target_end_date);

?>