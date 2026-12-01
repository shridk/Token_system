<?php
include("../model/Model.php");
$dbconnection = new Model();

$courier_code=$_POST['courier_code'];
$acknowledged_by=$_POST['acknowledged_by'];
$acknowledged_date=$_POST['acknowledged_date'];
$acknowledged_remarks=$_POST['acknowledged_remarks'];
$dbconnection->acknowledged_inward_courier($courier_code,$acknowledged_by,$acknowledged_date,$acknowledged_remarks);

?>