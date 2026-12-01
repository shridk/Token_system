<?php
include("../model/Model.php");
$dbconnection = new Model();
$notice_id = $_POST['notice_id'];
$dbconnection->who_have_seen_notice($notice_id);

?>