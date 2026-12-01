<?php

function get_generic_status_counts($table_name,$selected_date,$id_array)
{	

//echo "table name".$table_name;
//echo "date".$selected_date;
//print_r($id_array);
	
	
	$str = "";
	$array_for_count_return = array();
	$array_for_id = array();
	for($i=0;$i<sizeof($id_array);$i++)
	{
	  if($str == "")
	  {
	     $str = $str."'".$id_array[$i]."'";
	  }
	  else
	  {
	  $str = $str.",'".$id_array[$i]."'";
	  }
	  
	}
	
	if($str == "")
	{
		$str = "'0'";
	}
	
	//echo sizeof($id_array);
	
	$count_for_generic_status_hod_sq= mysql_query("select id from generic_approvals where tablename='$table_name' and date='$selected_date' and accepted_rejected='Accepted' and role='Department head' and id in(".$str.")");
		
	while($count_for_generic_status_hod_res = mysql_fetch_assoc($count_for_generic_status_hod_sq))
	{
	//echo "test".$count_for_generic_status_hod_res['id'];
		array_push($array_for_id ,$count_for_generic_status_hod_res['id']);
		
	}
	
	array_push($array_for_count_return, $array_for_id);
	
	///////////////for manager///////////////////////
	$array_for_id = array();
	
	$count_for_generic_status_manager_sq= mysql_query("select id from generic_approvals where tablename='$table_name' and date='$selected_date' and accepted_rejected='Accepted' and role='Manager' and id in(".$str.")");
	
	while($count_for_generic_status_manager_res = mysql_fetch_assoc($count_for_generic_status_manager_sq))
	{//echo "test".$count_for_generic_status_manager_res['id'];
		array_push($array_for_id ,$count_for_generic_status_manager_res['id']);
		
	}
	
	array_push($array_for_count_return, $array_for_id);
    
	
	//////////////////////for general manager////////////////////
	$array_for_id = array();
    $count_for_generic_status_gm_sq = mysql_query("select id from generic_approvals where tablename='$table_name' and date='$selected_date' and accepted_rejected='Accepted' and role='General Manager' and id in(".$str.")");
	
	while($count_for_generic_status_gm_res = mysql_fetch_assoc($count_for_generic_status_gm_sq))
	{//echo "test".$count_for_generic_status_gm_res['id'];
		array_push($array_for_id,$count_for_generic_status_gm_res['id']);
		
	}
	
	array_push($array_for_count_return, $array_for_id);
	/////////////////////////////for admin////////////////////
	$array_for_id = array();
	$count_for_generic_status_admin_sq= mysql_query("select id from generic_approvals where tablename='$table_name' and date='$selected_date' and accepted_rejected='Accepted' and role='Admin' and id in(".$str.")");
	while($count_for_generic_status_admin_res = mysql_fetch_assoc($count_for_generic_status_admin_sq))
	{//echo "test".$count_for_generic_status_admin_res['id'];
		array_push($array_for_id,$count_for_generic_status_admin_res['id']);
		
	}
	array_push($array_for_count_return, $array_for_id);
	
	return($array_for_count_return);
	
}


?>
