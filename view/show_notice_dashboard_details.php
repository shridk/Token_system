<?php
include('../model/Model.php');
$id = $_GET['id'];


function dateconvert_for_notice($regis_date) 
{
if($regis_date=='')
{
return $regis_date;
}
else
{
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
return $regis_date;
}
}	


echo "<table>";
		$sq5 = mysql_query("select * from notice_master where notice_id='$id'");
		$row=mysql_fetch_assoc($sq5);
		
		$sq_created_by = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
		$row_created_by=mysql_fetch_assoc($sq_created_by);
		
		$sq_approved_by = mysql_query("select emp_name from emp where emp_no='$row[approved_by]'");
		$row_approved_by=mysql_fetch_assoc($sq_approved_by);
		
		$sq_authorized_by = mysql_query("select emp_name from emp where emp_no='$row[authorized_by]'");
		$row_authorized_by=mysql_fetch_assoc($sq_authorized_by);
		
		echo  "<tr><th colspan='2'><strong> Notice Details </strong></th><tr>";
		echo "<tr><td width='30%'><strong>Notice ID</strong></td><td>".$row['notice_id']."</td></tr>";
		echo ($row['subject']!='') ? "<tr><td width='30%'><strong>Subject</strong></td><td>".$row['subject']."</td></tr>": "" ;
		echo ($row['start_date']!='0000-00-00') ? "<tr><td><strong>Date</strong></td><td>".dateconvert_for_notice($row['start_date'])."</td></tr>": "" ;
		echo ($row['contents']!='') ? "<tr><td><strong>Contents</strong></td><td><textarea cols='100' rows='10'>".$row['contents']."</textarea></td></tr>": "" ;

		
		if ($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager')
		{
				echo ($row['start_date']!='0000-00-00') ? "<tr><td><strong>Start Date</strong></td><td>".dateconvert_for_notice($row['start_date'])."</td></tr>": "" ;
				echo ($row['end_date']!='0000-00-00') ? "<tr><td><strong>End Date</strong></td><td>".dateconvert_for_notice($row['end_date'])."</td></tr>": "" ;
				echo ($row['status']!='') ? "<tr><td><strong>Status</strong></td><td>".$row['status']."</td></tr>": "" ;
				
				echo ($row['created_by']!='') ? "<tr><td><strong>Created By</strong></td><td>".$row_created_by['emp_name']."</td></tr>": "" ;
				echo ($row['created_date']!='0000-00-00') ? "<tr><td><strong>Created Date</strong></td><td>".dateconvert_for_notice($row['created_date'])."</td></tr>": "" ;
				echo ($row['created_remarks']!='') ? "<tr><td><strong>Created Remark</strong></td><td>".$row['created_remarks']."</td></tr>": "" ;
				
				echo ($row['approved_by']!='') ? "<tr><td><strong>Approved By</strong></td><td>".$row_approved_by['emp_name']."</td></tr>": "" ;
				echo ($row['approved_date']!='0000-00-00') ? "<tr><td><strong>Approved Date</strong></td><td>".dateconvert_for_notice($row['approved_date'])."</td></tr>": "" ;
				echo ($row['approved_remarks']!='') ? "<tr><td><strong>Approved Remark</strong></td><td>".$row['approved_remarks']."</td></tr>": "" ;
				
				echo ($row['authorized_by']!='') ? "<tr><td><strong>Authorized By</strong></td><td>".$row_authorized_by['emp_name']."</td></tr>": "" ;
				echo ($row['authorized_date']!='0000-00-00') ? "<tr><td><strong>Authorized Date</strong></td><td>".dateconvert_for_notice($row['authorized_date'])."</td></tr>": "" ;
				echo ($row['authorized_remarks']!='') ? "<tr><td><strong>Authorized Remark</strong></td><td>".$row['authorized_remarks']."</td></tr>": "" ;
				echo ($row['view_status']!='') ? "<tr><td><strong>View Status</strong></td><td>".$row['view_status']."</td></tr>": "<tr><td><strong>View Status</strong></td><td>Not Enabled</td></tr>" ;
		}
?>

<tr><td colspan="2">
<?php
?>
<center>
<?php 
	$chk_if_seen_count = mysql_num_rows(mysql_query("select * from seen_notice where notice_id='$id' and emp_no='$_SESSION[emp_number]'"));
	$seen_date = mysql_fetch_assoc(mysql_query("select * from seen_notice where notice_id='$id' and emp_no='$_SESSION[emp_number]'"));

?>

<input type="text" name="txt_emp_no" id="txt_emp_no" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none" />
<input type="text" name="txt_notice_id" id="txt_notice_id" value="<?php echo $id; ?>" style="display:none" />
<input type="button" name="btn_seen_notice" id="btn_seen_notice" onclick="seen_notice()" value="Seen" <?php if($chk_if_seen_count>0){?> style="display:none"<?php } ?>/>

<tr><td><strong>Seen On</strong></td><td><strong><?php echo dateconvert_for_notice($seen_date['seen_date']); ?></strong></td></tr>

</center>
</td>
<tr><td colspan="2"><center><div id="error"></div></center></td></tr>
</table>


<!----------------------------------------------------------------FIle DOWNLOAD CODE-------------------------------------->
<table><tr><td colspan="2"><center><h3>Attachments</h3></center></td></tr></table>
<?php
//generate total path
$code=$id;
{		
		$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\INTERNAL WORK\NOTICE BOARD';
        //$base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/INTERNAL WORK/NOTICE BOARD/';
		if (chdir($base_path))
		{
			@mkdir($code);
			chdir($code);	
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
	echo '<center><table border="1" width="750"><tr><th>List Of Existing Files</th><th>Press to Download</th></tr>';
    while (false !== ($entry = readdir($handle)))
	{
        if ($entry != "." && $entry != "..")
		{
			echo '<tr><td colspan="2">';
			echo '<form action="../controller/generic_download_file.php" method="post"><table width="750"><tr><td width="400">';
			echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$total_path.'" style="display:none"/>';
            echo ''.$entry;
			echo '<input type="text" name="txt_filename" id="txt_filename" value ="'.$entry.'" style="display:none"/>';
			echo '</td><td>';						
			echo '<input type="submit" value="Download">';
			echo '</td></tr></table>';
			echo '</form>';				
			echo '</td></tr>';	

        }		
    }
    closedir($handle);
	echo '</table></center>';
}
?>
