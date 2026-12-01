<?php
include('../model/Model.php');


$task_id_from_tasks=$_GET['id2'];
$process_id=$_GET['id'];
$financial_year=$_GET['id3'];
$process_status=$_GET['id1'];

$period_from=$_GET['id4'];
$period_to=$_GET['id5'];
$status=$_GET['id6'];

$percentage = $_GET['id7'];



if($process_status=='')
{$process_status_temp='Pending';}
else
{$process_status_temp=$process_status;}

if($status == 'all')
{
$task_master_qry = "select cust_code,assigned_to,completion_percentage from task_master,task_details where task_master.task_id=task_details.task_id  and task_id_from_tasks='$task_id_from_tasks' and process_id='$process_id' and process_status='$process_status' and (target_end_date>='$period_from' and target_end_date<='$period_to') and task_status!='Deleted'";
}
else
{
$task_master_qry = "select cust_code,assigned_to,completion_percentage from task_master,task_details where task_master.task_id=task_details.task_id  and task_id_from_tasks='$task_id_from_tasks' and process_id='$process_id' and process_status='$process_status' and (target_end_date>='$period_from' and target_end_date<='$period_to') and task_status='$status' and task_status!='Deleted'";

}
if ($financial_year!='Select')
{	$task_master_qry = $task_master_qry." and year='$financial_year'";	}
else
{}

if($percentage != 'all')
{
   $task_master_qry = $task_master_qry." and completion_percentage='$percentage'";
}

$task_master_query_output = mysql_query($task_master_qry);
$task_name = mysql_fetch_assoc(mysql_query("select task_name from tasks where task_id='$task_id_from_tasks'"));
$process_name = mysql_fetch_assoc(mysql_query("select process_name from process where process_id='$process_id'"));
echo '<table><tr><th>Percentage wise Filtered List of Clients </th></tr>';
//echo '<tr><td>'.$task_name['task_name'].'<td>'.$process_name['process_name'].'<td>'.$process_status_temp.'</tr></table>';
echo '<tr><td colspan="4"><table width="100%"><tr><th>Client Name</th><th>Task Completion Percentage</th><th>Assigned To </th></tr>';
while($task_master_res = mysql_fetch_assoc($task_master_query_output))
{
	$customer_name = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$task_master_res[cust_code]'"));
	$emp_name = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$task_master_res[assigned_to]'"));

echo '<tr><td>'.$customer_name['cust_name'].'</td><td><center>'.$task_master_res['completion_percentage'].'<b> %</b></center></td><td>'.$emp_name['emp_name'].'</td></tr>';

}
echo '</table></td></tr></table>';
?>
