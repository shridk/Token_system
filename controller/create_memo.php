<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code=$_POST['memo_code'];
$priority=$_POST['priority'];
$issued_to=$_POST['issued_to'];
$content_1=$_POST['content_1'];
$content_2=$_POST['content_2'];
$content_3=$_POST['content_3'];
$content_4=$_POST['content_4'];
$content_5=$_POST['content_5'];
$content_6=$_POST['content_6'];
$content_7=$_POST['content_7'];
$content_8=$_POST['content_8'];
$content_9=$_POST['content_9'];
$content_10=$_POST['content_10'];
$remarks=$_POST['remarks'];
$status=$_POST['status'];
$created_by=$_POST['created_by'];
$issued_date=$_POST['issued_date'];
$created_by_department=$_POST['created_by_department'];
$created_remarks=$_POST['created_remarks'];
$issued_time=$_POST['issued_time'];
$client_code=$_POST['client_code'];
$subject=$_POST['subject'];
$cc_1=$_POST['cc_1'];
$cc_2=$_POST['cc_2'];
$cc_3=$_POST['cc_3'];

$dbconnection->create_memo($memo_code,$priority,$issued_to,$content_1,$content_2,$content_3,$content_4,$content_5,$content_6,$content_7,$content_8,$content_9,$content_10,$remarks,$status,$created_by,$issued_date,$created_by_department,$created_remarks,$issued_time,$client_code,$subject,$cc_1,$cc_2,$cc_3);

?>