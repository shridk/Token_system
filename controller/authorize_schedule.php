<?php
include("../model/Model.php");
$dbconnection = new Model();
$schedule_id = $_POST['schedule_id'];
$authorized_date= $_POST['authorized_date'];
$authorized_by= $_POST['authorized_by'];
$authorized_remarks= $_POST['authorized_remarks'];
$dbconnection->authorize_schedule($schedule_id,$authorized_date,$authorized_by,$authorized_remarks);

?>