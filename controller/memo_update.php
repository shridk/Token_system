<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code=$_POST['memo_code'];
$content_1=$_POST['content1'];
$content_2=$_POST['content2'];
$content_3=$_POST['content3'];
$content_4=$_POST['content4'];
$content_5=$_POST['content5'];
$content_6=$_POST['content6'];
$content_7=$_POST['content7'];
$content_8=$_POST['content8'];
$content_9=$_POST['content9'];
$content_10=$_POST['content10'];
$remarks=$_POST['remarks'];

$dbconnection->memo_update($memo_code,$content_1,$content_2,$content_3,$content_4,$content_5,$content_6,$content_7,$content_8,$content_9,$content_10,$remarks);

?>