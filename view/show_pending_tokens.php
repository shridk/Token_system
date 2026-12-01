<?php
include("../model/Model.php");
$today_date = date('Y-m-d');
$sq_token_info = mysql_query("select token_no from client_info where attended_by='$_SESSION[emp_number]' and date='$today_date' and status<>'Complete'");
//echo mysql_num_rows($sq_token_info);
$count = mysql_num_rows($sq_token_info);
$sq_timesheet = mysql_query("select status from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date='$today_date'");
if($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{
$status = $r_timesheet['status'];
}
else
{
$status = "Not Filled";
}
//{
   echo "$count|$status";
 
//}

?>