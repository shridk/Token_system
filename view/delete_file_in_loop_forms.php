<?php

//$log_file_for_error = 'E:\wamp\www\latest copy\log\error_log_file_'.$todays_date.'.log';
//$log_file_for_split_doc_function = 'E:\wamp\www\latest copy\log\split_documents_log_file_'.$todays_date.'.log';

///////////////////////////////function to delete unwanted forms only //////////////////////////////////////////
function delete_file_in_loop_forms($array_tasks, $array_dest_form_year, $array_forms)//, $array_new_name_forms
{		
		echo "<table border='1' width='1510'>";
		for($a=0;$a<sizeof($array_dest_form_year);$a++)
		{
		    $count1 = 0;
			$folder_years = glob($array_dest_form_year[$a] . '\*' , GLOB_ONLYDIR);
			for($j=0;$j<sizeof($array_forms);$j++)
			{
				$lastIndex = sizeof($folder_years);
				//echo "actual size of array ".$lastIndex."<br>";
				for($i=0;$i<=$lastIndex;$i++)
				{				
					if(isset($folder_years[$i]))
					{	 		
						if($folder_years[$i]==$array_forms[$j])
						{
						
						  // echo "unset value $i -- $lastIndex ".$folder_years[$i]."<br>";
						   unset($folder_years[$i]);						
						}
					}
					end($folder_years);
					$lastIndex = key($folder_years);
					//echo "end of for loop ".$lastIndex."<br>";
				 }
			}	
			
			end($folder_years);
			$lastIndex = key($folder_years);
			//echo $lastIndex;
			
			if(sizeof($array_tasks) != 0)
		   { 
				 for($t=0;$t<sizeof($array_tasks);$t++)
				{
					
					for($i=0;$i<=$lastIndex;$i++)
					{
						if(isset($folder_years[$i]))
						{
	
							if($folder_years[$i]==$array_tasks[$t])
							{
								$count1 = $count1 + 1;
							}	
						}
					}	
				}
		   }	
		
		   
			for($m=0;$m<=$lastIndex;$m++)
			{	
			    if(isset($folder_years[$m]))	
				{	
				    if($count1 == 0)
					{
							echo "<tr><td bgcolor='#FF6464' colspan='2'>Forms to delete * ".$folder_years[$m]."</td></tr>";
							//file_put_contents($log_file_for_split_doc_function, "Forms to delete * ".$folder_years[$m]."\r\n", FILE_APPEND | LOCK_EX);
							$dest_form_exists_dir = 'rmdir "'.$folder_years[$m].'" /S/Q';
							system($dest_form_exists_dir);
						
					}	
				    if(sizeof($array_tasks) == 0)
					{
						    echo "<tr><td bgcolor='#FF6464' colspan='2'>Forms to delete ** ".$folder_years[$m]."</td></tr>";
							//file_put_contents($log_file_for_split_doc_function, "Forms to delete ** ".$folder_years[$m]."\r\n", FILE_APPEND | LOCK_EX);
					    	$dest_form_exists_dir = 'rmdir "'.$folder_years[$m].'" /S/Q';
						    system($dest_form_exists_dir);
						
					}
					else
					{
						if(!strstr($folder_years[$m],'TASK'))
						{
							//for($q=0;$q<sizeof($array_forms);$q++)
							{
								//if(!is_dir($array_forms[$q]))
								{
									echo "<tr><td bgcolor='#FF6464' colspan='2'>Forms to delete *** ".$folder_years[$m]."</td></tr>";
									//file_put_contents($log_file_for_split_doc_function, "Forms to delete *** ".$folder_years[$m]."\r\n", FILE_APPEND | LOCK_EX);
									$dest_form_exists_dir = 'rmdir "'.$folder_years[$m].'" /S/Q';
									system($dest_form_exists_dir);	
								}
								//else
								{
								//	echo "Forms array ".$array_forms[$q]."<br>";
								}				
							}
						}
					}
						
				}
			}			
			
		}
		
		echo "</table>";
		
}
		
////////////////////////////////End function to delete unwanted forms only//////////////////////////////////	


