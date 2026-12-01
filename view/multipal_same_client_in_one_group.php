<?php
include('../model/Model.php'); 
/////////////////////////to up solve duplicate client in one group/////////////////////////////////////////
/*$sq_select_client = mysql_query("select cust_name,cust_code from customer_master where cust_group!=''");
$total_group_client_count = 0;
$total_cust_group_client_count = 0;
$folder_exist_count = 0;
$folder_client_exist_count = 0;
$folder_exist_not_count = 0;
$duplicate_client_count = 0;
while($res_select_client  = mysql_fetch_assoc($sq_select_client))
{
	$sq_select_group_no = mysql_query("select group_no, count(*) from cust_group where cust_no='$res_select_client[cust_code]'");
	$duplicate_client_count = mysql_num_rows($sq_select_group_no);
	while($res_select_group_no = mysql_fetch_assoc($sq_select_group_no))
	{		  
	 	$sq_group_name = mysql_query("select distinct(group_name),group_no from group_info where group_no='$res_select_group_no[group_no]' order by group_name");
		while($res_group_name = mysql_fetch_assoc($sq_group_name))
		{
			////////////////to find duplicate client in one group//////////////////////////////////////////////
			if($res_select_group_no['count(*)']>1)
			{
			// echo "<br>duplicate".$res_select_group_no['count(*)'];
			 echo "<br>group no ".$res_select_group_no['group_no']."group name".$res_group_name['group_name'].'client code'.$res_select_client['cust_code'];
			}
			else
			{
				//echo $res_select_group_no['count(*)'];
			}
			
			$group_name = $res_group_name['group_name'];			
			$client_name = $res_select_client['cust_name'];
			$base_path = 'E:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
			if(chdir($base_path))
			{
				if(is_dir($group_name))
				{
					$folder_exist_count++;
				}
				elseif(is_dir($client_name))
				{
					echo $res_group_name['group_name']." ".$res_group_name['group_no'].' client Name '.$client_name;
					$folder_client_exist_count++;
				}
				else
				{
					$folder_exist_not_count++;
					//echo "<br>".$group_name.$res_group_name['group_no'];
					//echo "<br>group no ".$res_group_name['group_name']."group name".$res_group_name['group_no'].'client code'.$res_select_client['cust_code'];
				}			
			}
		}
		$total_cust_group_client_count++;
	}
	$total_group_client_count++;
}*/
//echo "Total client in group from customer master".$total_group_client_count;
//echo "<br>Total client in cust group".$total_cust_group_client_count;
//echo "<br>folder exists count".$folder_exist_count;
//echo "<br>folder not exists count".$folder_exist_not_count;
//echo "<br>folder client folder exists count".$folder_client_exist_count;
$folder_exist_count =0;
$folder_exist_not_count=0;
$folder_exist_in_basic=0;
$folder_exist_not_in_basic=0;
$sq_group_name = mysql_query("select group_name,group_no from group_info order by group_name");
		while($res_group_name = mysql_fetch_assoc($sq_group_name))
		{			
			
			$group_name = $res_group_name['group_name'];
			$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
			if(chdir($base_path))
			{
				if(is_dir($group_name))
				{
					$folder_exist_count++;
				}
				else
				{
					$folder_exist_not_count++;
					//echo "<br>".$group_name.$res_group_name['group_no'];
				//echo "<br>".$res_group_name['group_name']."group name".$res_group_name['group_no'];					
				$res_client_name = mysql_fetch_assoc(mysql_query("select cust_name,cust_code from customer_master where cust_group='$res_group_name[group_name]'"));					
				$client_name = $res_client_name['cust_name'];
						if(is_dir($client_name))
						{
							$folder_exist_in_basic++;
							echo "<br>".$client_name;					
						}
						else
						{
							$folder_exist_not_in_basic++;
							
						}
					
				}			
			}
		}
echo "<br>Group folder exists count :".$folder_exist_count;
echo "<br>Group folder not exists count :".$folder_exist_not_count;

echo "<br>client document folder exist :".$folder_exist_in_basic;

echo "<br>client document folder not exist :".$folder_exist_not_in_basic;

?>