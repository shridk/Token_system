<?php include("../model/Model.php");?>
<html>
<body>


<?php

$id = $_GET['id'];	
if($id=='all')
{
$prepared_by='';
$work_done_by='';
$approved_by='';
$sq = mysql_query("select * from gift_deed");
while($row = mysql_fetch_assoc($sq))
{

$sq1 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq1))
{
 $prepared_by =$r1['emp_name'];
}

$sq2 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r2 = mysql_fetch_assoc($sq2))
{
 $work_done_by =$r2['emp_name'];
}

$sq3 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r3 = mysql_fetch_assoc($sq3))
{
 $approved_by =$r3['emp_name'];
}

echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.$row['gd_no'].'</td>'.'<td width="60">'.$row['token_no'].'</td>'.'<td width="180">'.$row['name_of_the_person_giving_gift'].'</td>'.'<td width="80" style="text-align:right">'.$row['date'].'</td>'.'<td width="80" style="text-align:right">'.$prepared_by.'</td>'.'<td width="80" style="text-align:right">'.$work_done_by.'</td>'.'<td width="80" style="text-align:right">'.$approved_by.'</td>'.'</tr>';
}
}
else
{
$prepared_by='';
$work_done_by='';
$approved_by='';
$sq = mysql_query("select * from gift_deed where gd_no='$id'");
while($row = mysql_fetch_assoc($sq))
{

$sq1 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq1))
{
 $prepared_by =$r1['emp_name'];
}

$sq2 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r2 = mysql_fetch_assoc($sq2))
{
 $work_done_by =$r2['emp_name'];
}

$sq3 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r3 = mysql_fetch_assoc($sq3))
{
 $approved_by =$r3['emp_name'];
}
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.$row['gd_no'].'</td>'.'<td width="60">'.$row['token_no'].'</td>'.'<td width="180">'.$row['name_of_the_person_giving_gift'].'</td>'.'<td width="80" style="text-align:right">'.$row['date'].'</td>'.'<td width="80" style="text-align:right">'.$prepared_by.'</td>'.'<td width="80" style="text-align:right">'.$work_done_by.'</td>'.'<td width="80" style="text-align:right">'.$approved_by.'</td>'.'</tr>';
}
}
?>
 
</body>
</html>