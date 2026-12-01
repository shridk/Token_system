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
function generic_file_upload($client_code,$financial_year,$form_name,$page_link,$post_array,$field_for_update_name,$value_for_update, $add_update)
{








$itr_table_name = '';

	if(($form_name=='ITR SALARY' || $form_name=='ITR BUSINESS' || $form_name=='ITR CO-OPERATIVE' || $form_name=='ITR COMPANY' || $form_name=='ITR TRUST' || $form_name=='ITR TAX AUDIT') && $add_update == 'Add')
	{
		$itr_table_name =  $post_array['id1'];
	}


/*if($add_update == 'Add')
{

	$value_for_update = $_SESSION['form_code'];
}*/

	if($add_update == 'Add')
	{
		
		$value_for_update = $_SESSION['form_code'];
		$form_name = $_SESSION['form_code']."_".$form_name;
	}
	else
	{
		//echo $value_for_update;
		$form_name = $value_for_update."_".$form_name;
	}

?> 
	<center><h3>Attachments</h3></center>
	<form action="../controller/generic_upload_file.php" method="post" enctype="multipart/form-data">
	<input type="text" name="client_code" id="client_code" value ="<?php  echo $client_code ;?>" style="display:none"/>
	<input type="text" name="financial_year" id="financial_year" value ="<?php  echo $financial_year ;?>" style="display:none"/>
	<input type="text" name="<?php echo $field_for_update_name; ?>" id="<?php echo $field_for_update_name; ?>" value ="<?php  echo $value_for_update ;?>" style="display:none"/>	
	<input type="text" name="form_name" id="form_name" value ="<?php  echo $form_name ;?>" style="display:none"/>
    
    <input type="text" name="txt_origin" id="txt_origin" value ="direct_update_forms" style="display:none"/>
	<input type="text" name="cmb_itr_category" id="cmb_itr_category" value ="<?php  echo $itr_table_name ;?>" style="display:none"/>
    
<?php

//to mantain information in post array throughout the process of file upload and return back to form
//print_r($_POST);
//to send data to the new upload page
	$keys_of_post = array_keys($post_array);
	$values_of_post = array_values($post_array);
	for ($i=0;$i<sizeof($keys_of_post);$i++)
	{
		echo '<input type="text" name="'.$keys_of_post[$i].'" id="'.$keys_of_post[$i].'" value ="'.$values_of_post[$i].'" style="display:none"/>';
	}
	echo '<input type="text" name="txt_page_link" id="txt_page_link" value ="'.$page_link.'" style="display:none"/>';

?>
	<table width="750"><tr><td><label for="file">Filename:</label><input type="file" name="file[]" id="file[]" multiple></td><td><input type="submit" name="submit" value="Upload"></td></tr></table>
	</form>
<?php

//generate total path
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
		$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
//$base_path = '../../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/';
		if (chdir($base_path))
		{
			chdir($folder_group_name);
			@mkdir($folder_customer_name);
			chdir($folder_customer_name);
			@mkdir($financial_year);
			chdir($financial_year);	
			@mkdir($form_name);
			chdir($form_name);	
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

///////////////////////code to show exhisting files//////////////////////////
if ($handle = opendir('.'))
{
	echo '<center><table border="1" width="750"><tr><th>List of Existing Files</th><th>Press to Download</th><th>Remove</th></tr>';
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
			////////////////////////////Code for remove attachment ////////////////////////
			echo '<form action="../controller/generic_delete_file.php" method="post" onsubmit="return delete_file();>';
			for ($i=0;$i<sizeof($keys_of_post);$i++)
	{
		echo '<input type="text" name="'.$keys_of_post[$i].'" id="'.$keys_of_post[$i].'" value ="'.$values_of_post[$i].'" style="display:none"/>';
	}
			echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$total_path.'" style="display:none"/>';
            echo '<input type="text" name="txt_page_link" id="txt_page_link" value ="'.$page_link.'" style="display:none"/>';
            echo  '<input type="text" name="client_code" id="client_code" value="'.$client_code.'" style="display:none" >';
            echo  '<input type="text" name="financial_year" id="financial_year" value="'.$financial_year.'" style="display:none" >';
            echo  '<input type="text" name="form_name" id="form_name" value="'.$form_name.'" style="display:none" >';

            echo  '<input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none" >';
			
			echo  '<input type="text" name="cmb_itr_category" id="cmb_itr_category" value="direct_update_forms" style="display:none" >';


			echo '<input type="text" name="'.$field_for_update_name.'" id="'.$field_for_update_name.'" value ="'.$value_for_update.'" style="display:none" />';	

			echo '<input type="text" name="txt_filename" id="txt_filename" value ="'.$entry.'" style="display:none"/>';
			echo '</td><td>';
			if($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager' || $_SESSION['user_role']=='Admin')
			{	
				echo '<input type="submit" value="Remove">';
			}
			echo '</td></tr>';
			echo '</form>';				
        }		
    }
    closedir($handle);
	echo '</table></center>';
}

}
?>
</body>
</html>
