<?php
include("../model/Model.php");
$dbconnection = new Model();

$courier_code=$_POST['courier_code'];
$approved_by=$_POST['approved_by'];
$approved_date=$_POST['approved_date'];
$approved_remarks=$_POST['approved_remarks'];

$dbconnection->approve_inward_courier($courier_code,$approved_by,$approved_date,$approved_remarks);

?>