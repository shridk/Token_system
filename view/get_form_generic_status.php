<?php

//get_form_generic_status($table_name,$res_forms_table_d2[0],$selected_date);
function get_form_generic_status($table_name,$form_id)
{		
	//echo "form id".$form_id;
	$count_for_form_generic_status= mysql_fetch_assoc(mysql_query("select count(id) from generic_remarks where tablename='$table_name' and id='$form_id'"));
	$count = $count_for_form_generic_status['count(id)'];
	//echo "count".$count;
	return($count);

}
?>
