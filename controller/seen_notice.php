<?php
include("../model/Model.php");
$dbconnection = new Model();
$notice_id = $_POST['notice_id'];
$emp_no = $_POST['emp_no'];

$dbconnection->seen_notice($notice_id,$emp_no);

?>