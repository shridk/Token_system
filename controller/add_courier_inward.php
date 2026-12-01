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
$assigned_to = $_POST['assigned_to'];
$status = $_POST['status'];
$in_time =$_POST['in_time'];
$recieved_by = $_POST['recieved_by'];
$recieved_date = $_POST['recieved_date'];
$recieved_remarks = $_POST['recieved_remarks'];

$dbconnection->add_courier_inward($courier_code,$type,$customer_code,$content_1,$content_2,$content_3,$content_4,$content_5,$remarks,$courier_company_code,$assigned_to,$status,$in_time,$recieved_by,$recieved_date,$recieved_remarks);

?>