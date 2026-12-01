<?php
include("../model/Model.php");
$id=$_GET["id"];


$i=1;

echo '<tr>'.'<th width="100">'."Sr. No.".'</th>'.'<th width="100">'."Group No.".'</th>'.'<th width="100">'."Customer ID.".'</th>'.'<th width="500">'."Customer Name".'</th><th></th>'.'</tr>';
$sql="SELECT * FROM group_info WHERE group_no = '".$id."'";
$result = mysql_query($sql);
while ($row2 = mysql_fetch_assoc($result)) 
{
$sq2 =mysql_query("select * from cust_group where group_no='$row2[group_no]'");

while ($row5 = mysql_fetch_assoc($sq2))
{ 
$sq3 =mysql_query("select * from customer_master where cust_code='$row5[cust_no]'");
while ($r = mysql_fetch_assoc($sq3))
{ 
echo '<tr bgcolor="#ffffff">'.'<td width="100">';
echo $i.'</td>'.'<td width="100">'.$row5['group_no'].'</td>'.'<td width="100">'.$row5['cust_no'].'</td>'.'<td width="500">'.$r['cust_name'];
echo '</td><td><input type="button" name="btn_delete_from_group" id="btn_delete_from_group" value="Delete" onclick="delete_from_group(\''.$row5['group_no'].'\',\''.$row5['cust_no'].'\')"/></td>'.'</tr>';
}
$i= $i + 1;
}
}

