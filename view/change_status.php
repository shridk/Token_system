<?php
include('../model/Model.php');

$id = $_GET['id'];
$status_value = $_GET['id1'];
$remark = $_GET['id2'];
$task_id = $_GET['id3'];
//$updated_by = $_GET['id4'];
//$updated_date = $_GET['id5'];
$updated_by = $_SESSION['emp_number'];
$updated_date = date('Y-m-d');


$sq = mysql_query("select process_status from task_details where process_id = '$id'");
$row = mysql_fetch_assoc($sq);
if ($status_value=='RESET')
{$sq = mysql_query("update task_details set process_status='', remark='', updated_by='', updated_date='0000-00-00'  where process_id='$id' and task_id='$task_id'");}
else
{$sq = mysql_query("update task_details set process_status='$status_value', remark='$remark', updated_by='$updated_by', updated_date='$updated_date'  where process_id='$id' and task_id='$task_id'");}

	//difference = total no of processes - (NA + DONE)
	//if difference=0, complete task
	$qry_process=mysql_query("select count(*) from task_details where task_id='$task_id'");
	$res_processes=mysql_fetch_assoc($qry_process);
	$total=$res_processes['count(*)'];
	$qry_process=mysql_query("select count(*) from task_details where task_id='$task_id' and process_status='NA'");
	$res_processes=mysql_fetch_assoc($qry_process);
	$na=$res_processes['count(*)'];
	$qry_process=mysql_query("select count(*) from task_details where task_id='$task_id' and process_status='DONE'");
	$res_processes=mysql_fetch_assoc($qry_process);
	$done=$res_processes['count(*)'];
	$difference=$total-($na+$done);
	$actual_end_date=date('Y-m-d');
	
	$done=0;	$na=0;	$pending=0;
		$sql_details = mysql_query("select * from task_details where task_id='$task_id'");
		while($row_details = mysql_fetch_assoc($sql_details))
		{
			if($row_details['process_status'] == 'DONE')
			{	$done++;	}
			else if($row_details['process_status'] == 'NA')
			{	$na++;	}
			else
			{	$pending++;	}
		}
		$done_pending=$done+$pending+$na;
		$done = $done + $na;
		if($done_pending==0)
		{	$percentage=0;	}
		else
		{	$percentage = ($done/($done_pending))*100;	}
		$completion_percentage = round($percentage,2);
	
	if ($difference==0)
	{
/*			$intime2=time();
			$tempcount2=0;
			$sq = mysql_query("update task_master set task_status='Completed',actual_end_date='$actual_end_date',intime2='$intime2',tempcount2='$tempcount2' where task_id='$task_id'");
*/			
		$sq = mysql_query("update task_master set task_status='All Processes Complete', completion_percentage='$completion_percentage' where task_id='$task_id'");

	}
	else
	{
		$sq = mysql_query("update task_master set task_status='Work in progress',actual_end_date='0000-00-00', completion_percentage='$completion_percentage' where task_id='$task_id'");			
	}
?>

<?php
if ($status_value=='DONE')
{

	$date=date('Y-m-d');
	$emp_no =$_SESSION['emp_number'];
	$sql_qry = mysql_query("select * from daily_timesheet_entry where emp_id='$emp_no' and date='$date'");
	if ((mysql_num_rows($sql_qry))==0)
	{
		$s = mysql_query("select * from daily_timesheet_entry");
	 	while($m = mysql_fetch_assoc($s))
	 	{
	    		$var = $var + 1;
		}
	 	$var = $var + 1;
		$code = 'T'.$var;
		$res_dept_emp = mysql_fetch_assoc(mysql_query("select dept_no from emp where emp_no='$emp_no'"));
		$dept=$res_dept_emp['dept_no'];
		mysql_query("insert into daily_timesheet_entry values('$code', '$emp_no', '$date', '$dept', '', '', '', '', '', '', 'Created','','','')");
		$timesheet_master_id=$code;
	}
	else
	{
		$res_sql_qry = mysql_fetch_assoc($sql_qry);
		$timesheet_master_id=$res_sql_qry['timesheet_id'];
	}
	
	$task_id = $_GET['id3'];
	$task_master_data = mysql_fetch_assoc(mysql_query("select * from task_master where task_id='$task_id'"));
	$tasks_data = mysql_fetch_assoc(mysql_query("select dept_no from tasks where task_id='$task_master_data[task_id_from_tasks]'"));
	$client_id = $task_master_data['cust_code'];
	$dept_id = $tasks_data['dept_no'];
	$task_id_from_tasks = $task_master_data['task_id_from_tasks'];
	$st_time = time();
	$end_time = time();
	$elapsed_time = $end_time-$st_time;
	$year = $task_master_data['year'];
	$sq_lines = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_master_id'");
	$r_lines = mysql_num_rows($sq_lines);
	$r_lines = $r_lines + 1;
    $sq3 = mysql_query("insert into daily_timesheet_entry_lines values('$timesheet_master_id', '$r_lines', '$client_id', '$dept_id', '$task_id_from_tasks','$id', '$st_time', '$end_time', '$elapsed_time', '', '', '','','','','','$year','','','Created','')");

}
?>