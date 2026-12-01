<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$verified_ok= $_POST['verified_ok'];
$verified_date= $_POST['verified_date'];
$verified_by= $_POST['verified_by'];
$verified_remarks= $_POST['verified_remarks'];

$dbconnection->verify_courier($courier_code,$verified_ok,$verified_date,$verified_by,$verified_remarks);

?>