<?php
include("../model/Model.php");
$dbconnection = new Model();

$courier_code=$_POST['courier_code'];
$authorized_date=$_POST['authorized_date'];
$authorized_by=$_POST['authorized_by'];
$authorized_remarks=$_POST['authorized_remarks'];
$dbconnection->authorize_inward_courier($courier_code,$authorized_date,$authorized_by,$authorized_remarks);

?>