<?php
function generic_create_task_for_roc($tablename,$primary_field,$type,$id,$cust_code,$financial_year,$task_id_from_task,$add_update)
{
if($add_update == 'Add')
	{
		$id = $_SESSION['form_code']; 
	}

?>
<form name="frm_generic_create_task" action="../../view/task_master.php" method="post" id="frm_generic_create_task" /> 
<input type="text" name="gen_tablename" id="gen_tablename" value="<?php echo $tablename; ?>" style="display:none" />
<input type="text" name="gen_primary_field" id="gen_primary_field" value="<?php echo $primary_field; ?>" style="display:none" />
<input type="text" name="gen_type" id="gen_type" value="<?php echo $type; ?>" style="display:none" />
<input type="text" name="gen_id" id="gen_id" value="<?php echo $id; ?>" style="display:none" />
<input type="text" name="gen_customer" id="gen_customer" value="<?php echo $cust_code; ?>" style="display:none" />
<input type="text" name="gen_financial_year" id="gen_financial_year" value="<?php echo $financial_year; ?>" style="display:none" />
<input type="text" name="gen_task_id_from_task" id="gen_task_id_from_task" value="<?php echo $task_id_from_task; ?>" style="display:none" />
<center><input type="submit" name="btn_generic_create_task" id="btn_generic_create_task" value="Create Task"/></center>
</form>
<?php
}
?>

