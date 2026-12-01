<?php include("../model/Model.php");?>
<html><title>Memo Dashboard</title>
<body>


<?php

$id1 = $_GET['id1'];
$total=0;
if($id1=='all')
{
$sq = mysql_query("select * from memo_details where issued_to='$_SESSION[emp_number]' or created_by='$_SESSION[emp_number]'");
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
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="13%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
else if ($id1=='created_by_me')
{
$sq = mysql_query("select * from memo_details where created_by='$_SESSION[emp_number]'");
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
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="13%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
else if ($id1=='issued_to_me')
{
$sq = mysql_query("select * from memo_details where issued_to='$_SESSION[emp_number]'");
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
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="13%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}
}
echo '<tr><td colspan="8"><b>Total No. Of Records : '.$total.'</b></td></tr>';




?>
 
</body>
</html>