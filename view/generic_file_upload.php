<html>
<head>
<script type="text/javascript">
function delete_file()

{
var file_path =document.getElementById("txt_filepath").value;
var file_name =document.getElementById("txt_filename").value;
//alert(file_name);
var cnfrm = confirm("Do you want to Remove File//"+file_path+file_name+"");
			   if (cnfrm==false)
			   {	return false;
			   }
}
</script>
</head>
<body>
<!--<form action="../controller/upload_file.php" method="post" enctype="multipart/form-data"> -->
<?php
function generic_file_upload($client_code, $financial_year, $form_name, $page_link, $post_array, $field_for_update_name, $value_for_update, $next_path, $module)
{
$code =  $value_for_update;
?>
	<center><h3>Attachments</h3></center>
	<form action="../controller/generic_upload_file.php" method="post" enctype="multipart/form-data">
	<input type="text" name="client_code" id="client_code" value ="<?php  echo $client_code ;?>" style="display:none"/>
	<input type="text" name="financial_year" id="financial_year" value ="<?php  echo $financial_year ;?>" style="display:none"/>
	<input type="text" name="<?php echo $field_for_update_name; ?>" id="<?php echo $field_for_update_name; ?>" value ="<?php  echo $value_for_update ;?>" style="display:none"/>	
	<input type="text" name="form_name" id="form_name" value ="<?php  echo $form_name ;?>" style="display:none"/>
    
    <input type="text"  name="code" id="code" value ="<?php  echo $value_for_update ;?>" style="display:none"/>
    <input type="text"  name="next_path" id="next_path" value ="<?php  echo $next_path ;?>" style="display:none"/>
    <input type="text"  name="module" id="module" value ="<?php  echo $module ;?>" style="display:none"/>
<?php

//to mantain information in post array throughout the process of file upload and return back to form
//print_r($_POST);
//to send data to the new upload page
	$keys_of_post = array_keys($post_array);
	$values_of_post = array_values($post_array);
	for ($i=0;$i<sizeof($keys_of_post);$i++)
	{  
	   // echo $values_of_post[$i];
		echo '<input type="text" name="'.$keys_of_post[$i].'" id="'.$keys_of_post[$i].'" value ="'.$values_of_post[$i].'" style="display:none"/>';
	}
	echo '<input type="text" name="txt_page_link" id="txt_page_link" value ="'.$page_link.'" style="display:none"/>';

?>
	<table width="750"><tr><td><label for="file">Filename:</label><input type="file" name="file[]" id="file[]" multiple></td><td><input type="submit" name="submit" value="Upload"></td></tr></table>
	</form>
<?php
//$base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].$next_path;
$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].$next_path;

