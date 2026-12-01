<?php
include("../model/Model.php");
$dbconnect = new Model();

$wcr_no = $_POST['wcr_no'];
$date =$_POST['date'];
$name_of_client = $_POST['name_of_client'];
$company = $_POST['company'];
$reg_no = $_POST['reg_no'];
$tally_rec_no = $_POST['tally_rec_no'];
$work_done_by = $_POST['work_done_by'];
$amt_rev= $_POST['amt_rev'];
$attended_by= $_POST['attended_by'];
$upload_file= $_POST['upload_file'];
if($upload_file!='')
{
$file = $_SESSION['file'];
}
else
{
$file='';
}



$dbconnect->addcompleteworkreg($wcr_no, $date, $name_of_client, $company, $reg_no, $tally_rec_no, $work_done_by, $amt_rev, $attended_by,$file);
//echo "Record inserted successfully";
?>