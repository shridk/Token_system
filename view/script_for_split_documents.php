<?php

mysql_connect("localhost", "root", "");
if(!isset($_SESSION))
 session_start();
 
mysql_select_db($_SESSION['to_database']);

$c_drive = 'D:\AadiSoftFileStore';

$folder_old_name = $_SESSION['attachment_folder_old'];

$folder_new_name = $_SESSION['attachment_folder_new'];


$todays_date = date('dMY');

 
include("delete_file_in_loop_forms.php");

//$log_file_for_error = 'E:\wamp\www\latest copy\log\error_log_file_'.$todays_date.'.log';
//$log_file_for_split_doc = 'E:\wamp\www\latest copy\log\split_document_log_file_'.$todays_date.'.log';
/////////////////////to stored////////
$array_forms = array();
$array_task_id = array();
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
$array_new_name_forms = array();

$array_old_folder_task = array(); 
$array_old_folder_form = array();

/////////////////////end to stored////////




if(chdir($c_drive))
{
	$source = $c_drive."\\".$folder_old_name;////for stoard old folder path name
	if(mkdir($folder_new_name))
	{
		$dest = $c_drive."\\".$folder_new_name;////for stoard new folder path name
		echo "Folder Created Successfully<br>";
		//file_put_contents($log_file_for_split_doc, "Folder Created Successfully ".$folder_new_name."\r\n", FILE_APPEND | LOCK_EX);
		
		$cmd= 'xcopy "'.$source.'" "'.$dest.'" /e/y';////for copy source to dest
		if(system($cmd))//// to execute system command
		{
			echo "copied from".$source." to ".$dest."<br>";
			//file_put_contents($log_file_for_split_doc, "copied from ".$source." to ".$dest."\r\n", FILE_APPEND | LOCK_EX);
			
			$sq_follow_tasks = mysql_query("select * from rename_records, cust_group where rename_records.cust_code=cust_group.cust_no order by rename_records.cust_code");///select old form or task date to delete and rename folder and rename_records.cust_code=cust_group.cust_no cust_group.group_no in('G5') and //and cust_group.group_no in ('G632','G5')
			// and rename_records.cust_code='297' and rename_records.cust_code='1889'cust_group.group_no = 'G100' and
			// cust_group.group_no in ('G486','G22','632') and
			while($res_follow_tasks = mysql_fetch_assoc($sq_follow_tasks))
			{
			if($buf == '')
			{
			  $buf = $res_follow_tasks['cust_code'];
			}
			
			if($buf != $res_follow_tasks['cust_code'])
			{
				delete_file_in_loop_forms($array_tasks,$array_dest_form_year,$array_forms);//fun. call to delete unwanted forms folder in year ,$array_new_name_forms
				delete_file_in_loop_for_task($array_task_year,$array_tasks, $array_forms);//fun. call to delete unwanted task folder in year $array_new_name_tasks,
				delete_unwanted_year_folder($clients_folders, $array_years);//fun. call to delete unwanted client wise year
				rename_form_folder($array_dest_form_year,$array_forms,$array_new_name_forms);//,$array_new_name_forms
				rename_task_folder($array_task_year,$array_tasks,$array_new_name_tasks);// for task rename
				show_files_count($array_old_folder_task,$array_new_name_tasks,$array_old_folder_form,$array_new_name_forms);//to show counts 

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
				$array_new_name_forms = array();
				$array_old_folder_task = array();
				$array_old_folder_form = array();
			}
			
						$res_cust_name = mysql_fetch_assoc(mysql_query("select cust_name, cust_code from customer_master where cust_code='$res_follow_tasks[cust_no]'"));
						$res_group_name = mysql_fetch_assoc(mysql_query("select group_name from group_info where group_no='$res_follow_tasks[group_no]'"));
							
							$group_name_to_trim = $res_group_name['group_name'];
							$client_name_to_trim  = $res_cust_name['cust_name'];
							
							
							$group_name = trim($group_name_to_trim." ");
							$client_name = trim($client_name_to_trim." ");
							
							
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
									if($task_name == 'RECTI U/S 154 OF INCOME TAX')	
									{
										$task_name = 'RECTIFICATION US 154 OF INCOME TAX ACT';
									}				
									else if($task_name == 'ABD/DBD CHECKING')	
									{
										$task_name = 'ABD DBD CHECKING';
									}
								   
									$task_year_path = $dest."\\".$group_name."\\".$client_name."\\".$year;										
									$total_tasks = $dest."\\".$group_name."\\".$client_name."\\".$year."\\".$old_task_id."_".$task_name;
									$dest_task_new_name = $dest."\\".$group_name."\\".$client_name."\\".$year."\\".$new_task_id."_".$task_name;
									
									$task_old_path = $source."\\".$group_name."\\".$client_name."\\".$year."\\".$old_task_id."_".$task_name;
									
									array_push($array_tasks,$total_tasks);
									array_push($array_new_name_tasks,$dest_task_new_name);
									array_push($array_task_year,$task_year_path );
									array_push($array_old_folder_task,$task_old_path );
									
									
								}
								else if($res_follow_tasks['type'] == 'form')
								{	
									if($task_name == 'RECEIPT AND PAYMENT')	
									{
										$task_name = 'Tax Payment';
									}				
									else if($task_name == 'RECTI U/S 154 OF INCOME TAX')	
									{
										$task_name = 'RECTIFICATION US 154 OF INCOME TAX ACT';
									}
									$dest_form_year_exist = $dest."\\".$group_name."\\".$client_name."\\".$year;
									$client_folder_path = $dest."\\".$group_name."\\".$client_name;
									$dest_form_exist = $dest."\\".$group_name."\\".$client_name."\\".$year."\\".$old_task_id."_".$task_name;									
									$dest_form_new_name = $dest."\\".$group_name."\\".$client_name."\\".$year."\\".$new_task_id."_".$task_name;		
									
									$form_old_path = $source."\\".$group_name."\\".$client_name."\\".$year."\\".$old_task_id."_".$task_name;				
									array_push($array_forms,$dest_form_exist);	
									array_push($array_dest_form_year,$dest_form_year_exist);	
									array_push($array_new_name_forms,$dest_form_new_name);
									array_push($array_old_folder_form,$form_old_path );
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
								  array_push($array_years,$years_for_array);
								}
							}
							$buf = $res_follow_tasks['cust_code'];
			}
		//	print_r($array_forms);
			//print_r($array_new_name_forms);
			    delete_file_in_loop_forms($array_tasks,$array_dest_form_year,$array_forms);//fun. call to delete unwanted forms folder in year ,$array_new_name_forms
				delete_file_in_loop_for_task($array_task_year,$array_tasks, $array_forms);//fun. call to delete unwanted task folder in year $array_new_name_tasks,
				delete_unwanted_year_folder($clients_folders, $array_years);//fun. call to delete unwanted client wise year
				rename_form_folder($array_dest_form_year,$array_forms,$array_new_name_forms);
				rename_task_folder($array_task_year,$array_tasks,$array_new_name_tasks);// for task rename
				show_files_count($array_old_folder_task,$array_new_name_tasks,$array_old_folder_form,$array_new_name_forms);//to show counts 
			
			$sq_group = mysql_query("select group_no, cust_no from cust_group");// where group_no in ('G632','G5')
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
				  //echo $k."*****************".$client_folder_path;
				  delete_unwanted_client_year_folder($client_folder_path);
				}
			}
			
			
			}
		else						
		{
			echo "error to coping file";
			//file_put_contents($log_file_for_error, "error to coping file "."\r\n", FILE_APPEND | LOCK_EX);
			exit();
		}

	}
	else
	{			
		echo "Folder Created error";
		//file_put_contents($log_file_for_error, "Folder Created error "."\r\n", FILE_APPEND | LOCK_EX);
		exit();
	}
}
else
{
	echo "C Drive change error";
	//file_put_contents($log_file_for_error, "C Drive change error "."\r\n", FILE_APPEND | LOCK_EX);
	exit();		
}


		
include("delete_folder_for_petty_cash.php");		
include("counts_for_split_database.php");