//generate total path
if($module == 'TASK')
{
			$res_customer = mysql_fetch_assoc(mysql_query("select cust_code,cust_name from customer_master where cust_code='$client_code'"));
			$folder_customer_name = $res_customer['cust_name'];
			$sq_cust_group = mysql_query("select group_no from cust_group where cust_no='$res_customer[cust_code]'");
			if (mysql_num_rows($sq_cust_group)>0)
			{
					$res_cust_group=mysql_fetch_assoc($sq_cust_group);
					$res_group = mysql_fetch_assoc(mysql_query("select * from group_info where group_no='$res_cust_group[group_no]'"));
					$folder_group_name = $res_group['group_name'];
			}
			else
			{
					$folder_group_name = 'NOT IN ANY GROUP';
			}
			
			if ($folder_customer_name=='' || $financial_year=='' || $form_name=='')
			{
				echo "ERROR !!!";
				exit(0);
			}
			else
			{		
					//$base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].$next_path;
					if (chdir($base_path))
					{
						chdir($folder_group_name);
						@mkdir($folder_customer_name);
						chdir($folder_customer_name);
						@mkdir($financial_year);
						chdir($financial_year);	
						//@mkdir($form_name);
						//chdir($form_name);	
						//$path =getcwd();//."\\";
						
						if(is_dir($form_name))
							{	
							   
							  chdir($form_name);
							  $path =getcwd();//."\\";
							}
							else
							{
							   echo '<table border="1" width="750"><tr><td><b><center>'."No Attachments Exists".'</center></b></td></tr></table>';
							   return;
							}
			
					}
					else
					{ 	}
					
					$total_path = $path."\\";
					
					//code to replace \ with /
					for ($counter=0;$counter<strlen($total_path);$counter++)
					{
							if($total_path[$counter]=='\\')
							{	$total_path[$counter]='/';	}
							else
							{}				
					}
			}
}
else if($module == 'CLIENT')
{
             //  echo "Clieree".$client_code;
			   $res_customer = mysql_fetch_assoc(mysql_query("select cust_code,cust_name from customer_master where cust_code='$client_code'"));
			$folder_customer_name = $res_customer['cust_name'];
			$sq_cust_group = mysql_query("select group_no from cust_group where cust_no='$res_customer[cust_code]'");
			if (mysql_num_rows($sq_cust_group)>0)
			{
					$res_cust_group=mysql_fetch_assoc($sq_cust_group);
					$res_group = mysql_fetch_assoc(mysql_query("select * from group_info where group_no='$res_cust_group[group_no]'"));
					$folder_group_name = $res_group['group_name'];
			}
			else
			{
					$folder_group_name = 'NOT IN ANY GROUP';
			}
			
			if ($folder_customer_name=='')
			{
				echo "ERROR !!!";
				exit(0);
			}
			else
			{		
	//	$base_path = 'E:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
			//$base_path = 'C:\AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/';
			
					if (chdir($base_path))
					{
						chdir($folder_group_name);
						@mkdir($folder_customer_name);
						chdir($folder_customer_name);
						@mkdir('BASIC');
						chdir('BASIC');	
						$path =getcwd();//."\\";
			
					}
					else
					{ 	}
					
					$total_path = $path."\\";
					
					//code to replace \ with /
					for ($counter=0;$counter<strlen($total_path);$counter++)
					{
							if($total_path[$counter]=='\\')
							{	$total_path[$counter]='/';	}
							else
							{}				
					}
			}

}
else
{
			//$base_path = 'C:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].$next_path;
			//echo $base_path;
			if (chdir($base_path))
			{
				//@mkdir($code);
				//chdir($code);	
				//$path =getcwd();//."\\";
				if(is_dir($code))
				{	
				   
				  chdir($code);
				  $path =getcwd();//."\\";
				}
				else
				{
				   echo '<table border="1" width="750"><tr><td><b><center>'."No Attachments Exists".'</center></b></td></tr></table>';
				   return;
				}
	
			}
			else
			{ 	}
			
			$total_path = $path."\\";
			
			//code to replace \ with /
			for ($counter=0;$counter<strlen($total_path);$counter++)
			{
					if($total_path[$counter]=='\\')
					{	$total_path[$counter]='/';	}
					else
					{}				
			}

}
///////////////////////code to show exhisting files//////////////////////////
if ($handle = opendir('.'))
{
	echo '<center><table border="1" width="750"><tr><th colspan="3">List Of Existing Files</th></tr>';
    while (false !== ($entry = readdir($handle)))
	{
        if ($entry != "." && $entry != "..")
		{
			echo '<form action="../controller/generic_download_file.php" method="post">';
			echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$total_path.'" style="display:none"/>';
            echo '<tr><td>'.$entry;
			echo '<input type="text" name="txt_filename" id="txt_filename" value ="'.$entry.'" style="display:none"/>';
			echo '</td><td>';						
			echo '<input type="submit" value="Download">';
			echo '</td>';
			echo '</form>';		
			
			/////////////////////////////////Code For Remove File/////////////////
			if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Manager')
			{
			echo '<form action="../controller/generic_delete_file_for_task.php" method="post" onsubmit="return delete_file();">';
			echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$total_path.'" style="display:none"/>';
            
			echo '<input type="text" name="txt_filename" id="txt_filename" value ="'.$entry.'" style="display:none"/>';
			echo '<input type="text" name="txt_page_link" id="txt_page_link" value ="'.$page_link.'" style="display:none"/>';
			echo '<input type="text" name="txt_fild_for_update" id="txt_fild_for_update" value ="'.$value_for_update.'" style="display:none" />';
			echo '<input type="text" name="txt_field_for_update" id="txt_field_for_update" value ="'.$field_for_update_name.'" style="display:none" />';
			
			echo '</td><td>';						
			echo '<input type="submit" value="Remove">';
			echo '</td></tr>';
			echo '</form>';	
			}
			//////////////////////////////////////////////////////////////////////
					
        }		
    }
    closedir($handle);
	echo '</table></center>';
}

}
?>
</body>
</html>
