<?php
include("../model/Model.php");
$dbconnect = new Model();

$notice_id = $_POST['notice_id'];
$department_id = $_POST['department_id'];
$subject = $_POST['subject'];
$contents = $_POST['contents'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$status = $_POST['status'];
$created_by = $_POST['created_by'];
$created_date = $_POST['created_date'];
$created_remarks = $_POST['created_remarks'];

$dbconnect->update_notice($notice_id,$department_id,$subject,$contents,$start_date,$end_date,$status,$created_by,$created_date,$created_remarks);

?>