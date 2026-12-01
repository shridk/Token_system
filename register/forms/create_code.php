<?php
include('../model/Model.php');

    $table_name = $_GET['id']; 
	$count = 0;
	$sql=mysql_query("SELECT itr_no from $table_name");
	while($row = mysql_fetch_assoc($sql))
	{
	$count = $count + 1;
	}
	$var = $count + 1;
	$code = 'ITR'.$var;
	//$date =date('Y/m/d');
    echo '<b>ITR No.</b><input type="text" name="txt_itr_no" id="txt_itr_no" size="5" value ="'.$code.'"/>';
    //echo '<b>Table.</b><input type="text" name="txt_client_code" id="txt_client_code" size="5" value ="'.$table_name.'"/>';

?>

