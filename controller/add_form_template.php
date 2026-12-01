<?php
include("../model/Model.php");
$dbconnect = new Model();

$form_id = $_POST['form_id'];
$form_name = $_POST['form_name'];
$department = $_POST['department'];
$templ_name = $_POST['templ_name'];
$desc = $_POST['desc'];

$dbconnect->add_form_template($form_id,$form_name,$department,$templ_name,$desc);
//echo "Record inserted successfully";
?>