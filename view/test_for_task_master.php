<?php
include("../model/Model.php");
$task_id = array();
$arr_process = array();
$sr_no = array();

$sq_task_master1 = mysql_query("select task_id_from_tasks, task_id from task_master where task_id in('TASK-1571',
'TASK-1572',
'TASK-1573',
'TASK-1574',
'TASK-1575')");
			while($r_task_master1 = mysql_fetch_assoc($sq_task_master1))
			{
              $task_id = $r_task_master1['task_id'];
			  
			  $sq_tasks1 = mysql_query("select template_id from tasks where task_id='$r_task_master1[task_id_from_tasks]'");
			  while($r_tasks1 = mysql_fetch_assoc($sq_tasks1))
			  {
			     $sq_process_template1 = mysql_query("select process_id, sr_no from process_template where template_id='$r_tasks1[template_id]' order by sr_no");
				 while($r_process_template1 = mysql_fetch_assoc($sq_process_template1))
				 {
				  // array_push($task_id, $r_task_master1['task_id']);
				//   array_push($arr_process, $r_process_template1['process_id']);
				 //  array_push($sr_no, $r_process_template1['sr_no']);
				   
				   $sq_update_sr_no = mysql_query("update task_details set sr_no='$r_process_template1[sr_no]' where task_id='$task_id' and process_id='$r_process_template1[process_id]' and sr_no='0'");
				 }
			   }
			}
			
			//find process name from process id
	/*$arr_len = sizeof($arr_process);
	for($arr=0;$arr<$arr_len;$arr++)
	{
	//echo $sr_no[$arr];
//	$sq_task_details = mysql_query("select * from task_details where task_id='$task_id' and process_id='$arr_process[$arr]'");	
	$sq_update_sr_no = mysql_query("update task_details set sr_no='$sr_no[$arr]' where task_id='$task_id[$arr]' and process_id='$arr_process[$arr]'");
	}*/
mysql_close();

?>



<?php
include("../model/Model.php");
$task_id = array();
$arr_process = array();
$sr_no = array();

$sq_task_master1 = mysql_query("select task_id_from_tasks, task_id from task_master where task_id in('TASK-1571',
'TASK-1572',
'TASK-1573',
'TASK-1574',
'TASK-1575')");
			while($r_task_master1 = mysql_fetch_assoc($sq_task_master1))
			{
              $task_id = $r_task_master1['task_id'];
			  
			  $sq_tasks1 = mysql_query("select template_id from tasks where task_id='$r_task_master1[task_id_from_tasks]'");
			  while($r_tasks1 = mysql_fetch_assoc($sq_tasks1))
			  {
			     $sq_process_template1 = mysql_query("select process_id, sr_no from process_template where template_id='$r_tasks1[template_id]' order by sr_no");
				 while($r_process_template1 = mysql_fetch_assoc($sq_process_template1))
				 {
				  // array_push($task_id, $r_task_master1['task_id']);
				//   array_push($arr_process, $r_process_template1['process_id']);
				 //  array_push($sr_no, $r_process_template1['sr_no']);
				   
				   $sq_update_sr_no = mysql_query("update task_details set sr_no='$r_process_template1[sr_no]' where task_id='$task_id' and process_id='$r_process_template1[process_id]' and sr_no='0'");
				 }
			   }
			}
			
			//find process name from process id
	/*$arr_len = sizeof($arr_process);
	for($arr=0;$arr<$arr_len;$arr++)
	{
	//echo $sr_no[$arr];
//	$sq_task_details = mysql_query("select * from task_details where task_id='$task_id' and process_id='$arr_process[$arr]'");	
	$sq_update_sr_no = mysql_query("update task_details set sr_no='$sr_no[$arr]' where task_id='$task_id[$arr]' and process_id='$arr_process[$arr]'");
	}*/
	echo "done";
mysql_close();

?>