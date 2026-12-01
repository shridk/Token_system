<?php
include("../model/Model.php");
$dbconnection = new Model();
$notice_id = $_POST['notice_id'];
$approved_date= $_POST['approved_date'];
$approved_by= $_POST['approved_by'];
$approved_remarks= $_POST['approved_remarks'];
$dbconnection->approve_notice($notice_id,$approved_date,$approved_by,$approved_remarks);

?>