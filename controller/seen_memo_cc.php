<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code = $_POST['memo_code'];
$seen_date = $_POST['seen_date'];
$seen_remarks = $_POST['seen_remarks'];
$cc_id = $_POST['id'];
$dbconnection->seen_memo_cc($memo_code,$seen_date,$seen_remarks,$cc_id);
?>