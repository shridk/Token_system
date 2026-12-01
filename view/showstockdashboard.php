<?php include("../model/Model.php");?>
<html>
<body>


<?php

$id = $_GET['id'];	
if($id=='all')
{
$sq1 = mysql_query("select distinct cust_code from ward_stock where cust_code='$id'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from customer_master where cust_code='$row1[cust_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.$row2['cust_name'].'</b>'.'</center>'.'</td>'.'</tr>';
}
}
$sq = mysql_query("select * from ward_stock");
while($row = mysql_fetch_assoc($sq))
{

if($row['file_qty'] < 0)
{
echo '<tr bgcolor="#EA1F1F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.$row['last_receipt_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['last_issue_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
}

else

echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.$row['last_receipt_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['last_issue_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
}

}
else
{
$sq1 = mysql_query("select distinct cust_code from ward_stock where cust_code='$id'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from customer_master where cust_code='$row1[cust_code]'");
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
echo '<tr bgcolor="#EA1F1F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.$row['last_receipt_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['last_issue_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
}

else

echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.$row['last_receipt_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['last_issue_date'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
}
}
?>
</body>
</html>