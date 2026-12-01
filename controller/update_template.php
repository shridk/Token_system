<?php
include("../model/Model.php");
$dbconnect = new Model();

$templ_id = $_POST['templ_id'];
$templ_name = $_POST['templ_name'];
$desc = $_POST['desc'];

$dbconnect->update_template($templ_id, $templ_name,$desc);
//echo "Record inserted successfully";
?>