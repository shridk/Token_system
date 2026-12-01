<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$checked_date= $_POST['checked_date'];
$checked_by= $_POST['checked_by'];
$checked_remarks= $_POST['checked_remarks'];

$dbconnection->checked_courier($courier_code,$checked_date,$checked_by,$checked_remarks);

?>