//////////////////////to rename form folder///////////////////////
function rename_form_folder($array_dest_form_year, $array_forms, $array_new_name_forms)
{	echo "<table border='1' width='1510'>";		
	//for($a=0;$a<sizeof($array_dest_form_year);$a++)
	{
		$count1 = 0;
		//$folder_years = glob($array_dest_form_year[$a] . '\*' , GLOB_ONLYDIR);
		for($j=0;$j<sizeof($array_forms);$j++)
		{
			if(is_dir($array_forms[$j]))
			{
			  rename($array_forms[$j],$array_new_name_forms[$j]);
			  echo "<tr><td bgcolor='#FFD5EA' colspan='2'>Rename form ".$array_forms[$j]." to ".$array_new_name_forms[$j]."</td></tr>";
			  //file_put_contents($log_file_for_split_doc_function, "Rename form ".$array_forms[$j]." to ".$array_new_name_forms[$j]."\r\n", FILE_APPEND | LOCK_EX);
			}
			else
			{
				echo "<tr><td bgcolor='#FFBD9D' colspan='2'>To Rename form not exists ".$array_forms[$j]." to ".$array_new_name_forms[$j]."</td></tr>";
				//file_put_contents($log_file_for_split_doc_function, "To Rename form not exists ".$array_forms[$j]." to ".$array_new_name_forms[$j]."\r\n", FILE_APPEND | LOCK_EX);
			}
		}				
	}
	echo "</table>";
}

//////////////////////to rename form folder///////////////////////


///////////////////rename folder for task/////////////////

function rename_task_folder($array_task_year,$array_tasks,$array_new_name_tasks)
{	
echo "<table border='1' width='1510'>";	
	//for($a=0;$a<sizeof($array_task_year);$a++)
	{
		$count1 = 0;
		//$folder_years = glob($array_task_year[$a] . '\*' , GLOB_ONLYDIR);
		for($j=0;$j<sizeof($array_tasks);$j++)
		{
			if(is_dir($array_tasks[$j]))
			{
			  rename($array_tasks[$j],$array_new_name_tasks[$j]);
			  echo "<tr><td bgcolor='#FFD5EA' colspan='2'>Rename Task ".$array_tasks[$j]." to ".$array_new_name_tasks[$j]."</td></tr>";
			  //file_put_contents($log_file_for_split_doc_function, "Rename Task ".$array_tasks[$j]." to ".$array_new_name_tasks[$j]."\r\n", FILE_APPEND | LOCK_EX);
			 }
			 else
			 {
			 	 echo "<tr><td bgcolor='#FFBD9D' colspan='2'>Rename Task folder not exist".$array_tasks[$j]." to ".$array_new_name_tasks[$j]."</td></tr>";
				 //file_put_contents($log_file_for_split_doc_function, "Rename Task folder not exist ".$array_tasks[$j]."\r\n", FILE_APPEND | LOCK_EX);
			 }
			  
		}				
	}
	echo "</table>";
}

////////////////////////////////function to delete unwanted task  //////////////////////////////////	
function delete_file_in_loop_for_task($array_task_year,$array_tasks, $array_forms)//$array_new_name_tasks,
{
echo "<table border='1' width='1510'>";
//echo "Tasks:".sizeof($array_tasks);
		for($q=0;$q<sizeof($array_task_year);$q++)
		{
			//echo "year task ".$array_task_year[$q]."<br>";
			$task_year_folder = glob($array_task_year[$q] . '\*' , GLOB_ONLYDIR);
			//echo "folder size:".sizeof($task_year_folder);
			$count1 = 0;
			
			for($a=0;$a<sizeof($array_tasks);$a++)
			{
				$lastIndex = sizeof($task_year_folder);
				for($i=0;$i<=$lastIndex;$i++)
				{

					if(isset($task_year_folder[$i]))
					{
						if($task_year_folder[$i]==$array_tasks[$a])
						{												
							unset($task_year_folder[$i]);						
						}	
					}
					end($task_year_folder);
					$lastIndex = key($task_year_folder);
				}	
				
				
			}
			
			end($task_year_folder);
			$lastIndex = key($task_year_folder);
			
          //To find whether this year is having form also or not
           if(sizeof($array_forms) != 0)
		   {
					 for($a=0;$a<sizeof($array_forms);$a++)
					{
						
						for($i=0;$i<=$lastIndex;$i++)
						{
							if(isset($task_year_folder[$i]))
							{
								if($task_year_folder[$i]==$array_forms[$a])
								{
									$count1 = $count1 + 1;
								}	
							}
						}	
					}

		   }
			
				
			for($m=0;$m<=$lastIndex;$m++)
			{
			   if(isset($task_year_folder[$m]))
			   {
					  if($count1 == 0)
					  {
					  	    	echo "<tr bgcolor='#FF6464'><td colspan='2'>Task to delete * ".$task_year_folder[$m]."</td></tr>";
								//file_put_contents($log_file_for_split_doc_function, "Task to delete * ".$task_year_folder[$m]."\r\n", FILE_APPEND | LOCK_EX);
						   		$dest_form_exists_dir = 'rmdir "'.$task_year_folder[$m].'" /S/Q';						
						        system($dest_form_exists_dir);	
							
					  }
			       if(sizeof($array_forms) == 0)
				   {
				   	    echo "<tr><td bgcolor='#FF6464' colspan='2'>Task to delete ** ".$task_year_folder[$m]."</td></tr>";
						//file_put_contents($log_file_for_split_doc_function, "Task to delete ** ".$task_year_folder[$m]."\r\n", FILE_APPEND | LOCK_EX);
				        $dest_form_exists_dir = 'rmdir "'.$task_year_folder[$m].'" /S/Q';						
					    system($dest_form_exists_dir);						  
				   }
				   else
				   {
						if(strstr($task_year_folder[$m], 'TASK'))
						{
							//echo $task_year_folder[$m];
						//	echo "delete me:".$task_year_folder[$m];
							echo "<tr><td bgcolor='#FF6464' colspan='2'>Task to delete *** ".$task_year_folder[$m]."</td></tr>";
							//file_put_contents($log_file_for_split_doc_function, "Task to delete *** ".$task_year_folder[$m]."\r\n", FILE_APPEND | LOCK_EX);
							$dest_form_exists_dir = 'rmdir "'.$task_year_folder[$m].'" /S/Q';						
							system($dest_form_exists_dir);	
						}
				   }
				}								
			}		
			
		}
		echo "</table>";
		
}
////////////////////////////////end function to delete unwanted task  //////////////////////////////////



