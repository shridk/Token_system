<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code = $_POST['memo_code'];
$completed_date= $_POST['completed_date'];
$completed_by= $_POST['completed_by'];
$completed_remarks= $_POST['completed_remarks'];

$dbconnection->complete_memo($memo_code,$completed_date,$completed_by,$completed_remarks);

?>