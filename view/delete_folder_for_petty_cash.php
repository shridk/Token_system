<?php
$todays_date = date('dMY');
//$log_file_for_error = 'E:\wamp\www\latest copy\log\error_log_file_'.$todays_date.'.log';
//$log_file_for_split_petty_cash_petty_cash = 'E:\wamp\www\latest copy\log\split_document_petty_cash_log_file_'.$todays_date.'.log';

if(!isset($_SESSION))
 session_start();
 
$to_db = $_SESSION['to_database'];
mysql_connect("localhost", "root", "");

//echo "to db ".$to_db;

mysql_select_db($to_db) or die("Error in selecting database");

$folder_new_name = $_SESSION['attachment_folder_new'];


$dest = 'D:\AadiSoftFileStore\\'.$folder_new_name.'\\INTERNAL WORK';

echo "Petty cash folder name ".$dest."<br>";
//file_put_contents($log_file_for_split_petty_cash_petty_cash, "Petty cash folder name ".$dest."\r\n", FILE_APPEND | LOCK_EX);

//exit();

$array_petty_cash_old_id = array();
$array_petty_cash_new_id = array();

$array_notice_old_id = array();
$array_notice_new_id = array();


$petty_cash_path;
$notice_path;
	$sq_rename_records = mysql_query("select * from rename_records where type='PETTY CASH' or type='NOTICE BOARD'");// 
	while($res_rename_records = mysql_fetch_assoc($sq_rename_records))
	{
		if($res_rename_records['type']=='PETTY CASH')
		{
			$petty_cash_path = $dest."\\".$res_rename_records['type'];
			$petty_cash_path_old_id = $dest."\\".$res_rename_records['type']."\\".$res_rename_records['old_id'];
			$petty_cash_path_new_id = $dest."\\".$res_rename_records['type']."\\".$res_rename_records['new_id'];
			array_push($array_petty_cash_old_id,$petty_cash_path_old_id);
			array_push($array_petty_cash_new_id,$petty_cash_path_new_id);
			
		}
		/*elseif($res_rename_records['type']=='NOTICE BOARD')
		{
			$notice_path = $dest."\\".$res_rename_records['type'];
			$notice_board = $dest."\\".$res_rename_records['type'];
			$notice_board_old_id = $dest."\\".$res_rename_records['type']."\\".$res_rename_records['old_id'];
			$notice_board_new_id = $dest."\\".$res_rename_records['type']."\\".$res_rename_records['new_id'];
			array_push($array_notice_old_id,$notice_board_old_id);
			array_push($array_notice_new_id,$notice_board_new_id);
			
		}*/
		
	
	}
		
//////////////////////////////////function to delete petty cash folder///////////////////////////////
function delete_petty_cash_folder($petty_cash_path,$array_petty_cash_old_id,$array_petty_cash_new_id)
{
	$folder_in_petty_cash = glob($petty_cash_path . '\*' , GLOB_ONLYDIR);
	for($j=0;$j<sizeof($array_petty_cash_old_id);$j++)
	{
		for($i=0;$i<sizeof($folder_in_petty_cash);$i++)
		{
			if(isset($folder_in_petty_cash[$i]))
			{
				if($folder_in_petty_cash[$i] == $array_petty_cash_old_id[$j])
				{			
					//echo "Rename folder ".$array_petty_cash_old_id[$j]." to ".$array_petty_cash_new_id[$j]."<br>";					
					//rename($array_petty_cash_old_id[$j],$array_petty_cash_new_id[$j]);
					unset($folder_in_petty_cash[$i]);				
				}
			}			
	   }
	}
	
	end($folder_in_petty_cash);
	$lastIndex = key($folder_in_petty_cash);
	for($i=0;$i<=$lastIndex;$i++)
	{
		if(isset($folder_in_petty_cash[$i]))
		{			
			echo "Petty Cash folder deleted ".$folder_in_petty_cash[$i]."<br>";
			//file_put_contents($log_file_for_split_petty_cash_petty_cash, "Petty Cash folder deleted  ".$folder_in_petty_cash[$i]."\r\n", FILE_APPEND | LOCK_EX);			
			$cmd_remove_petty_cash = 'rmdir "'.$folder_in_petty_cash[$i].'" /S/Q';
			system($cmd_remove_petty_cash);	
		}
			
	}
}


function rename_petty_cash_folder($array_petty_cash_old_id,$array_petty_cash_new_id)
{
	for($j=0;$j<sizeof($array_petty_cash_old_id);$j++)
	{				
		echo "Rename folder ".$array_petty_cash_old_id[$j]." to ".$array_petty_cash_new_id[$j]."<br>";	
		//file_put_contents($log_file_for_split_petty_cash_petty_cash, "Rename folder ".$array_petty_cash_old_id[$j]." to ".$array_petty_cash_new_id[$j]."\r\n", FILE_APPEND | LOCK_EX);
		rename($array_petty_cash_old_id[$j],$array_petty_cash_new_id[$j]);
					
	}	
}
//////////////////////////////////end function to delete petty cash folder///////////////////////////////


////////////////////////////////// function to delete notice folder///////////////////////////////
/*function delete_notice_folder($notice_path,$array_notice_old_id,$array_notice_new_id)
{
	$folder_in_notice = glob($notice_path . '\*' , GLOB_ONLYDIR);
	for($j=0;$j<sizeof($array_notice_old_id);$j++)
	{
		for($i=0;$i<sizeof($folder_in_notice);$i++)
		{
			if(isset($folder_in_notice[$i]))
			{
				if($folder_in_notice[$i] == $array_notice_old_id[$j])
				{			
					echo "Rename folder ".$array_notice_old_id[$j]." to ".$array_notice_new_id[$j]."<br>";
					
					rename($array_notice_old_id[$j],$array_notice_new_id[$j]);
					unset($folder_in_notice[$i]);				
				}
			}			
	   }
	}
	
	end($folder_in_notice);
	$lastIndex = key($folder_in_notice);
	for($i=0;$i<=$lastIndex;$i++)
	{
		if(isset($folder_in_notice[$i]))
		{			
			echo "Notice folder deleted ".$folder_in_notice[$i]."<br>";
			$cmd_remove_notice = 'rmdir "'.$folder_in_notice[$i].'" /S/Q';
			system($cmd_remove_notice);	
		}
			
	}
}*/

//////////////////////////////////end function to delete notice folder///////////////////////////////
delete_petty_cash_folder($petty_cash_path,$array_petty_cash_old_id,$array_petty_cash_new_id);
rename_petty_cash_folder($array_petty_cash_old_id,$array_petty_cash_new_id);
//delete_notice_folder($notice_path,$array_notice_old_id,$array_notice_new_id);

?>