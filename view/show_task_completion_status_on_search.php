<?php

include('../model/Model.php');

$task_id_from_tasks=$_GET['id1'];
$financial_year=$_GET['id2'];
$period_from=$_GET['id3'];
$period_to=$_GET['id4'];
$status=$_GET['id5'];

$task_names = array();
$task_id = array();
$process_id = array();
$task_id_tasks = '';
$count = 0;
$percentage_array = array();


if ($task_id_from_tasks!='Select')
{
		//forming the basic query to find tasks from task of the selected work type & financial year
		if($status == 'all')
		{
		$task_master_qry = "select task_id, task_id_from_tasks from task_master where task_id_from_tasks='$task_id_from_tasks' and task_status!='Deleted' and task_status!='Cancelled'  and (target_end_date>='$period_from' and target_end_date<='$period_to')";
		}
		else
		{
		$task_master_qry = "select task_id, task_id_from_tasks from task_master where task_id_from_tasks='$task_id_from_tasks' and task_status='$status'  and task_status!='Deleted'  and (target_end_date>='$period_from' and target_end_date<='$period_to')";
		}
		
		if ($financial_year!='Select')
		{	$task_master_qry = $task_master_qry." and year='$financial_year'";	}
		
		else
		{
		}
		$sq_task_master = mysql_query($task_master_qry);
		$count_task_master = mysql_num_rows($sq_task_master);
		while($res_task_master = mysql_fetch_assoc($sq_task_master))
		{
		    array_push($task_id, $res_task_master['task_id']);
			//echo $res_task_master['task_id']." ";
			
			if($count == 0)
			{
		    $sq_task_details = mysql_query("select process_id from task_details where task_id='$res_task_master[task_id]' order by sr_no");
			while($res_task_details = mysql_fetch_assoc($sq_task_details))
			{
              
			   array_push($process_id, $res_task_details['process_id']);
			   $sq_process_master = mysql_query("select * from process where process_id='$res_task_details[process_id]'");
			   while($res_process_master = mysql_fetch_assoc($sq_process_master))
			   {
			   		array_push($task_names, $res_process_master['process_name']);
			   }		  
		    }
			$count++; 
			}
		 }
		
	   
		
		
		echo "<tr><td colspan='5'><center><b>Total No Of Tasks = ".$count_task_master."</b></center></tr>";
		
		
		echo "<tr><th width='70%'>Process Name</th><th width=''>Percentage</th><th width=''>Done</th><th width=''>NA</th><th width=''>Pending</th></tr>";
		
	
	
}

 $done = 0;
 $na = 0;
 $blank = 0;
		
for($j=0; $j<sizeof($process_id); $j++)
{

//echo "select * from task_details, task_master where task_master.task_id_from_tasks='$task_id_from_tasks' and task_details.task_id=task_master.task_id and task_details.process_id='$process_id[$j]'";
        if($status == 'all')
		{
  		$sq_process_status = "select * from task_details, task_master where task_master.task_id_from_tasks='$task_id_from_tasks' and task_details.task_id=task_master.task_id and task_details.process_id='$process_id[$j]' and task_master.task_status!='Deleted' and task_status!='Cancelled'  and (task_master.target_end_date>='$period_from' and task_master.target_end_date<='$period_to')";
		if ($financial_year!='Select')
		{	$sq_process_status = $sq_process_status." and task_master.year='$financial_year'";	}
		
		$sq_process_status_qry = mysql_query($sq_process_status);
		}
		else
		{
		$sq_process_status = "select * from task_details, task_master where task_master.task_id_from_tasks='$task_id_from_tasks' and task_details.task_id=task_master.task_id and task_details.process_id='$process_id[$j]' and task_master.task_status!='Deleted' and task_master.task_status='$status' and (task_master.target_end_date>='$period_from' and task_master.target_end_date<='$period_to')";
		if ($financial_year!='Select')
		{	$sq_process_status = $sq_process_status." and task_master.year='$financial_year'";	}
		$sq_process_status_qry = mysql_query($sq_process_status);

		}
  
  	while($r_process_status = mysql_fetch_assoc($sq_process_status_qry))
	{
	
				if($r_process_status['process_status'] == 'DONE')
				{
				    $done++;
				}
				else if($r_process_status['process_status'] == 'NA')
				{
				    $na++;
				}
				else
				{
				    $blank++;
				}				
	}
  		$k = $j + 1;
		$percentage = ($k/sizeof($process_id))*100;
		
		array_push($percentage_array, round($percentage,2));
		 
		 echo '<tr>'.'<td>'.$task_names[$j].'</td>'; 
		 
		 echo '<td>'.round($percentage,2).'<b> %</b></td>'; 
		 
		 echo '<td><a href="#bottom" onmouseover="" onclick="showUser(\''.$process_id[$j].'\',\'DONE\',\''.$task_id_from_tasks.'\',\''.$financial_year.'\',\''.$period_from.'\',\''.$period_to.'\',\''.$status.'\')">'.$done.'</a></td>';	
		 		//names for DONE
					echo '<td><a href="#bottom" onmouseover="" onclick="showUser(\''.$process_id[$j].'\',\'NA\',\''.$task_id_from_tasks.'\',\''.$financial_year.'\',\''.$period_from.'\',\''.$period_to.'\',\''.$status.'\')">'.$na.'</a></td>';			//names for NA
					echo '<td><a href="#bottom" onmouseover="" onclick="showUser(\''.$process_id[$j].'\',\'\',\''.$task_id_from_tasks.'\',\''.$financial_year.'\',\''.$period_from.'\',\''.$period_to.'\',\''.$status.'\')">'.$blank.'</a></td></tr>';
					
	$done = 0;
	$na = 0;
	$blank = 0;
   
}



	
?>
<br />
<br />


<?php
for($m=0;$m<sizeof($percentage_array);$m++)
{
echo '<tr style="display:none"><td><input type="text" name="txt_per_arr'.$m.'" id="txt_per_arr'.$m.'" value="'.$percentage_array[$m].'" /></td></tr>';
}
?>
<input type="text" name="txt_per_count" id="txt_per_count" value="<?php echo sizeof($percentage_array); ?>" style="display:none" />