////////////////////////////////function to delete unwanted years folder in client folder  //////////////////////////////////

function delete_unwanted_year_folder($array_client_path, $array_years)
{
echo "<table border='1' width='1510'>";
	for($k=0;$k<sizeof($array_client_path);$k++)
	{
		$years_folder_in_task = glob($array_client_path[$k] . '\*' , GLOB_ONLYDIR);

		for($m=0;$m<sizeof($array_years);$m++)
		{
			$lastelement = sizeof($years_folder_in_task);
			for($l=0;$l<=$lastelement;$l++)
			{
				if(isset($years_folder_in_task[$l]))
				{
					if($years_folder_in_task[$l] == $array_years[$m])
					{		
						unset($years_folder_in_task[$l]);					
					}
					
				}
				end($years_folder_in_task);				
				$lastelement = key($years_folder_in_task);		
			}
				
		}
	 }
		end($years_folder_in_task);				
		$lastelement = key($years_folder_in_task);						
		for($z=0;$z<=$lastelement;$z++)
		{	
		//	echo "<br><br>";
		//	echo "To delete ".$years_folder_in_task[$z]."<br>";
			if(isset($years_folder_in_task[$z]))	
			{	
				if(!strstr($years_folder_in_task[$z],'BASIC'))
				{
				echo "<tr><td bgcolor='#FF6464' colspan='2'>Unwanted year folder * ".$years_folder_in_task[$z]."</td></tr>";
				//file_put_contents($log_file_for_split_doc_function, "Unwanted year folder * ".$years_folder_in_task[$z]."\r\n", FILE_APPEND | LOCK_EX);
				$dest_task_exists_dir = 'rmdir "'.$years_folder_in_task[$z].'" /S/Q';
				system($dest_task_exists_dir);	
				}					
			}
		}
		echo "</table>";
}
////////////////////////////////function to delete unwanted years folder in client folder  //////////////////////////////////

function delete_unwanted_client_year_folder($array_client_path)
{   
		echo "<table border='1' width='1510'>";
		$years_folder_in_client = glob($array_client_path . '\*' , GLOB_ONLYDIR);
		for($l=0;$l<sizeof($years_folder_in_client);$l++)
			{
				//echo "client to delete".$years_folder_in_task[$z]."<br>";
				if(!strstr($years_folder_in_client[$l],'BASIC'))
				{
				echo "<tr><td bgcolor='#FF6464' colspan='2'>Unwanted year folder ** ".$years_folder_in_client[$l]."</td></tr>";
				//file_put_contents($log_file_for_split_doc_function, "Unwanted year folder ** ".$years_folder_in_client[$l]."\r\n", FILE_APPEND | LOCK_EX);
				$dest_task_exists_dir = 'rmdir "'.$years_folder_in_client[$l].'" /S/Q';
				system($dest_task_exists_dir);			
				}			
			}
		echo "</table>";			
}
////////////////////////////////function to delete unwanted years folder in client folder  //////////////////////////////////


