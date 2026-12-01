<?php

/*function get_tasks_of_work_in_progress_day_book($table_name,$selected_date,$task_id_from_tasks)//,$id_array
{
	$work_in_progress_id = array();
	$sq_work_in_progress_tasks = mysql_query("select task_id from task_master where task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted' and task_status!='All Processes Complete' and task_id_from_tasks='$task_id_from_tasks'");
	while($res_work_in_progress_tasks = mysql_fetch_assoc($sq_work_in_progress_tasks))
	{	
		//$count = 0;
		$sq_tasks_process = mysql_query("select distinct(task_id),updated_date from task_details where task_id='$res_work_in_progress_tasks[task_id]' and updated_date!='0000-00-00'");
		while($res_tasks_process = mysql_fetch_assoc($sq_tasks_process))
		{	
		   	if($res_tasks_process['updated_date'] == $selected_date)
			{
				//echo $res_tasks_process['task_id'];
				array_push($work_in_progress_id,$res_tasks_process['task_id']);
				//echo "<br>";
			}
			else
			{
				
			}			
		}	
	}
	return($work_in_progress_id);
}
*/

function get_tasks_of_work_in_progress_day_book($table_name,$selected_date,$id_array)//,
{	
	$work_in_progress_id = array();
	for($i=0;$i<sizeof($id_array);$i++)
	{
		$sq_tasks_process = mysql_query("select distinct(task_id),updated_date from task_details where task_id='$id_array[$i]' and updated_date!='0000-00-00'");
		while($res_tasks_process = mysql_fetch_assoc($sq_tasks_process))
		{	
		   	if($res_tasks_process['updated_date'] == $selected_date)
			{
				//echo $res_tasks_process['task_id'];
				array_push($work_in_progress_id,$res_tasks_process['task_id']);
				//echo "<br>";
			}
			else
			{
				
			}			
		}	
	}
	
	return($work_in_progress_id);
}

?>