<?php
include("../model/Model.php");
$dbconnection = new Model();
$schedule_id = $_POST['schedule_id'];
$approved_date= $_POST['approved_date'];
$approved_by= $_POST['approved_by'];
$approved_remarks= $_POST['approved_remarks'];
$dbconnection->approve_schedule($schedule_id,$approved_date,$approved_by,$approved_remarks);

?>