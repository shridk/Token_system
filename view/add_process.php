<?php
include("../model/Model.php");
$dbconnect = new Model();

$sr_no = $_POST['sr_no'];
$process_name = $_POST['process_name'];
$desc = $_POST['desc'];
$dbconnect->add_process($sr_no,$process_name, $desc);
//echo "Record inserted successfully";
?>