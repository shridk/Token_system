<?php
if(!class_exists('Model'))
{
include("../model/Model_for_roc.php");
}
include("generic_create_task.php");

function dateconvert_generic_existing_tasks($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}


function generic_existing_tasks_for_roc($table_name1,$primary_field,$inpute_type,$form_id,$cust_code,$year,$add_update)
{
   if($add_update == 'Add')
	{
		$form_id = $_SESSION['form_code']; 
	}

	
	list($table_name,$form_name) = preg_split('[@]', $table_name1);
	
	$sq_task_id_form_tasks = mysql_query("select task_id as work_id from tasks where task_name='$form_name'");
	$row_task_id_form_tasks = mysql_fetch_assoc($sq_task_id_form_tasks);
    $task_id_form_tasks = $row_task_id_form_tasks['work_id']; 
	$sq_task = mysql_query("select * from task_master where cust_code='$cust_code' and year='$year' and task_status!='Cancelled' and task_status!='Deleted' and task_id_from_tasks='$task_id_form_tasks'");

	 
	 
	$count_sq_task = mysql_num_rows($sq_task);
	if($count_sq_task>0)
	{
		echo '<table width = "100%">'; 
		echo '<tr><th>Task ID</th><th>Created Date</th><th>Created By</th><th>Assigned to</th><th>Input Type<th>Update</th></tr>';
		while($row_task_data = mysql_fetch_assoc($sq_task))
		{
		$sq_created_by = mysql_query("select emp_name from emp where emp_no='$row_task_data[created_by]'");
		$row_created_by = mysql_fetch_assoc($sq_created_by);
        $created_by = $row_created_by['emp_name'];
		
		$sq_assigned_to = mysql_query("select emp_name from emp where emp_no='$row_task_data[assigned_to]'");
		$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);
        $assigned_to = $row_assigned_to['emp_name'];
		
			$task_created_date = dateconvert_generic_existing_tasks($row_task_data['created_date']);
		echo '<tr>';
			echo '<td>'.$row_task_data['task_id'].'</td><td>'.$task_created_date.'</td><td>'.$created_by.'</td><td>'.$assigned_to.'</td><td>'.$row_task_data['input_type'].'</td><td>'.'<form name="frm_update_task" id="frm_update_task" action="../../view/update_task_master.php" method="post">'.'<input type="text" id="cmb_task_id" name="cmb_task_id" value="'.$row_task_data['task_id'].'" style="display:none" />'.'<input type="submit" name="btn_task_id" id="btn_task_id" value="Update Task" /></form>'.'</td>';	
		echo '</tr>';
		}
	 	echo '</table>';
		
		echo '<table width = "100%">';
		echo '<tr>';
		echo '<center>';generic_create_task($table_name1,$primary_field,$inpute_type,$form_id,'','','',$add_update); echo '</center>';
		echo '</tr>';

		echo '</table>';

		
	}
	else 
    {
	
		echo '<center>';generic_create_task($table_name1,$primary_field,$inpute_type,$form_id,'','','',$add_update); echo '</center>';}
}

?>