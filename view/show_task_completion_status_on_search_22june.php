<?php

include('../model/Model.php');

$task_id_from_tasks=$_GET['id1'];
$financial_year=$_GET['id2'];
$period_from=$_GET['id3'];
$period_to=$_GET['id4'];
$status=$_GET['id5'];

if ($task_id_from_tasks!='Select')
{
		//forming the basic query to find tasks from task of the selected work type & financial year
		if($status == 'all')
		{
		$task_master_qry = "select task_id from task_master where task_id_from_tasks='$task_id_from_tasks' and task_status!='Deleted'  and (target_end_date>='$period_from' and target_end_date<='$period_to')";
		}
		else
		{
		$task_master_qry = "select task_id from task_master where task_id_from_tasks='$task_id_from_tasks' and task_status='$status' and task_status!='Deleted'  and (target_end_date>='$period_from' and target_end_date<='$period_to')";
		}
		
		if ($financial_year!='Select')
		{	$task_master_qry = $task_master_qry." and year='$financial_year'";	}
		
		else
		{}
	//	echo $task_master_qry;
		
		//end of forming the basic query to find tasks from task of the selected work type & financial year
		
		
		
		//code to find the task details states of the tasks in task master that fit requirnment
		//echo '<table width="100%">';
		$sq_task_master = mysql_query($task_master_qry);
		echo mysql_num_rows($sq_task_master)." ";
		for ($count_task_master=0;$res_task_master = mysql_fetch_assoc($sq_task_master);$count_task_master++)
		{
				//echo '<tr>';
				$task_from_task_master = $res_task_master['task_id'];
				$sq_task_details = mysql_query("select * from task_details where task_id='$task_from_task_master' order by sr_no");
			
				for($count_task_details=0;$res_task_details = mysql_fetch_assoc($sq_task_details);$count_task_details++)
				{
//					echo $res_task_details['process_id']."|".$res_task_details['process_status']."<br>";
					$total[$count_task_master][$count_task_details]=$res_task_details['process_status'];
					//echo '<td>'.$total[$count_task_master][$count_task_details].'</td>';
					
				}//end of loop task_details
		
				
		}//end of loop task_master
		
		
		
		//find names of processes
		$sq_task_master = mysql_query($task_master_qry);
		$res_task_master = mysql_fetch_assoc($sq_task_master);
		$sq_template = mysql_fetch_assoc(mysql_query("select template_id from tasks where task_id='$task_id_from_tasks'"));
		$sq_task_details = mysql_query("select * from process_template where template_id='$sq_template[template_id]' order by sr_no");
		$total_process = 0 ;
		for($i=0;$res_task_details = mysql_fetch_assoc($sq_task_details);$i++)
		{
			$sq_process_name = mysql_query("select process_name from process where process_id='$res_task_details[process_id]'");
			$res_process_name= mysql_fetch_assoc($sq_process_name);
			$process_names_array[$i] = $res_process_name['process_name'];
			$process_id_array[$i] = $res_task_details['process_id'];
			$total_process++;
		}//end of loop of find names of processes
	
		echo "<tr><td colspan='5'><center><b>Total No Of Tasks = ".$count_task_master."</b></center></tr>";
		//if no task in task master fit req
		if ($count_task_master>0)
		{
				
				//code to find no of done,na,blanks in the saved array

				echo "<tr><th width='70%'>Process Name</th><th width=''>Percentage</th><th width=''>Done</th><th width=''>NA</th><th width=''>Pending</th></tr>";
				for($i=0,$k=1;$i<$count_task_details,$k<=$count_task_details;$i++,$k++)
				{
					for ($j=0,$done=0,$na=0,$blank=0;$j<$count_task_master;$j++)
					{
						if(array_key_exists($j,$total))
						{	
								if($total[$j][$i]=='DONE')
									$done++;
								else if($total[$j][$i]=='NA')
									$na++;
								else
									$blank++;
						}
						$percentage = ($k/$total_process)*100;
					}
					echo '<td>'.$k.'<b>. </b>'.$process_names_array[$i].'</td>';			//to show process name
					
					echo '<td>'.round($percentage,2).'<b> %</b></td>';          //for percentage		
					
					echo '<td><a href="#bottom" onmouseover="" onclick="showUser(\''.$process_id_array[$i].'\',\'DONE\',\''.$task_id_from_tasks.'\',\''.$financial_year.'\',\''.$period_from.'\',\''.$period_to.'\',\''.$status.'\')">'.$done.'</a></td>';			//names for DONE
					echo '<td><a href="#bottom" onmouseover="" onclick="showUser(\''.$process_id_array[$i].'\',\'NA\',\''.$task_id_from_tasks.'\',\''.$financial_year.'\',\''.$period_from.'\',\''.$period_to.'\',\''.$status.'\')">'.$na.'</a></td>';			//names for NA
					echo '<td><a href="#bottom" onmouseover="" onclick="showUser(\''.$process_id_array[$i].'\',\'\',\''.$task_id_from_tasks.'\',\''.$financial_year.'\',\''.$period_from.'\',\''.$period_to.'\',\''.$status.'\')">'.$blank.'</a></td></tr>';			//names for Pending

				}//end of loop to find no of done,na,blanks in the saved array
		}//end of if no task in task master fit req	
		
}//end of if 	task_id_from_tasks is !='Select'
?>
