<?php include("../model/Model.php"); 

//this file delete client from group and update the cust_group='' in customer_master table also delete the folder from group and shift into not in any group//////////////

$grp_no=$_GET['id'];
$cust_no=$_GET['id1'];


//echo "test".$grp_no;

$res_customer = mysql_fetch_assoc(mysql_query("select cust_code,cust_name from customer_master where cust_code='$cust_no'"));
$folder_customer_name = $res_customer['cust_name'];
$sq_cust_group = mysql_query("select group_no from cust_group where cust_no='$res_customer[cust_code]'");
if (mysql_num_rows($sq_cust_group)>0)//////////////////
{
		$res_cust_group=mysql_fetch_assoc($sq_cust_group);
		$res_group = mysql_fetch_assoc(mysql_query("select * from group_info where group_no='$res_cust_group[group_no]'"));
		$folder_group_name = $res_group['group_name'];
}
else
{
		$folder_group_name = 'NOT IN ANY GROUP';
}

		$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
		if (chdir($base_path))
		{
			if(is_dir($folder_group_name))///////////////////////check for group folder exist or not
			{
				//echo "group folder exist";
				chdir($folder_group_name);
				if(is_dir($folder_customer_name))/////////////////////otherwise this delete all group structue
				{
					chdir($folder_customer_name);
				}
				else
				{
				    echo "group client folder problem";
					exit();
				}
			}
			else
			{
				if(is_dir($folder_customer_name))
				{
					chdir($folder_customer_name);
				}
				else
				{
					echo $folder_customer_name." client Folder Problem";
					exit();
				}
			}
			$path =getcwd();//."\\";			
			//echo "get path".$path;
		}
		else
		{ 	
			//echo "wrong paths ";
			exit();
		
		}
		
$source = $path;

//echo "customer name".$folder_customer_name;

$dest = "D:\AadiSoftFileStore\\".$_SESSION['attachment_folder_name']."\\NOT IN ANY GROUP\\".$folder_customer_name;

if(chdir("D:\AadiSoftFileStore\\".$_SESSION['attachment_folder_name']."\\NOT IN ANY GROUP"))
{
	@mkdir($folder_customer_name);
	$cmd= 'xcopy "'.$source.'" "'.$dest.'" /e/i';
}
else
{
	exit();
}

//echo $cmd;  /e  Copy folders and subfolders, including Empty folders. /i If in doubt always assume the destination is a folder

//echo $cmd;

if(system($cmd))
{
	mysql_query("delete from cust_group where group_no='$grp_no' and cust_no='$cust_no'");
	mysql_query("update customer_master set cust_group='' where cust_code='$cust_no'");
	
	//remove original directory
	
	if($source!='') ////////////////validaion 2
		$cmd= 'rmdir "'.$source.'" /S/Q';
		
	@system($cmd);
	echo "Client deleted successfully please refresh page";
	//@system($cmd);
}
else
{
	//echo "Folder Not copy";
	exit();
}

?>

<?php
//remove original directory function
function rmdir_recursive($dir) 
{
    foreach(scandir($dir) as $file) 
	{
	//   echo "file name".$file;
	   
       if ('.' === $file || '..' === $file) continue;
       if (is_dir("$dir/$file")) rmdir_recursive("$dir/$file");
       else unlink("$dir/$file");
	 
    }
    rmdir($dir);
}

?>