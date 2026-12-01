<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code = $_POST['memo_code'];
$authorized_date= $_POST['authorized_date'];
$authorized_by= $_POST['authorized_by'];
$authorized_remarks= $_POST['authorized_remarks'];

$dbconnection->authorize_memo($memo_code,$authorized_date,$authorized_by,$authorized_remarks);

?>