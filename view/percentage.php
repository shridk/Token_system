<?php
include('../model/Model.php');
	$done=0;	
	$na=0;	
	$pending=0;


$sq_master = mysql_query("select task_id from task_master");
while($r_task_master = mysql_fetch_assoc($sq_master))
{
		$sql_details = mysql_query("select * from task_details where task_id='$r_task_master[task_id]'");
		while($row_details = mysql_fetch_assoc($sql_details))
		{
			if($row_details['process_status'] == 'DONE')
			{	$done++;	}
			else if($row_details['process_status'] == 'NA')
			{	$na++;	}
			else
			{	$pending++;	}
		}
		$done_pending=$done+$pending;
		if($done_pending==0)
		{	$percentage=0;	}
		else
		{	$percentage = ($done/($done_pending))*100;	}
		$completion_percentage = round($percentage,2);
				
		$sq = mysql_query("update task_master set completion_percentage='$completion_percentage' where task_id='$r_task_master[task_id]'");
		
	$done=0;	
	$na=0;	
	$pending=0;
		
		echo "Updated";
}

?>