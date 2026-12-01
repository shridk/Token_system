<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>directory_structure</title>
</head>
<body>
<?php

$base_path_for_ori = '../../AadiSoftNew/Attachments_01Jan2015';
$base_path_for_old = '../../AadiSoft/Attachments_01Jan2015';
if (chdir($base_path_for_old))
{
		//echo getcwd();
		$sq_group_info = mysql_query("select * from group_info");	//get all group names
		while ($res_group_info = mysql_fetch_assoc($sq_group_info))
		{
			//@mkdir($res_group_info['group_name']);		//make directory as per group name use of '@' supresses warnings mkdir will not make new dir if already exhist
			chdir($res_group_info['group_name']);		//go in the created directory
			//echo getcwd()."<br>";	
			$sq_customer_master = mysql_query("SELECT * FROM cust_group, customer_master WHERE cust_group.cust_no = customer_master.cust_code and cust_group.group_no='$res_group_info[group_no]'");
			while ($res_customer_master = mysql_fetch_assoc($sq_customer_master))
			{		
				//@mkdir($res_customer_master['cust_name']);				//in group name directory make directory of clients of that group
				if(chdir($res_customer_master['cust_name']))				//goto that client name directory
				{
					//@mkdir('BASIC');
					if(chdir('BASIC'))
					{
						//echo getcwd()."<br>";
						//$src = $base_path_for_old.'/'.$res_group_info['group_name'].'/'.$res_customer_master['cust_name'].'/BASIC/';
						$src = '/opt/lampp/htdocs/xampp/AadiSoft/Attachments_01Jan2015/'.$res_group_info['group_name'].'/'.$res_customer_master['cust_name'].'/BASIC/';
						$dst = '/opt/lampp/htdocs/xampp/AadiSoftNew/Attachments_01Jan2015/'.$res_group_info['group_name'].'/'.$res_customer_master['cust_name'].'/BASIC/';
						
			recurse_copy($src,$dst);
echo "\n Basic Folder files copied from ".$src." to ".$dst;

										 
						chdir('..');
					}
					//echo getcwd()."<br>";		
					chdir('..');											//goto parent directory
				}				
			}
			chdir('..');								//goto parent directory
		}
		//directory for customers not in any group group directory NOT IN ANY GROUP	
								//goto parent directory	


} 	

		
	function recurse_copy($src,$dst) { 
    $dir = opendir($src); 
   // @mkdir($dst); 
    while(false !== ( $file = readdir($dir)) ) { 
        if (( $file != '.' ) && ( $file != '..' )) { 
            if ( is_dir($src . '/' . $file) ) { 
                recurse_copy($src . '/' . $file,$dst . '/' . $file); 
            } 
            else { 
                copy($src . '/' . $file,$dst . '/' . $file); 
            } 
        } 
    } 
    closedir($dir); 
	}
?>
</body>
</html>
