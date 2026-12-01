<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$approved_ok= $_POST['approved_ok'];
$approved_date= $_POST['approved_date'];
$approved_by= $_POST['approved_by'];
$approved_remarks= $_POST['approved_remarks'];

$dbconnection->approve_courier($courier_code,$approved_ok,$approved_date,$approved_by,$approved_remarks);

?>