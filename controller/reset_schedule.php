<?php
include("../model/Model.php");
$dbconnection = new Model();
$schedule_id = $_POST['schedule_id'];
$dbconnection->reset_schedule($schedule_id);

?>