<?php
include("../model/Model.php");
$dbconnection = new Model();
$courier_code = $_POST['courier_code'];
$type = $_POST['type'];
$customer_code = $_POST['customer_code'];
$content_1 = $_POST['content_1'];
$content_2 = $_POST['content_2'];
$content_3 = $_POST['content_3'];
$content_4 = $_POST['content_4'];
$content_5 = $_POST['content_5'];
$remarks = $_POST['remarks'];
$courier_company_code = $_POST['courier_company_code'];
$status = $_POST['status'];
$created_by = $_POST['created_by'];
$created_date = $_POST['created_date'];
$created_by_department = $_POST['created_by_department'];
$created_remarks = $_POST['created_remarks'];
$in_time =$_POST['in_time'];

$dbconnection->create_courier($courier_code,$type,$customer_code,$content_1,$content_2,$content_3,$content_4,$content_5,$remarks,$courier_company_code,$status,$created_by,$created_date,$created_by_department,$created_remarks,$in_time);

?>