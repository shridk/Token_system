<?php
include("../model/Model.php");
$dbconnect = new Model();

$role = $_POST['role'];
$feature = $_POST['feature'];
$links = $_POST['links'];
$loc = $_POST['loc'];
$parent = $_POST['parent'];
$priority = $_POST['priority'];


$dbconnect->addroles($role, $feature, $links, $loc, $parent, $priority);
//echo "Record inserted successfully";
?>