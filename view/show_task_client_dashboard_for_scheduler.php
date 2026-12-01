<?php include("../model/Model.php");?>
<html>
<body>


<?php

$id = $_GET['id'];	
$id2 = $_GET['id2'];
$id3 = $_GET['id3'];
$id4 = $_GET['id4'];
//echo $id3;	
$count='';
$queary = "select * from cust_tasks,customer_master where task_id='$id'";

if($id2!='Select')
{ $queary=$queary." and work_type='".$id2."'";}
else
{ $queary=$queary."and 1 ";}

if($id3!='Select')
{ $queary=$queary." and cust_group='".$id3."'";}
else
{ $queary=$queary."and 1 ";}

if($id4!='Select')
{ $queary=$queary." and status='".$id4."'";}
else
 {$queary=$queary."and 1 ";}

$queary=$queary." and cust_tasks.cust_code=customer_master.cust_code order by cust_name ";
//echo $queary;
$sq = mysql_query($queary);
while($row = mysql_fetch_assoc($sq))
{
$num_rows = mysql_num_rows($sq);
$count=$num_rows;

//$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
//while($r1 = mysql_fetch_assoc($sq1))
//{
 
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.$row['cust_code'].'</td>'.'<td width="200">'.$row['cust_name'].'</td>'.'<td width="200">'.$row['address_1'].$row['address_2'].$row['address_3'].$row['address_4'].'</td>'.'<td width="30">'.$row['contact_no'].'</td>'.'<td width="30">'.$row['email'].'</td>'.'<td width="30">'.$row['company'].'</td>'.'</tr>';


//}

}

echo '<tr>'.'<td colspan="6">'.'<center>'.'<b>'."Number of client:".$count.'</b>'.'</center>'.'</td>'.'</tr>';
?>
 
</body>
</html>