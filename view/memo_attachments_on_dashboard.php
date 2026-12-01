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
<?php
function memo_update_upload_file($code, $page_link, $post_array, $field_for_update_name, $value_for_update)
{

?>
	<tr><td colspan="3"><center><h3>Attachments</h3></center></td></tr>
    
	
<?php
    $keys_of_post = array_keys($post_array);
	$values_of_post = array_values($post_array);
	for ($i=0;$i<sizeof($keys_of_post);$i++)
	{
		echo '<input type="text" name="'.$keys_of_post[$i].'" id="'.$keys_of_post[$i].'" value ="'.$values_of_post[$i].'" style="display:none"/>';
	}
	echo '<input type="text" name="txt_page_link" id="txt_page_link" value ="'.$page_link.'" style="display:none"/>';
//generate total path

{		
		$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\INTERNAL WORK\MEMO';
//$base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/INTERNAL WORK/MEMO';
		if (chdir($base_path))
		{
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
echo '<input type="text" name="txt_filename" id="txt_filename" style="display:none" />';
$incre = 1;
///////////////////////code to show exhisting files//////////////////////////
if ($handle = opendir('.'))
{
	echo '<tr><th colspan="3">List Of Existing Files</th></tr>';
    while (false !== ($entry = readdir($handle)))
	{
        if ($entry != "." && $entry != "..")
		{
			echo '<form action="../controller/generic_download_file.php" method="post">';
			echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$total_path.'" style="display:none"/>';
            echo '<tr><td>'.$entry;
			echo '<input type="text" name="txt_filename'.$incre.'" id="txt_filename'.$incre.'" value ="'.$entry.'" style="display:none" />';
			echo '</td><td>';						
			echo '<input type="submit" value="Download" id="'.$incre.'"  onclick="downloadfile(this.id);">';
			echo '</td>';
			echo '</form>';	
			//echo "Here";
			
			////////////////////////////Code for remove attachment ///////////////////q/////
			if($_SESSION['user_role'] == 'Admin')
			{
			//echo '<form action="../controller/generic_delete_file_for_employee.php" method="post" onsubmit="return delete_file();" name="frm_remove">';
			echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$total_path.'" style="display:none"/>';
            echo '<input type="text" name="txt_page_link" id="txt_page_link" value ="'.$page_link.'" style="display:none"/>';
            
			for ($i=0;$i<sizeof($keys_of_post);$i++)
			{
				echo '<input type="text" name="'.$keys_of_post[$i].'" id="'.$keys_of_post[$i].'" value ="'.$values_of_post[$i].'" style="display:none"/>';
			}
			echo '<input type="text" name="txt_page_link" id="txt_page_link" value ="'.$page_link.'" style="display:none"/>';
			echo '<input type="text" name="txt_filename'.$incre.'" id="txt_filename'.$incre.'" value ="'.$entry.'" style="display:none"/>';
			echo '</td><td>';						
			echo '<input type="submit" value="Remove" id="'.$incre.'" onclick="removefile(this.id);">';
			echo '</td></tr>';
			//echo '</form>';	
			
			$incre = $incre + 1;
			}				
        }		
    }
    closedir($handle);
	//echo '</table></center>';
}

}
?>
</body>
</html>
