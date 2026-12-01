<?php
//include("../model/Model.php");
//include("delete_file_in_loop.php");
mysql_connect("localhost", "root", "xampp123");
mysql_select_db("client_token_appdb");

include("delete_file_in_loop_forms.php");


$folder_old_name = 'Client Documents';
$folder_new_name = 'Client Documents 2014';
$array_task_id = array();
//$array_of_task_name = array();

/////////////////////to stored////////
$array_forms = array();
$array_tasks = array();
$array_new_name_tasks = array();
$array_dest_form_year =  array();
$array_task_year =  array();
$array_client_task_path =  array();
$array_client_form_path = array();
$array_client_path = array();
$array_client = array();
$buf = '';
$clients_folders = array();
$array_years = array(); 

/////////////////////end to stored////////


  $c_drive = 'C:\New folder';

	if(chdir($c_drive))
{
	$source = $c_drive."\\".$folder_old_name;////for stoard old folder path name
	if(mkdir($folder_new_name))
	{
		$dest = $c_drive."\\".$folder_new_name;////for stoard new folder path name
		echo "Folder Created Successfully";
		
		$cmd= 'xcopy "'.$source.'" "'.$dest.'" /e/i';////for copy source to dest
		if(system($cmd))//// to execute system command
		{
			echo "copied from".$source." to ".$dest;
			$sq_follow_tasks = mysql_query("select * from rename_records, cust_group where cust_group.group_no in('G632') and rename_records.cust_code=cust_group.cust_no order by rename_records.cust_code");///select old form or task date to delete and rename folder and rename_records.cust_code=cust_group.cust_no
			while($res_follow_tasks = mysql_fetch_assoc($sq_follow_tasks))
			{
			if($buf == '')
			{
			  $buf = $res_follow_tasks['cust_code'];
			}
			
			if($buf != $res_follow_tasks['cust_code'])
			{
				delete_file_in_loop_forms($array_tasks,$array_dest_form_year,$array_forms);//fun. call to delete unwanted forms folder in year
				delete_file_in_loop_for_task($array_new_name_tasks,$array_task_year,$array_tasks, $array_forms);//fun. call to delete unwanted task folder in year
				delete_unwanted_year_folder($clients_folders, $array_years);//fun. call to delete unwanted client wise year

				$array_forms = array();
				$array_tasks = array();
				$array_new_name_tasks = array();
				$array_dest_form_year =  array();
				$array_task_year =  array();
				$array_client_task_path =  array();
				$array_client_form_path = array();
				$array_client_path = array();
				$array_years = array();
				$clients_folders = array();
			}
			
						$res_cust_name = mysql_fetch_assoc(mysql_query("select cust_name, cust_code from customer_master where cust_code='$res_follow_tasks[cust_no]'"));
						$res_group_name = mysql_fetch_assoc(mysql_query("select group_name from group_info where group_no='$res_follow_tasks[group_no]'"));
							
							$group_name = $res_group_name['group_name'];
							$client_name = $res_cust_name['cust_name'];
							if($res_cust_name['cust_code'] == $res_follow_tasks['cust_code'])
							{ 
							    $count = 0;
							    for($k=0;$k<sizeof($array_client);$k++)
								{
								  if($array_client[$k] == $res_cust_name['cust_code'])
								  {
								  	$count = 1;
								  }
								}
								if($count == 0)
								{
							    	array_push($array_client, $res_cust_name['cust_code']);
								}
								
								
								
								$client_folder = $dest."\\".$group_name."\\".$client_name;
								$count = 0;
							    for($k=0;$k<sizeof($clients_folders);$k++)
								{
								  if($clients_folders[$k] == $client_folder)
								  {
								  	$count = 1;
								  }
								}
								if($count == 0)
								{
							    	array_push($clients_folders, $client_folder);
								}
								
								
								$task_name = $res_follow_tasks['form_or_task_name'];
								$old_task_id = $res_follow_tasks['old_id'];
								$new_task_id = $res_follow_tasks['new_id'];
								$year = $res_follow_tasks['year'];
								$years_for_array = $dest."\\".$group_name."\\".$client_name."\\".$year;	
								
								
								
								
								if($res_follow_tasks['type'] == 'task')
								{
								   
									$task_year_path = $dest."\\".$group_name."\\".$client_name."\\".$year;										
									$total_tasks = $dest."\\".$group_name."\\".$client_name."\\".$year."\\".$old_task_id."_".$task_name;
									$dest_task_new_name = $dest."\\".$group_name."\\".$client_name."\\".$year."\\".$new_task_id."_".$task_name;
									array_push($array_tasks,$total_tasks);
									array_push($array_new_name_tasks,$dest_task_new_name);
									array_push($array_task_year,$task_year_path );
									
								}
								else if($res_follow_tasks['type'] == 'form')
								{	
									$dest_form_year_exist = $dest."\\".$group_name."\\".$client_name."\\".$year;
									$client_folder_path = $dest."\\".$group_name."\\".$client_name;
									$dest_form_exist = $dest."\\".$group_name."\\".$client_name."\\".$year."\\".$task_name;						
									array_push($array_forms,$dest_form_exist);	
									array_push($array_dest_form_year,$dest_form_year_exist);	
								}
								
								$count = 0;
								for($i=0;$i<sizeof($array_years);$i++)
								{
								  if($array_years[$i] == $years_for_array)
								  {
								    $count = 1;
								  }
								}
								if($count == 0)
								{
								  array_push($array_years, $years_for_array);
								}
							}
							$buf = $res_follow_tasks['cust_code'];
			}
			    delete_file_in_loop_forms($array_tasks,$array_dest_form_year,$array_forms);//fun. call to delete unwanted forms folder in year
				delete_file_in_loop_for_task($array_new_name_tasks,$array_task_year,$array_tasks, $array_forms);//fun. call to delete unwanted task folder in year
				delete_unwanted_year_folder($clients_folders, $array_years);//fun. call to delete unwanted client wise year
			
			
			$sq_group = mysql_query("select group_no, cust_no from cust_group where group_no in('G632')");
			while($r_grp = mysql_fetch_assoc($sq_group))
			{
			    $count = 0;
				for($i=0;$i<sizeof($array_client);$i++)
				{
				  if($array_client[$i] == $r_grp['cust_no'])
				  {
				     $count = 1;
				  }
				}
				
				if($count == 0)
				{
				  $r_cust_name = mysql_fetch_assoc(mysql_query("select cust_name,cust_code from customer_master where cust_code='$r_grp[cust_no]'"));
				  $r_group_name = mysql_fetch_assoc(mysql_query("select group_name from group_info where group_no='$r_grp[group_no]'"));
				  
				  $group_name = $r_group_name['group_name'];
				  $client_name = $r_cust_name['cust_name'];
				  
				  $client_folder_path = $dest."\\".$group_name."\\".$client_name;
				  	  echo $k."*****************".$client_folder_path;
				  delete_unwanted_client_year_folder($client_folder_path);
				}
			}
			
			
			}
		else						
		{
			echo "error to coping file";
			exit();
		}
	}
	else
	{			
		echo "Folder Created error";
		exit();
	}
}
else
{
	echo "C Drive change error";
	exit();		
}


		
		
?>