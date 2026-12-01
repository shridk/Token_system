<?php
include("../model/Model.php");
$dbconnection = new Model();
$notice_id = $_POST['notice_id'];
$authorized_date= $_POST['authorized_date'];
$authorized_by= $_POST['authorized_by'];
$authorized_remarks= $_POST['authorized_remarks'];

$dbconnection->authorize_notice($notice_id,$authorized_date,$authorized_by,$authorized_remarks);

?>