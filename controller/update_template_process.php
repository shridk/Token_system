<?php
include("../model/Model.php");
$dbconnect = new Model();

//$dept_id = $_POST['dept_id'];
$template_name = $_POST['template_name'];
$sr_no = $_POST['sr_no'];
$process_name = $_POST['process_name'];
$remark = $_POST['remark'];

$dbconnect->update_template_process($template_name,$sr_no,$process_name,$remark);
//echo "Record inserted successfully";
?>