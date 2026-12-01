<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code = $_POST['memo_code'];
$seen_by = $_POST['seen_by'];
$seen_date = $_POST['seen_date'];
$seen_remarks = $_POST['seen_remarks'];
$dbconnection->seen_memo($memo_code,$seen_by,$seen_date,$seen_remarks);

?>