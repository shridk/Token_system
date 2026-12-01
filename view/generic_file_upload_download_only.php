<html>
<body>
<!--<form action="../controller/upload_file.php" method="post" enctype="multipart/form-data"> -->
<?php
function generic_file_upload_download_only($client_code,$financial_year,$form_name,$page_link,$post_array,$field_for_update_name,$value_for_update)
{

?>
	<center><h3>Attachments</h3></center>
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
        //  $base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/';
		if (chdir($base_path))
		{
                        //echo "Here".$form_name;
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
	echo '<center><table border="1" width="750"><tr><th>List Of Existing Files</th><th>Press to Download</tr>';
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
