<?php
include("../model/Model.php");
$dbconnect = new Model();

$process_id = $_POST['process_id'];
$process_name = $_POST['process_name'];
$desc = $_POST['desc'];

$dbconnect->update_process($process_id, $process_name,$desc);
//echo "Record inserted successfully";
?>