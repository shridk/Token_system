<?php
include("../model/Model.php");
$dbconnect = new Model();

$user_name = $_POST['user_name'];
$password = $_POST['password'];
$role = $_POST['role'];
$dbconnect->update_user($user_name, $password, $role);
//echo "Record inserted successfully";
?>