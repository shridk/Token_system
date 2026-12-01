<?php
include("../model/Model_forms.php");
$today_date = date('Y-m-d');
$sq_token_info = mysql_query("select token_no from client_info where attended_by='$_SESSION[emp_number]' and date='$today_date' and status<>'Complete'");
echo mysql_num_rows($sq_token_info);
?>