<?php
if(!isset($_SESSION))
{
session_start();
}
function complete_forms($tablename, $primary_field, $code, $add_update)
{
	if($add_update == 'Add')
	{
		$code = $_SESSION['form_code'];
	}
?>
<form name="frm_complete_fomrs" id="frm_complete_fomrs">
<input type="text" name="table_name" id="table_name" value="<?php echo $tablename; ?>" style="display:none" />
<input type="text" name="primary_field" id="primary_field" value="<?php echo $primary_field; ?>" style="display:none" />
<input type="text" name="form_code" id="form_code" value="<?php echo $code; ?>" style="display:none" />
<center><input type="button" name="btn_complete_forms" id="btn_complete_forms" value="Complete Form" onClick="complete_forms()"/></center>
</form>
<?php
}
?>
