<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$accepted_on = $_POST['accepted_on'];
$accepted_by = $_POST['accepted_by'];
$accepted_remarks = $_POST['accepted_remarks'];

$dbconnection->accept_courier($courier_code,$accepted_on,$accepted_by,$accepted_remarks);

?>