$username = "root"; 
$password = ""; 
$hostname = "localhost"; 
$dbname   = $_SESSION['from_database'];
$dumpfname = $dbname .".sql";

$delete_path = "DeletedDatabase".date('dMY');
$db_backup_path = "D:\\AadiSoftFileStore\\DB_Backup_MySQL_Data\\".$delete_path;


//$command = "E:\\wamp\\bin\\mysql\\mysql5.1.36\\bin\\mysqldump -u $username $dbname  > $db_backup_path\\$dumpfname"; //-p $password $dbname  > E:\AadiSoftFileStore\\test1.sql
$command = "D:\\xampp\\mysql\\bin\\mysqldump -u $username $dbname  > $db_backup_path\\$dumpfname"; //-p $password $dbname  > E:\AadiSoftFileStore\\test1.sql
	

//echo $command;
if(!system($command))
{
	echo "Backup successfully on location $db_backup_path\\$dumpfname";
}
else
{
	echo "Error to Backup database $dumpfname";
	exit();
}
 
 
//$link = mysql_connect('localhost', 'root', 'xampp123');
$link = mysql_connect('localhost', 'root', '');
if (!$link) {
    die('Could not connect: ' . mysql_error());
}

$sql = "DROP DATABASE $dbname";
if (mysql_query($sql, $link)) {
    echo "Database $dbname was successfully dropped\n";
} else {
    echo 'Error dropping database: ' . mysql_error() . "\n";
}

/*$s = $c_drive."\\".$_SESSION['attachment_folder_old'];
$d = $c_drive."\\".$_SESSION['attachment_folder_old'].'to'.date('dMY');
//if(is_dir($s))
//{
	if(rename($s,$d))
	 echo "Rename main folder $s to $d";
	else
	 echo "Rename main folder error";
//}
//else
//{
	//echo "Error to rename main old folder name";
//}*/

?>