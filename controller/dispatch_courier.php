<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$dispatched_on= $_POST['dispatched_on'];
$dispatched_by= $_POST['dispatched_by'];
$dispatch_to_person= $_POST['dispatch_to_person'];
$contact_no= $_POST['contact_no'];
$out_time =$_POST['out_time'];

$dbconnection->dispatch_courier($courier_code,$dispatched_on,$dispatched_by,$dispatch_to_person,$contact_no,$out_time);

?>