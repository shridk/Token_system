<?php

include('../model/Model.php');

$input_type=$_GET['id1'];
$inpute_id=$_GET['id2'];
$client_code=$_GET['id3'];
$assigned_to=$_GET['id4'];


$queary = "select task_id,cust_code,task_id_from_tasks from task_master where";

if($input_type!='select')
{ $queary=$queary." input_type ='".$input_type."'";}
else
{ $queary=$queary." 1 ";}



if($inpute_id!='select')
{  $queary=$queary." and input_type_id='".$inpute_id."'";}
else
{ $queary=$queary." and 1 ";}



if($client_code!='select')
{ $queary=$queary." and cust_code='".$client_code."'";}
else
{ $queary=$queary." and 1 ";}


if($assigned_to!='select')
{ $queary=$queary." and assigned_to='".$assigned_to."'";}
else
{ $queary=$queary." and 1 ";}

//echo "Q ".$queary;
$sq = mysql_query("$queary and task_status='Created' and (created_by='$_SESSION[emp_number]' or assigned_to='$_SESSION[emp_number]')");


echo "<tr><td width = '178'><label><b>Task Id</b></label></td><td><select name='cmb_task_id' id='cmb_task_id' style='width:250px'>";
while($row_task_name = mysql_fetch_assoc($sq)) 
{
$result_client_name = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code = '$row_task_name[cust_code]'"));
$result_task_name = mysql_fetch_assoc(mysql_query("select task_name from tasks where task_id = '$row_task_name[task_id_from_tasks]'"));

echo "<option value='$row_task_name[task_id]'>$row_task_name[task_id]-".$result_task_name['task_name']."-".$result_client_name['cust_name']."</option>";
}
echo "</select></td></tr>";

?>
