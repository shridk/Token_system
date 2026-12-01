<?php include("../model/Model.php");?>
<html><title>Memo Dashboard</title>
<body>


<?php

$id1 = $_GET['id1'];
$id2 = $_GET['id2'];
$id3 = $_GET['id3'];
$id4 = $_GET['id4'];
$id5 = $_GET['id6'];
$total=0;
if($id1=='all' && $id2=='all' && $id3=='all' && $id4=='all' && $id5=='all')
{
if ($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='Admin')
{$sq = mysql_query("select * from memo_details");}
else
{$sq = mysql_query("select * from memo_details where created_by='$_SESSION[emp_number]' or issued_to='$_SESSION[emp_number]'");}


while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[created_by]'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$total=$total+1;
//print_r($row);
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="7%">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="10%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
else if ($id1!='all' && $id2=='all' && $id3=='all' && $id4=='all' && $id5=='all')
{
$sq = mysql_query("select * from memo_details where issued_to='$id1'");
while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[created_by]'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$total=$total+1;
//print_r($row);
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="7%">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="10%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
else if ($id1=='all' && $id2!='all' && $id3=='all' && $id4=='all' && $id5=='all')
{
if ($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='Admin')
{$sq = mysql_query("select * from memo_details where status='$id2'");}
else
{$sq = mysql_query("select * from memo_details where status='$id2' and (created_by='$_SESSION[emp_number]' or issued_to='$_SESSION[emp_number]')");}
while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[created_by]'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$total=$total+1;
//print_r($row);
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="7%">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="10%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
else if ($id1=='all' && $id2=='all' && $id3!='all' && $id4=='all' && $id5=='all')
{
if ($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='Admin')
{$sq = mysql_query("select * from memo_details where priority='$id3'");}
else
{$sq = mysql_query("select * from memo_details where priority='$id3' and (created_by='$_SESSION[emp_number]' or issued_to='$_SESSION[emp_number]')");}


while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[created_by]'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$total=$total+1;
//print_r($row);
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="7%">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="10%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
else if ($id1=='all' && $id2=='all' && $id3=='all' && $id4!='all' && $id5=='all')
{
if ($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='Admin')
{$sq = mysql_query("select * from memo_details where created_by_department='$id4'");}
else
{$sq = mysql_query("select * from memo_details where created_by_department='$id4' and (created_by='$_SESSION[emp_number]' or issued_to='$_SESSION[emp_number]')");}

while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[created_by]'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$total=$total+1;
//print_r($row);
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="7%">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="10%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
else if ($id1=='all' && $id2=='all' && $id3=='all' && $id4='all' && $id5!='all')
{
if ($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='Admin')
{$sq = mysql_query("select * from memo_details where client_code='$id5'");}
else
{$sq = mysql_query("select * from memo_details where client_code='$id5' and (created_by='$_SESSION[emp_number]' or issued_to='$_SESSION[emp_number]')");}

while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[created_by]'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$total=$total+1;
//print_r($row);
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="7%">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="10%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
echo '<tr><td colspan="8"><b>Total No. Of Records : '.$total.'</b></td></tr>';




?>
 
</body>
</html>