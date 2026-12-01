<?php
include("../model/Model.php");
$count = 0;
$count_not = 0;
$total_group_client = 1;
/*$sq_customer_master = mysql_query("select cust_name from customer_master where cust_group=''");
while ($res_customer_master = mysql_fetch_assoc($sq_customer_master))
{	$client_name = 	$res_customer_master['cust_name'];
			$base_path = 'E:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
			if (chdir($base_path))
			{
				if(is_dir($client_name))
				{
					$count++;
				}
			}
			
}*/

//$sq_group_info = mysql_query("select * from group_info");	//get all group names
//while ($res_group_info = mysql_fetch_assoc($sq_group_info))
//{
	$sq_group_master = mysql_query("select * from cust_group order by group_no");
	while ($res_group_master = mysql_fetch_assoc($sq_group_master))
	{	
		$res_group_name = mysql_fetch_assoc(mysql_query("select group_name from group_info where group_no='$res_group_master[group_no]'"));

		$group_name = 	$res_group_name['group_name'];
                
		$sq_cust_name = mysql_query("select cust_name from customer_master where cust_code='$res_group_master[cust_no]'");
		while($res_cust_name = mysql_fetch_assoc($sq_cust_name))
		{
		
				$cust_name = $res_cust_name['cust_name'];
				//$cust_name1 = $cust_name."_OLD";
				$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
				if (chdir($base_path))
				{
					if(!is_dir($group_name))
					{
						//echo $group_name." client: ".$cust_name."<br>";
						

						echo $group_name."<br>";
						
									
						$count++;
						chdir('..');
						$path = 'C:\test';
					        if(chdir($path))
						{
						 $group_name1 = $group_name."_NEW";
							
						 @mkdir($group_name1);

                                                 
						 $source = $base_path."\\".$cust_name;
						 $cust_name1 = $base_path."\\".$cust_name."_OLD";
						 $dest = $path."\\".$group_name1."\\";
						 if(is_dir($source))
						 {
						   if(is_dir($dest))
						    {	
							chdir($dest);
							@mkdir($cust_name);
							$dest = $dest."\\".$cust_name;
							
						   	$cmd= 'xcopy "'.$source.'" "'.$dest.'" /e/i';
						   	if(system($cmd))
						  	 {echo "copied from".$source." to ".$dest;
							  if(is_dir($source))
							  {
								rename($source,$cust_name1);
							  }	
						   	}	
						   	else						
						   	{echo "error to coping file";
						   	}
                                                    }
						   else
						   {echo "***dest error";
 						   }
								

 						  
                                                 }
						 else
						 {echo "&&&source error";
 						 }
						}
						//exit();
echo "<br><br>";
					}
					else
					{	
						//echo $group_name."<br>";			
						$count_not++;
					}
				}
		}

       //  echo "<br><br>";
		
	   $total_group_client;
	}					
//}
					//$base_path = 'E:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
echo $count."<br>";	
echo $count_not."<br>";
//echo $total_group_client;
		
		
?>