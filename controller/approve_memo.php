<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code = $_POST['memo_code'];
$approved_date= $_POST['approved_date'];
$approved_by= $_POST['approved_by'];
$approved_remarks= $_POST['approved_remarks'];

$dbconnection->approve_memo($memo_code,$approved_date,$approved_by,$approved_remarks);

?>