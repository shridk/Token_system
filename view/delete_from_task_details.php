<?php
include("../model/Model.php");

$count = 0;
$sq_deleted = mysql_query("select task_id from task_master where task_status='Deleted'");
while($r_deleted = mysql_fetch_assoc($sq_deleted))
{
  $sq_delete_from_details = mysql_query("delete from task_details where task_id='$r_deleted[task_id]'");
  if($sq_delete_from_details)
  {
    echo '<br />'.$r_deleted['task_id'];
  }
  $count++;
}

echo $count;
?>