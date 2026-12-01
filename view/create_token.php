
<?php
function create_token($table_name,$key_courier_code,$type_client_token,$courier_code)
{	

?>
<form name="frm_create_token" action="createclient.php" method="post" id="frm_create_token" />
<input type="text" name="txt_table_name" id="txt_table_name" value="<?php echo $table_name; ?>" style="display:none"  />
<input type="text" name="txt_key_courier_code" id="txt_key_courier_code" value="<?php echo $key_courier_code; ?>" style="display:none"/>
<input type="text" name="txt_type_client_token" id="txt_type_client_token" value="<?php echo $type_client_token; ?>" style="display:none" />
<input type="text" name="txt_courier_code" id="txt_courier_code" value="<?php echo $courier_code; ?>" style="display:none"/>
<center><input type="submit" name="btn_create_token" id="btn_create_token" value="Create Token"/></center>
</form>
<?php
}
?>

