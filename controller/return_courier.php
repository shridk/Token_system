<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$returned_date= $_POST['returned_date'];
$return_accepted_by= $_POST['return_accepted_by'];
$returned_reason= $_POST['returned_reason'];
$returned_remarks= $_POST['returned_remarks'];

$dbconnection->return_courier($courier_code,$returned_date,$return_accepted_by,$returned_reason,$returned_remarks);

?>