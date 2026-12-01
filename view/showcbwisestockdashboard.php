<?php include("../model/Model.php");?>
<html>
<body>


<?php

/////////////////////////////dateconvert function//////////////////////
function dateconvert($regis_date) 
{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
	if($regis_date=='00-00-0000')
	{
	 $date;
	}
	else
	{
	 return $regis_date;
	}
}
///////////////////////end of dateconvert///////////////////////////	

$total_files = 0;
$id = $_GET['id'];
$id1 = $_GET['id1'];
$buf = '';
if($id == 'all' && $id1 == 'all')
{
$sq = mysql_query("select * from ward_stock order by cust_code");
while($row = mysql_fetch_assoc($sq))
{
if($buf != $row['cust_code'])
{
$sq2 = mysql_query("select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.$row2['cust_name'].'</b>'.'</center>'.'</td>'.'</tr>';
}
}
if($row['file_qty'] < 0)
{
echo '<tr bgcolor="#FE847F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
$buf = $row['cust_code'];
}
else
{
echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
$buf = $row['cust_code'];
}
}

}
else if($id == 'all' && $id1 != 'all')
{
$sq1 = mysql_query("select distinct cupboard_no from ward_stock where cupboard_no='$id1'");
while($row1 = mysql_fetch_assoc($sq1))
{
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.'Cup Board No: '.$row1['cupboard_no'].'</b>'.'</center>'.'</td>'.'</tr>';
}
$sq = mysql_query("select * from ward_stock where cupboard_no='$id1' order by cust_code");
while($row = mysql_fetch_assoc($sq))
{

if($buf != $row['cust_code'])
{
$sq2 = mysql_query("select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.$row2['cust_name'].'</b>'.'</center>'.'</td>'.'</tr>';
}
}
if($row['file_qty'] < 0)
{
echo '<tr bgcolor="#FE847F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
$buf = $row['cust_code'];
}

else

echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
$buf = $row['cust_code'];
}

}

else if($id != 'all' && $id1 == 'all')
{
$sq1 = mysql_query("select distinct cust_code from ward_stock where cust_code='$id'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select cust_code,cust_name from customer_master where cust_code='$row1[cust_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.$row2['cust_name'].'</b>'.'</center>'.'</td>'.'</tr>';
}
}
$sq = mysql_query("select * from ward_stock where cust_code='$id'");
while($row = mysql_fetch_assoc($sq))
{

if($row['file_qty'] < 0)
{
echo '<tr bgcolor="#FE847F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
}

else

echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
}
}


else if($id != 'all' && $id1 != 'all')
{
$sq1 = mysql_query("select distinct cust_code from ward_stock where cust_code='$id'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select cust_code,cust_name from customer_master where cust_code='$row1[cust_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{
echo '<tr bgcolor="#ffffff">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.$row2['cust_name'].'</b>'.'</center>'.'</td>'.'</tr>';
}
$sq1 = mysql_query("select distinct cupboard_no from ward_stock where cupboard_no='$id1'");
while($row1 = mysql_fetch_assoc($sq1))
{
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.'Cup Board No: '.$row1['cupboard_no'].'</b>'.'</center>'.'</td>'.'</tr>';
}
}
$sq = mysql_query("select * from ward_stock where cust_code='$id' and cupboard_no='$id1'");
while($row = mysql_fetch_assoc($sq))
{

if($row['file_qty'] < 0)
{
echo '<tr bgcolor="#FE847F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
}

else

echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
}
}

?>
<tr><td colspan="6" align="center">
<b>Total : <?php echo $total_files; ?></b></td></tr>
</body>
</html>