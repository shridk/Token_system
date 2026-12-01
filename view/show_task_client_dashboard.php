<?php include("../model/Model.php");?>
<html>
<body>


<?php

$id = $_GET['id'];	
$id2 = $_GET['id2'];
$id3 = $_GET['id3'];
$id4 = $_GET['id4'];
$id5 = $_GET['id5'];
$id6 = $_GET['id6'];
$id7 = $_GET['id7'];
$id8 = $_GET['id8'];
$task_status = $_GET['id9'];
//echo $task_status;
//echo "6".$id6;	
//echo "7".$id7;
//echo "8".$id8;
$count='';
//$queary = "select  distinct (cust_tasks.cust_code),task_id, work_type, cust_group, status, cust_name, address_1, address_2, address_3,address_4, contact_no, email, company from cust_tasks,customer_master where";

$queary = "select (cust_tasks.cust_code) from cust_tasks,customer_master,task_master where 1 ";

/*SELECT cust_code
FROM cust_tasks
WHERE task_id =  '75'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '62'
AND cust_code
IN (
(
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '67'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '128'
)
)
)
)
*/

if($id!='Select' &&  $id6=='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here1";
$queary="SELECT DISTINCT(cust_tasks.cust_code) FROM cust_tasks,customer_master,task_master WHERE"."  cust_tasks.task_id ='".$id."'";}
else
{  $queary=$queary." and 1 ";}

if($id!='Select' && $id6!='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here2";

//$queary=$queary."  task_id ='".$id."' and  task_id ='".$id6."'";}

$queary = "SELECT DISTINCT(cust_tasks.cust_code)
FROM cust_tasks,customer_master,task_master
WHERE cust_tasks.task_id =  '".$id."'
AND cust_tasks.cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id6."'
)";
}
else
{ 
 $queary=$queary." and 1 ";}

if($id!='Select' && $id6!='Select' && $id7!='Select'  && $id8=='Select')
{ 
//echo "here3";
//$queary=$queary."  task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."'";}
$queary = "SELECT DISTINCT(cust_tasks.cust_code)
FROM cust_tasks,customer_master,task_master
WHERE cust_tasks.task_id =  '".$id."'
AND cust_tasks.cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id6."'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id7."'
)
)";
}
else
{ $queary=$queary." and 1 ";}

if($id!='Select' && $id6!='Select' && $id7!='Select' && $id8!='Select')
{ 
//echo "here4";
//$queary=$queary." task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."' and task_id='".$id8."'";}

$queary = "SELECT DISTINCT(cust_tasks.cust_code)
FROM cust_tasks,customer_master,task_master
WHERE cust_tasks.task_id =  '".$id."'
AND cust_tasks.cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id6."'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id7."'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id8."'
)
)
)";

}
else
{ $queary=$queary." and 1 ";}



//$queary = "select  distinct (cust_code) from cust_tasks,customer_master where";

/*if($id!='Select' &&  $id6=='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here1";
$queary=$queary."  task_id ='".$id."'";}
else
{  $queary;}

if($id!='Select' && $id6!='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here2";
$queary=$queary."  task_id ='".$id."' and  task_id ='".$id6."'";}
else
{ 
 $queary;}

if($id!='Select' && $id6!='Select' && $id7!='Select'  && $id8=='Select')
{ 
//echo "here3";
$queary=$queary."  task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."'";}
else
{ $queary;}

if($id!='Select' && $id6!='Select' && $id7!='Select' && $id8!='Select')
{ 
//echo "here4";
$queary=$queary." task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."' and task_id='".$id8."'";}
else
{ $queary;}
*/


if($id2!='Select')
{ $queary=$queary." and work_type='".$id2."'";}
else
{ $queary=$queary." and 1 ";}


if($id3!='Select')
{ $queary=$queary." and cust_group='".$id3."'";}
else
{ $queary=$queary." and 1 ";}

if($id4!='Select')
{ $queary=$queary." and status='".$id4."'";}
else
 {$queary=$queary." and 1 ";}
 
 
 if($task_status=='all')
 {
 $queary=$queary." and 1 ";
 }
 else if($task_status=='completed')
{ $queary=$queary." and task_master.task_status='Completed' ";}
else
 {$queary=$queary." and task_master.task_status<>'Completed' ";}
 
 
 if($id5!='Select')
{ $queary=$queary." and customer_master.cust_code='".$id5."'";}
else
 {$queary=$queary." and 1 ";}

$queary=$queary." and cust_tasks.cust_code=customer_master.cust_code and customer_master.cust_code=task_master.cust_code order by cust_name ";

//echo $queary;

$sq = mysql_query($queary);
while($row = mysql_fetch_assoc($sq))
{
$num_rows = mysql_num_rows($sq);
$count=$num_rows;

$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($r1 = mysql_fetch_assoc($sq1))
{
 
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.$row['cust_code'].'</td>'.'<td width="200">'.$r1['cust_name'].'</td>'.'<td width="200">'.$r1['address_1'].$r1['address_2'].$r1['address_3'].$r1['address_4'].'</td>'.'<td width="30">'.$r1['contact_no'].'</td>'.'<td width="30">'.$r1['email'].'</td>'.'<td width="30">'.$r1['company'].'</td>'.'</tr>';


}

}

echo '<tr>'.'<td colspan="6">'.'<center>'.'<b>'."Number of client:".$count.'</b>'.'</center>'.'</td>'.'</tr>';
?>
 
</body>
</html>