<?php
include("../model/Model.php");
$dbconnection = new Model();
$schedule_id = $_POST['schedule_id'];
$work_id = $_POST['work_id'];
$schedule_name = $_POST['schedule_name'];
$schedule_date = $_POST['schedule_date'];
$schedule_year_from = $_POST['schedule_year_from'];
$schedule_year_to = $_POST['schedule_year_to'];
$from_due_date = $_POST['from_due_date'];
$to_due_date = $_POST['to_due_date'];
$schedule_desc = $_POST['schedule_desc'];
$schedule_remarks = $_POST['schedule_remarks'];
$status = $_POST['status'];
$type = $_POST['type'];
$created_by = $_POST['created_by'];
$created_date = $_POST['created_date'];
$created_remarks = $_POST['created_remarks'];

$dbconnection->add_schedule($schedule_id,$work_id,$schedule_name,$schedule_date,$schedule_year_from,$schedule_year_to,$from_due_date,$to_due_date,$schedule_desc,$schedule_remarks,$status,$type,$created_by,$created_date,$created_remarks);

?>