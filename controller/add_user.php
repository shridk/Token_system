<?php
include("../model/Model.php");
$dbconnect = new Model();

$emp_no = $_POST['emp_no'];
$user_name = $_POST['user_name'];
$password = $_POST['password'];
$role = $_POST['role'];
$dbconnect->add_user($emp_no, $user_name,$password,$role);
?>