/////////////////////////////////////////function to show counts ///////////////////////////////////////////////////////////
function show_files_count($array_old_folder_task,$array_new_name_tasks,$array_old_folder_form,$array_new_name_forms)
{
	echo "<table border='1' width='1510'>";
	echo "<tr><td width='500'> Total path </td><td width='300'> Count </td></tr>";
	for($a=0;$a<sizeof($array_old_folder_task);$a++)
	{
		//echo "task path old ".$array_tasks[$a]."<br>";
		$file_name_for_task_old_path = glob($array_old_folder_task[$a] . '\*');	
		echo "<tr bgcolor='#FFFF66'><td>Total files of task in source : $array_old_folder_task[$a]</td><td>".sizeof($file_name_for_task_old_path)."</td></tr>";
		//file_put_contents($log_file_for_split_doc_function, "Total files of task in source : ".$array_old_folder_task[$a].sizeof($file_name_for_task_old_path)."\r\n", FILE_APPEND | LOCK_EX);
		for($c=0;$c<sizeof($file_name_for_task_old_path);$c++)
		{
			//echo "<tr bgcolor='#FFFF66'><td colspan='2'>Files names ".$file_name_for_task_old_path[$c]."</td></tr>";
		}	
	}
	
	for($a=0;$a<sizeof($array_new_name_tasks);$a++)
	{
		//echo "task path new ".$array_new_name_tasks[$a]."<br>";
		$file_name_for_task_new_path = glob($array_new_name_tasks[$a] . '\*');	
		echo "<tr bgcolor='#66FF99'><td>Total files of task in new folder : $array_new_name_tasks[$a] </td><td>".sizeof($file_name_for_task_new_path)."</td></tr>";		
		//file_put_contents($log_file_for_split_doc_function, "Total files of task in new folder : ".$array_new_name_tasks[$a].sizeof($file_name_for_task_new_path)."\r\n", FILE_APPEND | LOCK_EX);
		for($b=0;$b<sizeof($file_name_for_task_new_path);$b++)
		{
			//echo "<tr bgcolor='#66FF99'><td colspan='2'>Files names ".$file_name_for_task_new_path[$b]."</td></tr>";		
		}	
	}		
		
	
	for($a=0;$a<sizeof($array_old_folder_form);$a++)
	{
		
		$file_name_for_form_old_path = glob($array_old_folder_form[$a] . '\*');
		//echo "form path new ".$file_name_for_form_old_path[$a]."<br>";
		echo "<tr bgcolor='#A8A8FF'><td >Total files of form in source : $array_old_folder_form[$a] </td><td>".sizeof($file_name_for_form_old_path)."</td></tr>";
		//file_put_contents($log_file_for_split_doc_function, "Total files of form in source : ".$array_old_folder_form[$a].sizeof($file_name_for_form_old_path)."\r\n", FILE_APPEND | LOCK_EX);
		for($c=0;$c<sizeof($file_name_for_form_old_path);$c++)
		{
			//echo "<tr bgcolor='#A8A8FF'><td colspan='2'>Files names ".$file_name_for_form_old_path[$c]."</td></tr>";
		}	
	}
	
	for($a=0;$a<sizeof($array_new_name_forms);$a++)
	{
		//echo "form path new ".$array_new_name_forms[$a]."<br>";
		$file_name_for_form_new_path = glob($array_new_name_forms[$a] . '\*');		
		echo "<tr><td bgcolor='#6633FF'>Total files of form in new folder : $array_new_name_forms[$a]</td><td>".sizeof($file_name_for_form_new_path)."</td></tr>";	
		//file_put_contents($log_file_for_split_doc_function, "Total files of form in new folder : ".$array_new_name_forms[$a].sizeof($file_name_for_form_new_path)."\r\n", FILE_APPEND | LOCK_EX);	
		for($b=0;$b<sizeof($file_name_for_form_new_path);$b++)
		{
			//echo "<tr bgcolor='#6633FF'><td colspan='2'>Files names ".$file_name_for_task_new_path[$b]."</td></tr>";		
		}	
	}
	echo "</table>";
}


////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
					
?>