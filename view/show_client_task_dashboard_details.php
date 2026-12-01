<?php
include('../model/Model.php');

$cust_code=$_GET['id'];


$query = "select task_id,work_type from cust_tasks where";

if($cust_code == 'all')
{
  $query = $query." 1";
}
else
{
  $query = $query." cust_code='$cust_code'";
}


$sq_task = mysql_query("$query");

$i=1;
while($r_task = mysql_fetch_assoc($sq_task))
{
$task_name="select task_name from tasks where task_id='$r_task[task_id]'";
$sq_task_name = mysql_query("$task_name");
while($r_task_name = mysql_fetch_assoc($sq_task_name))
{
?>	
<tr><td width="35"><?php echo $i ?></td> <td width="550"><?php echo $r_task_name['task_name']; ?></td><td><?php echo $r_task['work_type']; ?></td> </tr>
<?php
$i=$i+1;
 }
 }
?>

