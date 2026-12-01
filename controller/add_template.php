<?php
include("../model/Model.php");
$dbconnect = new Model();

$sr_no = $_POST['sr_no'];
$templ_name = $_POST['templ_name'];
$desc = $_POST['desc'];
$dbconnect->add_template($sr_no,$templ_name, $desc);
//echo "Record inserted successfully";
?>