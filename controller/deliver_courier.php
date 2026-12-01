<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$delivered_code= $_POST['delivered_code'];
$delivered_date= $_POST['delivered_date'];
$delivered_remarks= $_POST['delivered_remarks'];
$delivery_acknowledged_by= $_POST['delivery_acknowledged_by'];

$dbconnection->deliver_courier($courier_code,$delivered_code,$delivered_date,$delivered_remarks,$delivery_acknowledged_by);

?>