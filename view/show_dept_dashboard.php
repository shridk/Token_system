<?php
include('../model/Model.php');

$dept=$_GET['id'];


$query = "select task_name from tasks where";

if($dept == 'all')
{
  $query = $query." 1";
}
else
{
  $query = $query." dept_no='$dept'";
}


$sq_task = mysql_query("$query");

$i=1;
while($r_task = mysql_fetch_assoc($sq_task))
{
?>	
<tr><td width="35"><?php echo $i ?></td> <td width="550"><?php echo $r_task['task_name']; ?></td> </tr>
<?php
$i=$i+1;
 }
?>

