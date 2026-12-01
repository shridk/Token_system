<?php
include('../model/Model.php');

$form_name = $_GET['id1'];
//$token_no = $_GET['id'];

$token_no = $_SESSION['token_no'];



$client_code = $_GET['id2'];
$year = $_GET['id3'];
$sq_table_name = mysql_query("select type,task_id from tasks where task_name='$form_name'");
$row_table_name = mysql_fetch_assoc($sq_table_name);	
$type = $row_table_name['type'];
$task_id_from_task = $row_table_name['task_id'];
//if($type != '' )
if($form_name == 'RECEIPT AND PAYMENT')
{
	//if($_GET['id1']=='RECTI U/S 154 OF INCOME TAX' || $_GET['id1']=='SERVICE TAX RETURNS' || $_GET['id1']=='PROFESSION TAX REGISTRATION' || $_GET['id1']=='PROFESSION TAX ASSESSMENT' || $_GET['id1']=='PRFOESSION TAX CANCELLATION' || $_GET['id1']=='PARTNERSHIP AMMENDMENTS' || $_GET['id1']=='PARTNERSHIP DISSOLUTION' || $_GET['id1']=='ITR COMPANY') 
	{          
		$form_name = $_GET['id1'];
			 
		$client_code = $_GET['id2'];
		$year = $_GET['id3'];	
		$origin = $_GET['id4'];
		$sq_table_name = mysql_query("select table_name from tasks where task_name='$form_name'");
        $row_table_name = mysql_fetch_assoc($sq_table_name);	
        $table_name = $row_table_name['table_name'];
		
		
	
?>



<?php
    //comparing client code and year
    $sq_form_name = mysql_query("select * from $table_name where cust_code='$client_code' and year ='$year'");
	$i=1;
	if(mysql_num_rows($sq_form_name)) //code for update form
	{	
	?>
	<tr><td><table width="740" border="0"><tr><td width="1"><b>Sr No.</b></td><td width="60"><b>Form Id</b></td><td width="30"><b>Year</b></td><td width="50"><b>Update</b></td></tr></table></td></tr>
	<?php
	    $sq_link = mysql_query("select update_form_link,add_form_link from tasks where task_name='$form_name'");
		$row_link = mysql_fetch_assoc($sq_link);	
	    $link = $row_link['update_form_link'];
		$add_form_link = $row_link['add_form_link'];
		while($row = mysql_fetch_array($sq_form_name)) 
		{
?>
	<tr><td>
	
	
	
	<form name="frm_update_form" id="frm_update_form" action="../register/forms/<?php echo $link;?>" method="post">

<?php

echo "<input type='text' name='token_no' id='token_no' value='".$token_no."' size='5' style='display:none'/>";
echo "<input type='text' name='client_code' id='client_code' value='".$client_code."' size='5' style='display:none'/>";
echo "<input type='text' name='year' id='year' value='".$year."' size='5' style='display:none'/>";
echo "<input type='text' name='txt_origin' id='txt_origin' value='".$origin."' size='5' style='display:none'/>";
echo "<input type='text' name='txt_form_name' id='txt_form_name' value='".$form_name."' size='5' style='display:none'/>";


		echo '<table width="740" border="0"><tr>'.'<td width="100">'.$i.'</td>'.'<td width="262">'.'<input type="text" id="txt_id" name="txt_id" value="'.$row[0].'" />'.'</td>'.'<td >'.$row['year'].'</td>'.'<td>'.'<input type="submit" name="btn_update_form'.$i.'" id="btn_update_form'.$i.'" value ="Update Form" />'.'</td>'.'</tr></table>';
			
			$i = $i + 1;
?>

	</form></td></tr>



		
<?php
		}
		// for update form also give option for create form		
		?>
		
		<tr><td>
			<form name="frm_create_form" id="frm_create_form" action="../register/forms/<?php echo $add_form_link; ?>" method="post">
			<?php
	
		if($_GET['id1']=='ITR SALARY' || $_GET['id1']=='ITR BUSINESS' || $_GET['id1']=='ITR CO-OPERATIVE' || $_GET['id1']=='ITR COMPANY' || $_GET['id1']=='ITR TRUST' || $_GET['id1']=='ITR NOTICES' || $_GET['id1']=='ITR TAX AUDIT' || $_GET['id1']=='ITR COMPANY' || $_GET['id1']=='INCOME TAX RETURNS' || $_GET['id1']=='FORM 8' || $_GET['id1']=='DIN 1' || $_GET['id1']=='FORM 1A' || $_GET['id1']=='FORM 1B' || $_GET['id1']=='FORM 18' || $_GET['id1']=='FORM 5' || $_GET['id1']=='FORM 2' || $_GET['id1']=='DIN 4' || $_GET['id1']=='COMPANY CLOSER' || $_GET['id1']=='FORM 32')
		{
		$itr_category = $_GET['id1'];
		
		$sq_table_name = mysql_query("select table_name from tasks where task_name='$itr_category'");
		$row_table_name = mysql_fetch_assoc($sq_table_name);	
		$itr_table_name = $row_table_name['table_name'];
		//echo "***************************";
		echo '<input type="text" name="txt_origin" id="txt_origin" value="from_find_client" style="display:none"/>';
		echo '<input type="text" name="cmb_itr_category" id="cmb_itr_category" value="'.$itr_category.'" style="display:none"/>';
		//echo '<input type="text" name="txt_work_type" id="txt_work_type" value="'.$work_type.'" style="display:none"/>';

		
		}
		?>
		<table width="740" border="0">
		<tr style="display:none"><td><input type="text" name="token_no" id="token_no" value="<?php echo $token_no ?>"  />
		
		</td></tr>
		<td><center><input type="submit" name="btn_gotoform" id="btn_gotoform" value="Create Form" /></center></td>
		</table>
		</form>
		<?php
//	}//end elseif work type = Monthly
	
	?>
		</td></tr>
		
		<?php
	 }
		else //create form
		{ 
		?>
		<?php
		$sq_form_link = mysql_query("select add_form_link from tasks where task_name='$form_name'");
	    $row_form_link = mysql_fetch_assoc($sq_form_link);	
	    $form_link = $row_form_link['add_form_link'];		
		?>
		<tr><td>
		<form name="frm_create_form" id="frm_create_form" action="../register/forms/<?php echo $form_link; ?>" method="post">
		<?php
	
		if($_GET['id1']=='ITR SALARY' || $_GET['id1']=='ITR BUSINESS' || $_GET['id1']=='ITR CO-OPERATIVE' || $_GET['id1']=='ITR COMPANY' || $_GET['id1']=='ITR TRUST' || $_GET['id1']=='ITR NOTICES' || $_GET['id1']=='ITR TAX AUDIT' || $_GET['id1']=='ITR COMPANY' || $_GET['id1']=='INCOME TAX RETURNS' || $_GET['id1']=='FORM 8' || $_GET['id1']=='DIN 1' || $_GET['id1']=='FORM 1A' || $_GET['id1']=='FORM 1B' || $_GET['id1']=='FORM 18' || $_GET['id1']=='FORM 5' || $_GET['id1']=='FORM 2' || $_GET['id1']=='DIN 4' || $_GET['id1']=='COMPANY CLOSER' || $_GET['id1']=='FORM 32')
		{
		$itr_category = $_GET['id1'];
		
		$sq_table_name = mysql_query("select table_name from tasks where task_name='$itr_category'");
		$row_table_name = mysql_fetch_assoc($sq_table_name);	
		$itr_table_name = $row_table_name['table_name'];
		//echo "***************************";
		echo '<input type="text" name="txt_origin" id="txt_origin" value="from_find_client" style="display:none"/>';
		echo '<input type="text" name="cmb_itr_category" id="cmb_itr_category" value="'.$itr_category.'" style="display:none"/>';
		
		}
		?>
		<table width="740" border="0">
		<tr style="display:none"><td><input type="text" name="token_no" id="token_no" value="<?php echo $token_no ?>"  />
		
		</td></tr>
		<td><center><input type="submit" name="btn_gotoform" id="btn_gotoform" value="Create Form" /></center></td>
		</table>
		</form>
		</td></tr>

	   <?php
	   } //end of create task
  
	   
       ?>
<?php

}

}//table condition
else                                  //create task
{
?>
<table width="750">
<tr><td><center>
<?php
include("generic_existing_tasks.php"); 
generic_existing_tasks('client_info','token_no','Client Token',$token_no,$client_code,$year,$task_id_from_task);
?>
</center></td></tr></table>
<?php
}
?>
