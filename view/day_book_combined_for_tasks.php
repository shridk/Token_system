<?php

include('../model/Model.php');
include('get_generic_status_counts.php');
include('get_string_of_array_id_daybook.php');
include('get_tasks_of_work_in_progress_day_book.php');

$to_date=$_GET['id1'];

//echo "****".$to_date."***";

?>

<table border="1">
<!--<tr><td colspan="11"><center><h3>Daybook For <?php echo $to_date; ?> </h3></center></td></tr> -->
<tr>
<?php
/*$dept_sq = mysql_query("select dept_name from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
		echo '<th><center>'.$dept_res['dept_name'].'</th>';
}
*/
?>
</tr>

<!-------------------------------Tasks------------------------------------------>
<tr style="background-color:#FFCCCC">
<th width="107"><a href="#buttom" onclick="show_main_types('Tasks')" title="Tasks">Tasks</a></th>
<?php
$total_tasks_created=0;
$total_tasks_work_in_progress=0;
$total_tasks_completed=0;
$total_tasks_hod=0;
$total_tasks_manager=0;
$total_tasks_gm=0;
//$total_tasks_admin=0;
$dept_sq = mysql_query("select dept_no from dept order by dept_no");// where dept_no='D4'
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='task_master';
		$total_created_deptwise_tasks=0;
		$total_work_in_progress_deptwise_tasks=0;
		$total_completed_deptwise_tasks=0;
		
		$total_hod_deptwise_tasks=0;
		$total_manager_deptwise_tasks=0;
		$total_gm_deptwise_tasks=0;
		$total_admin_deptwise_tasks=0;	
			
		$id_tasks_created_array = array();
		$id_tasks_work_in_progress_array = array();
		$work_in_progress_array = array();
		$id_tasks_completed_array = array();
		$id_tasks_generic_status_array = array();
		
		$sq_task_dept_no = mysql_query("select task_id from tasks where dept_no='$dept_res[dept_no]'");
		while($res_task_dept_no = mysql_fetch_assoc($sq_task_dept_no))
		{
			//////////////////////////////////////////////////////////////task created///////////////////////////////////////////////
			$sq_created_tasks = mysql_query("select task_id from task_master where task_status='Created' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$to_date'");
			//echo "select task_id from task_master where task_status='Created' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$to_date'";
			while($res_created_tasks = mysql_fetch_assoc($sq_created_tasks))
			{
				array_push($id_tasks_created_array ,$res_created_tasks['task_id']);		
				$total_created_deptwise_tasks++;	
			}
			
			$id_tasks_created_string = get_string_of_array_id_daybook($id_tasks_created_array);
	
	
	
	
						
		
			//////////////////////////////////////////////////////////////task of work in progress///////////////////////////////////////////////
			
			//$sq_work_in_progress_tasks = mysql_query("SELECT DISTINCT (`task_id`)FROM task_details WHERE  `updated_date` =  '$to_date'");
			
			$sq_work_in_progress_tasks = mysql_query("SELECT DISTINCT (task_details.`task_id`)FROM task_details,task_master WHERE  task_details.`updated_date` =  '$to_date' and task_master.`task_id` =task_details.`task_id` and task_master.task_status!='Completed' and task_master.task_status!='Cancelled' and task_master.task_status!='Deleted' and task_master.task_id_from_tasks='$res_task_dept_no[task_id]'");
			
			while($res_work_in_progress_tasks = mysql_fetch_assoc($sq_work_in_progress_tasks))
			{
				array_push($id_tasks_work_in_progress_array ,$res_work_in_progress_tasks['task_id']);		
				$total_work_in_progress_deptwise_tasks++;
			}
			
			$total_work_in_progress_deptwise_tasks = sizeof($id_tasks_work_in_progress_array);
			$id_tasks_work_in_progress_string = get_string_of_array_id_daybook($id_tasks_work_in_progress_array);
			
			/*
			$sq_work_in_progress_tasks = mysql_query("select task_id from task_master where task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted' and task_id_from_tasks='$res_task_dept_no[task_id]'");
			
			
			while($res_work_in_progress_tasks = mysql_fetch_assoc($sq_work_in_progress_tasks))
			{
				array_push($id_tasks_work_in_progress_array ,$res_work_in_progress_tasks['task_id']);		
				//$total_work_in_progress_deptwise_tasks++;
			}
			$id_tasks_work_in_progress_string =$id_tasks_work_in_progress_array;
			
			$work_in_progress_array = get_tasks_of_work_in_progress_day_book($table_name,$to_date,$id_tasks_work_in_progress_array);	
			//print_r($id_tasks_work_in_progress_array);
			$total_work_in_progress_deptwise_tasks = sizeof($work_in_progress_array);
			//$total_work_in_progress_deptwise_tasks = 2;
			
			$id_tasks_work_in_progress_string = get_string_of_array_id_daybook($work_in_progress_array);			
			//$id_tasks_work_in_progress_string = '';
			*/
			//////////////////////////////////////////////////////////////task of completed///////////////////////////////////////////////
			$sq_completed_tasks = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and actual_end_date='$to_date'");
			while($res_completed_tasks = mysql_fetch_assoc($sq_completed_tasks))
			{
				array_push($id_tasks_completed_array ,$res_completed_tasks['task_id']);		
				$total_completed_deptwise_tasks++;	
			}
			
			$id_tasks_completed_string = get_string_of_array_id_daybook($id_tasks_completed_array);
			////////////////////////////////////////////////////////tasks of generic status///////////////////////////////////////////////
			
			$sq_generic_status_tasks = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]'");
			while($res_generic_status_tasks = mysql_fetch_assoc($sq_generic_status_tasks))
			{
				array_push($id_tasks_generic_status_array ,$res_generic_status_tasks['task_id']);						
			}
			
			$count_of_generic_function_status_tasks = get_generic_status_counts($table_name,$to_date,$id_tasks_generic_status_array);
			
			//print_r($count_of_generic_function_status_tasks[0]);
			$total_hod_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[0]);
			$total_manager_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[1]);
			$total_gm_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[2]);
			//$total_admin_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[3]);
		
			$id_tasks_hod_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[0]);
			$id_tasks_manager_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[1]);
			$id_tasks_gm_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[2]);
			//$id_tasks_admin_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[3]);	
			
			//if($total_work_in_progress_deptwise_tasks!=0)
			//{
			//	echo "size.".$total_work_in_progress_deptwise_tasks;
			//}		
		
		}
		$total_tasks_created += $total_created_deptwise_tasks;
		$total_tasks_work_in_progress += $total_work_in_progress_deptwise_tasks;
		$total_tasks_completed += $total_completed_deptwise_tasks;
		$total_tasks_hod += $total_hod_deptwise_tasks;
		$total_tasks_manager += $total_manager_deptwise_tasks;
		$total_tasks_gm += $total_gm_deptwise_tasks;
		//$total_tasks_admin += $total_admin_deptwise_tasks;
		
		echo '<td><center>'.'<a href="#bottom" title="Created: Tasks" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\'Tasks\',\''.$id_tasks_created_string.'\')">'.$total_created_deptwise_tasks.'</a>';		 
		 
		 echo '<br>'.'<a href="#bottom" title="Work In Progress: Tasks" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Work in progress'.'\',\'Tasks\',\''.$id_tasks_work_in_progress_string.'\')">'.$total_work_in_progress_deptwise_tasks.'</a>';		 
		 	
		 echo '<br>'.'<a href="#bottom" title="Completed: Tasks" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Completed'.'\',\'Tasks\',\''.$id_tasks_completed_string.'\')">'.$total_completed_deptwise_tasks.'</a>';
		 
		echo '<br>'.'<a href="#bottom" title="Approved By HOD: Tasks" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By HOD'.'\',\'Tasks\',\''.$id_tasks_hod_string.'\')">'.$total_hod_deptwise_tasks.'</a>';	
		 
		echo '<br>'.'<a href="#bottom" title="Approved By Manager: Tasks" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\'Tasks\',\''.$id_tasks_manager_string.'\')">'.$total_manager_deptwise_tasks.'</a>';	
		 
		  echo '<br>'.'<a href="#bottom" title="Approved By GM: Tasks" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By GM'.'\',\'Tasks\',\''.$id_tasks_gm_string.'\')">'.$total_gm_deptwise_tasks.'</a>';	
		 
		 //echo '<br>'.'<a href="#bottom" title="Authorized By Admin: Tasks" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Authorized By Admin'.'\',\'Tasks\',\''.$id_tasks_admin_string.'\')">'.$total_admin_deptwise_tasks.'</a></center></td>';
		 
}
		//echo '<th><center>'.$total_tasks.'&nbsp;&nbsp;</center></th>';	
		echo '<td width="90">Created: '.$total_tasks_created.'<br>WIP: '.$total_tasks_work_in_progress.'<br>Completed.: '.$total_tasks_completed.'<br>HOD: '.$total_tasks_hod.'<br>Manager.: '.$total_tasks_manager.'<br>GM: '.$total_tasks_gm.'</td>';
		
?>
</tr>










<!--<tr>
<th>Totals</th> -->
<?php
/*$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
  echo '<td align="center">-&nbsp;&nbsp;</td>';
}*/
//echo '<th><center>'.$courier_outward_count['count(*)'].'&nbsp;&nbsp;</center></th>';
?>
<!--</tr> -->
</table>

