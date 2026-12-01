<?php
include('../model/Model.php');
$grp_nnnoo = $_POST['txt_group_no_print'];
$i=1;

echo '<table border="1" align="center">';
$grp_name = mysql_fetch_assoc(mysql_query("SELECT group_name,group_no FROM group_info WHERE group_no='$grp_nnnoo'"));
echo '<tr><th colspan="3">'.$grp_name['group_no']."-".$grp_name['group_name'].'</th></tr>';
$sql="SELECT * FROM group_info WHERE group_no='$grp_nnnoo'";
$result = mysql_query($sql);
echo '<tr>'.'<th width="100">'."Customer ID.".'</th>'.'<th width="500">'."Customer Name".'</th>'.'</tr>';
while ($row2 = mysql_fetch_assoc($result)) 
{
$sq2 =mysql_query("select * from cust_group where group_no='$row2[group_no]'");

while ($row5 = mysql_fetch_assoc($sq2))
{ 
$sq3 =mysql_query("select * from customer_master where cust_code='$row5[cust_no]'");
while ($r = mysql_fetch_assoc($sq3))
{ 

echo '<tr>'.'<td width="100">'.$row5['cust_no'].'</td>'.'<td width="500">'.$r['cust_name'];
echo '</tr>';
}
$i= $i + 1;
}
echo '</table>';
}
?>
