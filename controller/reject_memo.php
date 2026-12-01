<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code = $_POST['memo_code'];
$rejected_remarks_old= $_POST['rejected_remarks_old'];
$rejected_remarks_new= $_POST['rejected_remarks_new'];
$dbconnection->reject_memo($memo_code,$rejected_remarks_old,$rejected_remarks_new);

?>