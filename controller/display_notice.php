<?php
include("../model/Model.php");
$dbconnection = new Model();
$notice_id = $_POST['notice_id'];
$dbconnection->display_notice($notice_id);

?>